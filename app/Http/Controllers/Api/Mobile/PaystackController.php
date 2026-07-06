<?php

namespace App\Http\Controllers\Api\Mobile;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\RestaurantOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class PaystackController extends Controller
{
    protected function secretKey(): string
    {
        return config('services.paystack.secret');
    }

    public function initialize(Request $request)
    {
        $data = $request->validate([
            'order_id' => 'required|string|exists:restaurant_orders,id',
            'email' => 'required|email',
        ]);

        $order = RestaurantOrder::findOrFail($data['order_id']);
        $reference = 'PAY-' . Str::upper(Str::random(12));

        $response = Http::withToken($this->secretKey())
            ->post('https://api.paystack.co/transaction/initialize', [
                'reference' => $reference,
                'amount' => (int) ($order->total_amount * 100),
                'email' => $data['email'],
                'currency' => 'NGN',
                'metadata' => [
                    'order_id' => $order->id,
                    'user_id' => $request->user()->id,
                ],
                'callback_url' => route('api.mobile.paystack.callback'),
            ]);

        if (!$response->successful()) {
            return response()->json(['message' => 'Payment initialization failed'], 422);
        }

        $body = $response->json();

        Payment::create([
            'payable_type' => RestaurantOrder::class,
            'payable_id' => $order->id,
            'user_id' => $request->user()->id,
            'reference' => $reference,
            'gateway' => 'paystack',
            'amount' => $order->total_amount,
            'currency' => 'NGN',
            'status' => 'pending',
            'ip_address' => $request->ip(),
            'metadata' => ['order_id' => $order->id],
            'gateway_response' => $body['message'] ?? null,
        ]);

        return response()->json([
            'data' => [
                'authorization_url' => $body['data']['authorization_url'],
                'reference' => $reference,
                'access_code' => $body['data']['access_code'] ?? null,
            ],
        ]);
    }

    public function verify(Request $request)
    {
        $data = $request->validate(['reference' => 'required|string']);

        $response = Http::withToken($this->secretKey())
            ->get("https://api.paystack.co/transaction/verify/{$data['reference']}");

        if (!$response->successful()) {
            return response()->json(['message' => 'Verification failed'], 422);
        }

        $body = $response->json();
        $gatewayData = $body['data'];

        $payment = Payment::where('reference', $data['reference'])->firstOrFail();
        $payment->update([
            'gateway_status' => $gatewayData['status'],
            'channel' => $gatewayData['channel'] ?? null,
            'status' => $gatewayData['status'] === 'success' ? 'completed' : 'failed',
            'gateway_response' => $gatewayData['gateway_response'] ?? null,
            'paid_at' => $gatewayData['status'] === 'success' ? now() : null,
        ]);

        if ($gatewayData['status'] === 'success') {
            $order = $payment->payable;
            if ($order) {
                $order->update([
                    'payment_status' => 'paid',
                    'payment_reference' => $payment->reference,
                    'paid_at' => now(),
                ]);
            }
        }

        return response()->json(['data' => $payment]);
    }

    public function webhook(Request $request)
    {
        $signature = $request->header('x-paystack-signature');
        $payload = $request->getContent();

        if (!$signature || $signature !== hash_hmac('sha512', $payload, $this->secretKey())) {
            return response()->json(['message' => 'Invalid signature'], 401);
        }

        $event = $request->input('event');
        $gatewayData = $request->input('data');

        if ($event !== 'charge.success' || !$gatewayData) {
            return response()->json(['message' => 'Ignored']);
        }

        $reference = $gatewayData['reference'];
        $payment = Payment::where('reference', $reference)->first();

        if (!$payment || $payment->status === 'completed') {
            return response()->json(['message' => 'Already processed']);
        }

        $payment->update([
            'gateway_status' => $gatewayData['status'],
            'channel' => $gatewayData['channel'] ?? null,
            'status' => 'completed',
            'gateway_response' => $gatewayData['gateway_response'] ?? null,
            'paid_at' => now(),
        ]);

        $order = $payment->payable;
        if ($order) {
            $order->update([
                'payment_status' => 'paid',
                'payment_reference' => $payment->reference,
                'paid_at' => now(),
            ]);
        }

        return response()->json(['message' => 'OK']);
    }

    public function callback(Request $request)
    {
        $reference = $request->query('reference');
        if ($reference) {
            return redirect("peev://payment/callback?reference={$reference}");
        }
        return redirect("peev://payment/callback?status=cancelled");
    }
}
