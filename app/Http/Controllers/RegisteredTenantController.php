<?php

namespace App\Http\Controllers;

use App\Http\Requests\RegisteredTenantRequest;
use App\Models\Tenant;
use Illuminate\Http\Request;

class RegisteredTenantController extends Controller
{
    public function create()
    {
        return view('auth.register');
    }
    public function store(RegisteredTenantRequest $request)
    {
        // create core | reposiroy and | service |
        $tenant = Tenant::create($request->validated()); //Test
        $tenant->createDomain(['domain'=>$request->domain]);

        // Create subdomain in Cloudflare
        $this->createCloudflareSubdomain($request->domain);

        return redirect(tenant_route($tenant->domains->first()->domain,'tenant.login'));
    }

    private function createCloudflareSubdomain($domain)
    { // Move To Service
        $zoneId = config('services.cloudflare.zone_id');
        $apiToken = config('services.cloudflare.api_token');
        // dd($zoneId, $apiToken,config('app.url'));
        $client = new \GuzzleHttp\Client();

        try {
            $response = $client->post("https://api.cloudflare.com/client/v4/zones/{$zoneId}/dns_records", [
                'headers' => [
                    'Authorization' => "Bearer {$apiToken}",
                    'Content-Type' => 'application/json',
                ],
                'json' => [
                    'type' => 'CNAME',
                    'name' => $domain,
                    'content' => config('tenancy.central_domains')[0],
                    'ttl' => 3600,
                ],
            ]);

            return json_decode($response->getBody(), true);
        } catch (\Exception $e) {
            \Log::error('Cloudflare subdomain creation failed: ' . $e->getMessage());
            throw $e;
        }
    }
}
