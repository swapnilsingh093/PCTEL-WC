<?php

namespace App\Services;

use GuzzleHttp\Client;
use Illuminate\Support\Facades\Http;

class ApiService
{
    protected $client;

    public function __construct()
    {
        $this->client = new Client();
    }

    public function getLoginToken()
    {
        $response = $this->client->post('http://api.apc.pctel.com/api/login', [
            'form_params' => [
                'client_id' => env('API_CLIENT_ID'),
                'secret_key' => env('API_SECRET_KEY'),
            ]
        ]);

        $data = json_decode($response->getBody(), true);
        return $data['token'] ?? null;
    }

    public function getAntennaData($token)
    {
        // dd($token);
        $response = $this->client->get('http://api.apc.pctel.com/api/antenna', [
            'headers' => [
                'Authorization' => 'Bearer ' . $token, 
                'Accept' => 'application/json', 
            ],
            'verify' => false, 
        ]);

        return json_decode($response->getBody(), true);
    }

}
 