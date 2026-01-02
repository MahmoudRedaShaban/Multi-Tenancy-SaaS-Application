<?php

namespace   App\Domain\ValueObjects;


class DomainName
{
    private string $domain;
    public function __construct(string $domain)
    {
        if(empty($domain)){
            throw new \InvalidArgumentException("Domain name cannot be empty");
        }

        if (!preg_match('/^([a-z0-9]([a-z0-9-]{0,61}[a-z0-9])?\.)*[a-z0-9]([a-z0-9-]{0,61}[a-z0-9])?$/i', $domain)) {
            throw new \InvalidArgumentException("Invalid domain format: {$domain}");
        }

        $this->domain = strtolower($domain);
    }

    public function value(): string
    {
        return $this->domain;
    }

    public function equals(DomainName $other): bool
    {
        return $this->domain === $other->domain;
    }

    public function __toString()
    {
        return $this->domain;
    }
}
