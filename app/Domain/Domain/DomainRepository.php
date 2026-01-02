<?php

namespace App\Domain\Domain;

interface DomainRepository
{
    public function save(DomainEntity $domain): void;
    public function findById(string $id): ?DomainEntity;
    public function findByDomain(string $domain): ?DomainEntity;
    public function findByTenantId(string $tenantId): array;
    public function all(): array;

    public function delete(DomainEntity $domain): void;


}
