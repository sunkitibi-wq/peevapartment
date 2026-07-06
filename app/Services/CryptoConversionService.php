<?php

namespace App\Services;

use App\Models\CryptoTransaction;
use Illuminate\Support\Facades\Http;

class CryptoConversionService
{
    public function __construct(
        private OracleApiGateway $oracle,
    ) {}

    public function convert(float $fiatAmount, string $fiatCurrency, string $targetCrypto): array
    {
        $rate = $this->fetchRate($fiatCurrency, $targetCrypto);

        $feePercent = config('services.crypto.conversion_fee_percent', 1.5);
        $fee = $fiatAmount * ($feePercent / 100);
        $netAmount = $fiatAmount - $fee;
        $cryptoAmount = $netAmount / $rate;

        return [
            'rate' => $rate,
            'fee' => round($fee, 2),
            'fee_percent' => $feePercent,
            'net_fiat' => round($netAmount, 2),
            'crypto_amount' => round($cryptoAmount, 8),
            'crypto_currency' => $targetCrypto,
        ];
    }

    public function processAndUpdate(CryptoTransaction $tx, string $targetCrypto): CryptoTransaction
    {
        $result = $this->convert(
            (float) $tx->fiat_amount,
            $tx->fiat_currency,
            $targetCrypto,
        );

        $tx->update([
            'crypto_amount' => $result['crypto_amount'],
            'crypto_currency' => $result['crypto_currency'],
            'conversion_rate' => $result['rate'],
            'conversion_fee' => $result['fee'],
            'status' => 'converting',
            'metadata' => array_merge($tx->metadata ?? [], [
                'conversion_result' => $result,
            ]),
        ]);

        return $tx->fresh();
    }

    private function fetchRate(string $from, string $to): float
    {
        $provider = config('services.crypto.conversion_provider', 'oracle');

        return match ($provider) {
            'chainlink' => $this->fetchChainlinkRate($from, $to),
            'coinmarketcap' => $this->fetchCoinMarketCapRate($from, $to),
            default => $this->fetchOracleRate($from, $to),
        };
    }

    private function fetchOracleRate(string $from, string $to): float
    {
        $response = $this->oracle->getConversionRate($from, $to);
        return (float) $response->json('rate');
    }

    private function fetchChainlinkRate(string $from, string $to): float
    {
        $pair = strtoupper("{$from}/{$to}");
        $response = Http::get("https://min-api.cryptocompare.com/data/price", [
            'fsym' => $from === 'USD' ? 'USDC' : $from,
            'tsyms' => $to,
        ])->throw();

        return (float) $response->json(strtoupper($to));
    }

    private function fetchCoinMarketCapRate(string $from, string $to): float
    {
        $response = Http::withHeaders([
            'X-CMC_PRO_API_KEY' => config('services.crypto.coinmarketcap_key'),
        ])->get('https://pro-api.coinmarketcap.com/v1/tools/price-conversion', [
            'amount' => 1,
            'symbol' => $from,
            'convert' => $to,
        ])->throw();

        return (float) $response->json('data.quote.' . strtoupper($to) . '.price');
    }
}
