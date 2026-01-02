<?php

namespace App\Domain\Tenant;

use App\Domain\ValueObjects\DomainName;

interface TenantRepository
{
    public function save(TenantEntity $tenant): void;
    public function findById(string $id): ?TenantEntity;
    public function findByDomain(DomainName $domain): ?TenantEntity;
    public function all( ): array;
    public function delete(string $id):void;
}
