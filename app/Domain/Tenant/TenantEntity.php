<?php

namespace App\Domain\Tenant;

use App\Domain\ValueObjects\DomainName;

class TenantEntity
{
    public function __construct(private ?string $id, private string $name, private DomainName $domain)
    {
    }

    public static function create(string $name, DomainName $domain):self
    {
        return new self(null, $name, $domain);
    }

    public function id(): ?string
    {
        return $this->id;
    }

    public function name(): string
    {
        return $this->name;
    }

    public function domain(): DomainName
    {
        return $this->domain;
    }

    public function setId(string $id):void
    {
        $this->id = $id;
    }
}
