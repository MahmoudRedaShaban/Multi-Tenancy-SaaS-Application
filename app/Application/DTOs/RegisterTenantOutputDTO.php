<?php

namespace App\Application\DTOs;


readonly class  RegisterTenantOutputDTO
{
    public function __construct(
        public string $tenantId,
        public string $tenantName,
        public string $domain,
        public string $adminEmail,
    )
    {
    }
}
