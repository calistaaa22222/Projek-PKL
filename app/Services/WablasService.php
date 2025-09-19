<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WablasService
{
    protected string $url;
    protected string $token;
    protected string $secret;

    public function __construct()
    {
        $this->url    = rtrim(config('services.wablas.url'), '/');
        $this->token  = config('services.wablas.token');
        $this->secret = config('services.wablas.secret');
    }

    public function sendMessage(string $phone, string $message): ?array
    {
        try {
           //dd($this->token, $this->secret);
            $response = Http::withHeaders([
                'Authorization' => $this->token,
            ])->asForm()->post("{$this->url}/api/send-message", [
                'phone'   => $phone,
                'message' => $message,
                'secret'  => $this->secret, 
            ]);

            return $response->json();
        } catch (\Exception $e) {
            Log::error("Gagal kirim pesan Wablas: " . $e->getMessage());
            return null;
        }
    }
}