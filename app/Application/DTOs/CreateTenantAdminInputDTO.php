<?php
namespace App\Application\DTOs;


readonly class CreateTenantAdminInputDTO
{
    public function __construct( public string $tenantId, public string $name, public string $email,public string $password)
    {
    }
}
