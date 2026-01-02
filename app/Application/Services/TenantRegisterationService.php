<?php


namespace App\Application\Services;

use App\Domain\Domain\DomainEntity;
use App\Domain\Domain\DomainRepository;
use App\Domain\Tenant\TenantEntity;
use App\Domain\Tenant\TenantRepository;
use App\Domain\ValueObjects\DomainName;
use Stancl\Tenancy\Exceptions\TenantCouldNotBeCreated;

class TenantRegisterationService
{

    public function __construct(
        private TenantRepository $tenant_repository,
        private DomainRepository $domain_repository,
        private CloudflareDNSService $cloudflare_dnsservice
    )
    {
    }

    public function registerTenant(string $company, string $domain, string $centeralDomain=null)
    {
        // Validate Domain
        $domainName = new DomainName($domain);
        // if ($this->domain_repository->exists($domainName)) {
        //     throw new \Exception('Domain already exists');
        // }
        // Create Tenant entity
        $tenant = TenantEntity::create($company, $domainName);
        try {
            // Save tenant to database
            $this->tenant_repository->save($tenant);

            // create domain record
            $fullDomain = $centeralDomain ? "{$domain}.{$centeralDomain}": $domainName->value();

            $domainEntity = DomainEntity::create($fullDomain, $tenant->id());
            $this->domain_repository->save($domainEntity);

            // Create Cloudflare DNS record
            $this->createDNSRecord($domain, $fullDomain);

            return $tenant;
        } catch (\Exception $e) {
            // Rollback on failure
            if ($tenant->id()) {
                $this->tenant_repository->delete($tenant->id());
            }

            throw new TenantCouldNotBeCreated("Failed to register tenant: {$e->getMessage()}");
        }
    }

    private function createDNSRecord(string $subdomain, string $targetDomain): void
    {
        $result = $this->cloudflare_dnsservice->createSubdomainRecord($subdomain, $targetDomain);

        if (!$result['success']) {
            \Log::warning("Failed to create Cloudflare DNS record: {$result['message']}");
        }
    }
}
