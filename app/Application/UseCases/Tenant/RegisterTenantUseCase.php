<?php

namespace App\Application\UseCases\Tenant;

use App\Application\DTOs\RegisterTenantInputDTO;
use App\Application\DTOs\RegisterTenantOutputDTO;
use App\Application\Services\TenantRegisterationService;
use App\Domain\ValueObjects\DomainName;
use App\Domain\ValueObjects\Email;

class RegisterTenantUseCase
{
    public function __construct(private TenantRegisterationService $tenant_registeration_service)
    {
    }
    public function execute(RegisterTenantInputDTO $input):RegisterTenantOutputDTO
    {
        // Validate Input
        $this->validateInput($input);
        // Register tenant with domain and Cloudflare DNS
        $tenant = $this->tenant_registeration_service->registerTenant(
            $input->company,
            $input->domain,
            config('tenancy.central_domain'),
        );

        return new RegisterTenantOutputDTO(
             tenantId: $tenant->id(),
            tenantName: $tenant->name(),
            domain: $tenant->domain()?->value(),
            adminEmail: $input->email,
        );
    }

    public function validateInput(RegisterTenantInputDTO $input)
    {
        // Validate email
        $email = new Email($input->email);

        // Validate domain
        $domain = new DomainName($input->domain);

        if (empty($input->company)) {
            throw new \InvalidArgumentException("Company name is required.");
        }
        // Validate password strength
        if (strlen($input->password) < 8) {
            throw new \InvalidArgumentException('Password must be at least 8 characters');
        }
    }


}
