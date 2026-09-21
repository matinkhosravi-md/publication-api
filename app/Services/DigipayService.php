<?php

namespace App\Services;

use GuzzleHttp\Client;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class DigipayService
{
    protected $client;

    public function __construct()
    {
        $this->client = new Client([ 'base_uri' => env('DIGIPAY_BASE_URL',
            'https://api.mydigipay.com/digipay/api'),
            'timeout' => 60.0,
            'connect_timeout' => 10.0, ]);
    }

    /**
     * گرفتن Access Token از دیجی‌پی
     */
    public function getAccessToken(): string
    {
        $username=config('payment.drivers.digipay.username');
        $password=config('payment.drivers.digipay.password');
        $payload = [ 'username' => $username, 'password' => $password, 'grant_type' => 'password', ];
        try {
            $response = $this->client->post('/digipay/api/oauth/token', [
                'headers' => [
                    'Authorization' => 'Basic ' . base64_encode(config('payment.drivers.digipay.client_id') . ':' . config('payment.drivers.digipay.client_secret')),
                    'Content-Type' => 'application/x-www-form-urlencoded',
                ],
                'form_params' => $payload,
            ]);

            $body = json_decode($response->getBody()->getContents(), true);
            return $body['access_token'] ?? '';
        } catch (\Exception $e) {
            Log::error('Digipay getAccessToken error: ' . $e->getMessage());
            throw new \Exception('خطا در گرفتن توکن دیجی‌پی: ' . $e->getMessage());
        }
    }

    /**
     * ایجاد تیکت پرداخت
     */
    public function createTicket(string $cell_number, int $amount, string $providerId): array
    {
        $token = $this->getAccessToken();
        Cache::put('digipay_token', $token, 120);

        $payload = [
            'cellNumber' => $cell_number,
            'amount' => $amount,
            'providerId' => $providerId,
            'callbackUrl' => config('payment.drivers.digipay.callback_url'),

        ];

        try {
            $response = $this->client->post('/digipay/api/tickets/business?type=11', [
                'headers' => [
                    'Authorization' => 'Bearer ' . $token,
                    'Agent' => 'WEB',
                    'Digipay-Version' => '2022-02-02',
                    'Content-Type' => 'application/json',
                ],
                'json' => $payload,
            ]);

            $body = json_decode($response->getBody()->getContents(), true);
            return $body;
        } catch (\Exception $e) {
            Log::error('Digipay createTicket error: ' . $e->getMessage());
            throw new \Exception('خطا در ایجاد تیکت دیجی‌پی: ' . $e->getMessage());
        }
    }
}
