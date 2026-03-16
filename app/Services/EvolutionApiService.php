<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class EvolutionApiService
{
    protected string $baseUrl;
    protected string $apiKey;

    public function __construct()
    {
        // Default to a typical evolution api local URL if not set
        $this->baseUrl = config('services.evolution.base_url', env('EVOLUTION_API_URL', 'http://evolution-api:8080')); // Use docker compose service name
        $this->apiKey = config('services.evolution.api_key', env('EVOLUTION_API_KEY', '429683C4C977415CAAFCCE10F7D57E11')); // Match docker compose default if any
    }

    /**
     * Creates an instance and returns the QR Code.
     * If instance already exists, you might need a different endpoint like /instance/connect
     */
    public function createInstance(string $instanceName)
    {
        // In a real app, you would check if the instance exists first and call /instance/connect/{instanceName}
        // but for now we follow the user's prompt: "mandar criar a instância e pedir o QR Code"
        
        $response = Http::withHeaders([
            'apikey' => $this->apiKey,
        ])->post($this->baseUrl . '/instance/create', [
            'instanceName' => $instanceName,
            'qrcode' => true,
            'integration' => 'WHATSAPP-BAILEYS',
        ]);
        
        // If it fails because instance exists, let's try to get QR code directly connecting it
        if ($response->failed() && str_contains($response->body(), 'already exists')) {
             return $this->connectInstance($instanceName);
        }

        return $response->json();
    }
    
    public function connectInstance(string $instanceName)
    {
        $response = Http::withHeaders([
            'apikey' => $this->apiKey,
        ])->get($this->baseUrl . '/instance/connect/' . $instanceName);
        
        return $response->json();
    }
}
