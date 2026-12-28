<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class BdappsService
{
    public function requestOtp(string $msisdn): array
    {
        return $this->post('/otp/request', [
            'subscriberId'        => "tel:{$msisdn}",
            'applicationMetaData' => ['client' => 'MOBILEAPP'],
        ]);
    }

    public function verifyOtp(string $referenceNo, string $otp): array
    {
        return $this->post('/otp/verify', compact('referenceNo', 'otp'));
    }

    public function status(string $subscriberId): array
    {
        return $this->post('/subscription/getStatus', compact('subscriberId'));
    }

    public function unsubscribe(string $subscriberId): array
    {
        return $this->post('/subscription/send', ['subscriberId' => $subscriberId, 'action' => '0']);
    }

    public static function cleanStatus(?string $status): string
    {
        return strtoupper(trim((string) $status, " ."));
    }

    private function post(string $path, array $data): array
    {
        // No automatic retries: these calls can affect billing.
        $response = Http::baseUrl(config('bdapps.base_url'))
            ->asJson()->acceptJson()->timeout(20)
            ->post($path, [
                'applicationId' => config('bdapps.app_id'),
                'password'      => config('bdapps.password'),
            ] + $data);

        $body = $response->json() ?? [];

        // Never log the password or OTP.
        Log::info('bdapps', [
            'path'   => $path,
            'http'   => $response->status(),
            'code'   => $body['statusCode'] ?? null,
            'detail' => $body['statusDetail'] ?? null,
        ]);

        if (! $response->successful() || ($body['statusCode'] ?? null) !== 'S1000') {
            throw new RuntimeException($body['statusDetail'] ?? 'bdapps request failed');
        }

        return $body;
    }
}
