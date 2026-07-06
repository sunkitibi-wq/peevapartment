<?php

namespace App\Services;

use App\Models\CryptoTransaction;
use App\Models\CryptoWallet;
use Illuminate\Support\Facades\Http;

class WalletPayoutService
{
    public function __construct(
        private OracleApiGateway $oracle,
    ) {}

    public function getDefaultWallet(string $tenantId): ?CryptoWallet
    {
        return CryptoWallet::where('tenant_id', $tenantId)
            ->where('status', 'active')
            ->first();
    }

    public function validatePayout(CryptoTransaction $tx): array
    {
        $wallet = CryptoWallet::where('tenant_id', $tx->tenant_id)
            ->where('wallet_address', $tx->destination_wallet)
            ->where('status', 'active')
            ->first();

        if (!$wallet) {
            return ['valid' => false, 'reason' => 'Wallet not found or not active'];
        }

        $todayTotal = CryptoTransaction::where('tenant_id', $tx->tenant_id)
            ->where('destination_wallet', $wallet->wallet_address)
            ->whereDate('created_at', today())
            ->whereIn('status', ['completed', 'converting'])
            ->sum('fiat_amount');

        if (($todayTotal + (float) $tx->fiat_amount) > (float) $wallet->daily_limit_usd) {
            return ['valid' => false, 'reason' => 'Daily wallet limit exceeded'];
        }

        $minPayout = config('services.crypto.min_payout_amount', 20);
        if ((float) $tx->crypto_amount < $minPayout) {
            return ['valid' => false, 'reason' => "Payout below minimum ($minPayout USD)"];
        }

        return ['valid' => true, 'wallet' => $wallet];
    }

    public function submitPayout(CryptoTransaction $tx): CryptoTransaction
    {
        $chain = strtolower($tx->crypto_currency);

        $txHash = match (true) {
            in_array($chain, ['eth', 'usdc', 'usdt']) => $this->submitEvmPayout($tx),
            $chain === 'btc' => $this->submitBtcPayout($tx),
            $chain === 'sol' => $this->submitSolPayout($tx),
            default => throw new \InvalidArgumentException("Unsupported chain: {$chain}"),
        };

        $tx->update([
            'blockchain_tx_hash' => $txHash,
            'blockchain_status' => 'pending',
            'status' => 'completed',
            'metadata' => array_merge($tx->metadata ?? [], [
                'payout_submitted_at' => now()->toIso8601String(),
            ]),
        ]);

        return $tx->fresh();
    }

    private function submitEvmPayout(CryptoTransaction $tx): string
    {
        $response = Http::post(config('services.crypto.eth_rpc_url'), [
            'jsonrpc' => '2.0',
            'method' => 'eth_sendTransaction',
            'params' => [[
                'from' => config('services.crypto.hot_wallet_address'),
                'to' => $tx->destination_wallet,
                'value' => '0x' . dechex((int) ((float) $tx->crypto_amount * 1e18)),
            ]],
            'id' => 1,
        ])->throw();

        return $response->json('result');
    }

    private function submitBtcPayout(CryptoTransaction $tx): string
    {
        $response = Http::post(config('services.crypto.btc_rpc_url') . '/txs/new', [
            'inputs' => [],
            'outputs' => [
                [$tx->destination_wallet => (float) $tx->crypto_amount],
            ],
        ])->throw();

        return $response->json('tx_hash');
    }

    private function submitSolPayout(CryptoTransaction $tx): string
    {
        $response = Http::post(config('services.crypto.sol_rpc_url'), [
            'jsonrpc' => '2.0',
            'method' => 'sendTransaction',
            'params' => [
                base64_encode("{$tx->destination_wallet}:{$tx->crypto_amount}"),
                ['encoding' => 'base64'],
            ],
            'id' => 1,
        ])->throw();

        return $response->json('result');
    }
}
