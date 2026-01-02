<?php

namespace App\Domain\User;

use App\Domain\ValueObjects\Email;
use App\Domain\ValueObjects\Password;

class UserEntity
{
    public function __construct(private ?string $id, private string $name, private Email $email, private Password $password, private ?string $tenantId=null)
    {
    }

    public static function create(string $name, Email $email, Password $password, ?string $tenantId = null): self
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

    public function email(): Email
    {
        return $this->email;
    }

    public function password(): Password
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
