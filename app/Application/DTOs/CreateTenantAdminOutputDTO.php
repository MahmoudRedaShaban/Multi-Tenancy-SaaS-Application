<?php
namespace App\Application\DTOs;


readonly class CreateTenantAdminOutputDTO
{
    public function __construct(public string $userId, public string $name, public string $email, public string $tenantId)
    {
    }
}
