<?php

namespace App\Application\DTOs;


class RegisterTenantInputDTO
{
    public function __construct(
        public string $company,
        public string $domain,
        public string $name,
        public string $email,
        public string $password
        )
    {
    }

    public static function fromRequest(array $data): self
    {
        return new self(
            company: $data['company'],
            domain: $data['domain'],
            name: $data['name'],
            email: $data['email'],
            password: $data['password'],
        );
    }
}
