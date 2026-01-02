<?php

namespace App\Domain\Domain;


class DomainEntity
{
    public function __construct(private ?string $id, private string $domain, private string $tenantId)
    {
    }

    public static function create(string $domain, string $tenantId)
    {
        return new self(null, $domain, $tenantId);
    }

    public function iid():?string
    {
        return $this->id;
    }


    public function domain(): string
    {
        return $this->domain;
    }

    public function tenantId(): string
    {
        return $this->tenantId;
    }

    public function setId(string $id)
    {
        $this->id = $id;
    }
}
