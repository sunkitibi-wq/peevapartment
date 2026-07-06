<?php

namespace App\Http\Controllers\Api\Mobile;

use App\Http\Controllers\Controller;
use App\Models\RestaurantOrder;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class OrderSSEController extends Controller
{
    public function stream(Request $request, string $orderId)
    {
        $order = RestaurantOrder::findOrFail($orderId);

        $response = new StreamedResponse(function () use ($order, $orderId) {
            $lastStatus = $order->status;
            $lastPaymentStatus = $order->payment_status;

            while (true) {
                if (connection_aborted()) {
                    break;
                }

                $current = RestaurantOrder::find($orderId);
                if (!$current) {
                    echo "event: deleted\ndata: {}\n\n";
                    ob_flush();
                    flush();
                    break;
                }

                if ($current->status !== $lastStatus) {
                    $lastStatus = $current->status;
                    echo "event: status\ndata: " . json_encode(['status' => $current->status]) . "\n\n";
                    ob_flush();
                    flush();
                }

                if ($current->payment_status !== $lastPaymentStatus) {
                    $lastPaymentStatus = $current->payment_status;
                    echo "event: payment\ndata: " . json_encode(['payment_status' => $current->payment_status]) . "\n\n";
                    ob_flush();
                    flush();
                }

                echo ": heartbeat\n\n";
                ob_flush();
                flush();

                sleep(2);
            }
        });

        $response->headers->set('Content-Type', 'text/event-stream');
        $response->headers->set('Cache-Control', 'no-cache');
        $response->headers->set('Connection', 'keep-alive');
        $response->headers->set('X-Accel-Buffering', 'no');

        return $response;
    }
}
