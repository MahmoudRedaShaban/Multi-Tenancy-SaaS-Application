<?php

namespace App\Domain\User;

class UserEntity
{
    public function __construct(private ?string $id, private string $name, private string $email, private string $password, private ?string $tenantId=null)
    {
    }

    public static function create(string $name, string $email, string $password, ?string $tenantId = null): self
    {
        return new self(null, $name, $email, $password, $tenantId);
    }

    public function id(): ?string
    {
        return $this->id;
    }

    public function name(): string
    {
        return $this->name;
    }

    public function email(): string
    {
        return $this->email;
    }

    public function password(): string
    {
        return $this->password;
    }

    public function tenantId(): ?string
    {
        return $this->tenantId;
    }

    public function setId(string $id): void
    {
        $this->id = $id;
    }
}
