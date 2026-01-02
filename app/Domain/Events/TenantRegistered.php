<?php

namespace App\Domain\Events;


class TenantRegistered
{
   public function __construct(
    public readonly string $tenantId,
    public readonly string $tenantName,
    public readonly string $domain,
    public readonly string $adminName,
    public readonly string $adminemail)
   {
   }
}
