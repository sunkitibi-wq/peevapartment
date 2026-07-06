<?php

namespace App\Http\Controllers\Api\Mobile;

use App\Http\Controllers\Controller;
use App\Models\CryptoTransaction;
use App\Models\Payment;
use App\Models\PosTerminal;
use App\Services\CryptoConversionService;
use App\Services\OracleApiGateway;
use App\Services\WalletPayoutService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PosCryptoController extends Controller
{
    public function __construct(
        private OracleApiGateway $oracle,
        private CryptoConversionService $converter,
        private WalletPayoutService $payout,
    ) {}

    public function register(Request $request)
    {
        $data = $request->validate([
            'tid' => 'required|string|size:8|unique:pos_terminals,tid',
            'mid' => 'required|string|max:15',
            'device_model' => 'required|string|max:100',
            'serial_number' => 'nullable|string|max:100',
            'cert_thumbprint' => 'nullable|string|max:64',
            'cert_expires_at' => 'nullable|date',
        ]);

        $data['tenant_id'] = app('tenant_id');
        $data['status'] = 'active';

        $terminal = PosTerminal::create($data);

        $this->oracle->registerTerminal([
            'tid' => $terminal->tid,
            'mid' => $terminal->mid,
            'device_model' => $terminal->device_model,
            'serial_number' => $terminal->serial_number,
            'cert_thumbprint' => $terminal->cert_thumbprint,
        ]);

        return response()->json(['data' => $terminal], 201);
    }

    public function heartbeat(Request $request)
    {
        $data = $request->validate([
            'tid' => 'required|string|size:8',
            'status' => 'nullable|string',
        ]);

        $terminal = PosTerminal::where('tid', $data['tid'])
            ->where('tenant_id', app('tenant_id'))
            ->firstOrFail();

        $terminal->update([
            'last_seen_at' => now(),
            'status' => $data['status'] ?? 'active',
        ]);

        return response()->json(['data' => $terminal]);
    }

    public function payment(Request $request)
    {
        $data = $request->validate([
            'tid' => 'required|string|size:8',
            'amount' => 'required|numeric|min:0.01',
            'currency' => 'required|string|size:3',
            'card_token' => 'required|string',
            'target_crypto' => 'nullable|string|in:USDC,ETH,BTC,SOL',
        ]);

        $terminal = PosTerminal::where('tid', $data['tid'])
            ->where('tenant_id', app('tenant_id'))
            ->where('status', 'active')
            ->firstOrFail();

        $targetCrypto = strtoupper($data['target_crypto'] ?? 'USDC');

        $minAmount = config('services.crypto.min_conversion_amount', 50);
        if ($data['amount'] < $minAmount) {
            return response()->json([
                'message' => "Amount below minimum conversion threshold ($minAmount USD)",
            ], 422);
        }

        $oracleResponse = $this->oracle->authorizePayment([
            'tid' => $terminal->tid,
            'mid' => $terminal->mid,
            'amount' => $data['amount'],
            'currency' => $data['currency'],
            'card_token' => $data['card_token'],
            'merchant_reference' => 'TXN-' . Str::upper(Str::random(16)),
        ]);

        $authData = $oracleResponse->json();

        $payment = Payment::create([
            'payable_type' => PosTerminal::class,
            'payable_id' => $terminal->id,
            'user_id' => $request->user()?->id,
            'reference' => $authData['transaction_reference'] ?? ('POS-' . Str::upper(Str::random(12))),
            'gateway' => 'oracle',
            'amount' => $data['amount'],
            'currency' => $data['currency'],
            'status' => 'completed',
            'ip_address' => $request->ip(),
            'metadata' => [
                'tid' => $terminal->tid,
                'mid' => $terminal->mid,
                'oracle_auth_id' => $authData['auth_id'] ?? null,
                'target_crypto' => $targetCrypto,
            ],
            'paid_at' => now(),
        ]);

        $cryptoTx = CryptoTransaction::create([
            'tenant_id' => $terminal->tenant_id,
            'pos_terminal_id' => $terminal->id,
            'payment_id' => $payment->id,
            'fiat_amount' => $data['amount'],
            'fiat_currency' => $data['currency'],
            'oracle_tx_ref' => $payment->reference,
            'status' => 'initiated',
            'metadata' => [
                'tid' => $terminal->tid,
                'mid' => $terminal->mid,
                'auth_id' => $authData['auth_id'] ?? null,
            ],
        ]);

        $this->converter->processAndUpdate($cryptoTx, $targetCrypto);

        $defaultWallet = $this->payout->getDefaultWallet($terminal->tenant_id);

        if ($defaultWallet) {
            $cryptoTx->update([
                'destination_wallet' => $defaultWallet->wallet_address,
            ]);

            $validation = $this->payout->validatePayout($cryptoTx->fresh());

            if ($validation['valid']) {
                $this->payout->submitPayout($cryptoTx->fresh());
            } else {
                $cryptoTx->update([
                    'status' => 'failed',
                    'metadata' => array_merge($cryptoTx->metadata ?? [], [
                        'payout_error' => $validation['reason'],
                    ]),
                ]);
            }
        }

        return response()->json([
            'data' => [
                'transaction_id' => $cryptoTx->id,
                'payment_reference' => $payment->reference,
                'fiat_amount' => $data['amount'],
                'fiat_currency' => $data['currency'],
                'crypto_amount' => $cryptoTx->fresh()->crypto_amount,
                'crypto_currency' => $cryptoTx->fresh()->crypto_currency,
                'destination_wallet' => $cryptoTx->fresh()->destination_wallet,
                'blockchain_tx_hash' => $cryptoTx->fresh()->blockchain_tx_hash,
                'status' => $cryptoTx->fresh()->status,
            ],
        ]);
    }

    public function transaction(Request $request, string $id)
    {
        $tx = CryptoTransaction::where('id', $id)
            ->where('tenant_id', app('tenant_id'))
            ->firstOrFail();

        return response()->json(['data' => $tx]);
    }

    public function defaultWallet(Request $request)
    {
        $wallet = $this->payout->getDefaultWallet(app('tenant_id'));

        if (!$wallet) {
            return response()->json(['data' => null, 'message' => 'No active wallet found']);
        }

        return response()->json(['data' => $wallet]);
    }
}
