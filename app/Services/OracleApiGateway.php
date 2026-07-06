<?php

namespace App\Services;

use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class OracleApiGateway
{
    private ?string $jwtToken = null;

    protected function baseUrl(): string
    {
        return config('services.oracle.base_url');
    }

    protected function apiKey(): string
    {
        return config('services.oracle.api_key');
    }

    protected function clientId(): string
    {
        return config('services.oracle.client_id');
    }

    protected function clientSecret(): string
    {
        return config('services.oracle.client_secret');
    }

    public function authenticate(): string
    {
        $cacheKey = 'oracle_jwt_token';

        return Cache::remember($cacheKey, 840, function () {
            $response = Http::withHeaders([
                'x-api-key' => $this->apiKey(),
            ])->post("{$this->baseUrl()}/auth/token", [
                'client_id' => $this->clientId(),
                'client_secret' => $this->clientSecret(),
                'grant_type' => 'client_credentials',
            ]);

            $response->throw();

            $this->jwtToken = $response->json('access_token');

            return $this->jwtToken;
        });
    }

    protected function withAuth(): \Illuminate\Http\Client\PendingRequest
    {
        $token = $this->jwtToken ?? $this->authenticate();

        return Http::withToken($token)
            ->withHeaders(['x-api-key' => $this->apiKey()])
            ->acceptJson();
    }

    public function authorizePayment(array $payload): Response
    {
        return $this->withAuth()
            ->post("{$this->baseUrl()}/payments/auth", $payload)
            ->throw();
    }

    public function capturePayment(string $authId, ?float $amount = null): Response
    {
        return $this->withAuth()
            ->post("{$this->baseUrl()}/payments/capture", [
                'auth_id' => $authId,
                'amount' => $amount,
            ])
            ->throw();
    }

    public function refundPayment(string $txRef, float $amount, string $reason = null): Response
    {
        return $this->withAuth()
            ->post("{$this->baseUrl()}/payments/refund", [
                'transaction_reference' => $txRef,
                'amount' => $amount,
                'reason' => $reason,
            ])
            ->throw();
    }

    public function getConversionRate(string $from, string $to): Response
    {
        return $this->withAuth()
            ->get("{$this->baseUrl()}/rates/{$from}/{$to}")
            ->throw();
    }

    public function registerTerminal(array $terminalData): Response
    {
        return $this->withAuth()
            ->post("{$this->baseUrl()}/terminals/register", $terminalData)
            ->throw();
    }
}
