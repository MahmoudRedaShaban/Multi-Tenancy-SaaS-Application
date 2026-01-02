<?php

namespace App\Domain\ValueObjects;

use Illuminate\Support\Facades\Hash;

class Password
{
    private string $hashedPassword;

    public function __construct(string $plainPassword)
    {
        $this->hashedPassword = Hash::make($plainPassword);
    }

    public static function fromHash(string $hashedPassword): self
    {
        $instance = new self('');
        $instance->hashedPassword = $hashedPassword;
        return $instance;
    }

    public function hash(): string
    {
        return $this->hashedPassword;
    }

    public function verify(string $plainPassword): bool
    {
        return Hash::check($plainPassword, $this->hashedPassword);
    }
}
