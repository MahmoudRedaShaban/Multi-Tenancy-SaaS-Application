<?php

namespace App\Application\Services;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;

class CloudflareDNSService
{
    private Client $client;
    private string $apiToken;
    private string $zoneId;

    public function __construct()
    {
        $this->apiToken = config('services.cloudflare.api_token', '');
        $this->zoneId = config('services.cloudflare.zone_id', default: '');
        $this->client = new Client([
            'base_uri' => 'https://api.cloudflare.com/client/v4/',
            'headers' => [
                'Authorization' => "Bearer {$this->apiToken}",
                'Content-Type' => 'application/json',
            ],
        ]);
    }
    /**
     * Create a DNS CNAME record for a subdomain
     * @param string $subdomain
     * @param string $targetDomain
     * @return array{data: mixed, success: bool|array{message: string, success: bool}}
     */
    public function createSubdomainRecord(string $subdomain, string $targetDomain): array
    {

        if (!$this->isConfigured()) {
            return ['success' => false, 'message' => 'Cloudflare not configured'];
        }

        try {
            $response = $this->client->post("zones/{$this->zoneId}/dns_records", [
                'json' => [
                    'type' => 'CNAME',
                    'name' => $subdomain,
                    'content' => $targetDomain,
                    'ttl' => 3600,
                    'proxied' => false,
                ],
            ]);

            return [
                'success' => true,
                'data' => json_decode($response->getBody()->getContents(), true),
            ];
        } catch (GuzzleException $e) {
            return [
                'success' => false,
                'message' => 'Failed to create DNS record: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Delete a DNS record
     * @param string $recordId
     * @return array{message: string, success: bool|array{success: bool}}
     */
    public function deleteRecord(string $recordId): array
    {
        if (!$this->isConfigured()) {
            return ['success' => false, 'message' => 'Cloudflare not configured'];
        }

        try {
            $this->client->delete("zones/{$this->zoneId}/dns_records/{$recordId}");

            return ['success' => true];
        } catch (GuzzleException $e) {
            return [
                'success' => false,
                'message' => 'Failed to delete DNS record: ' . $e->getMessage(),
            ];
        }
    }

    private function isConfigured(): bool
    {
        return !empty($this->apiToken) && !empty($this->zoneId);
    }
}
