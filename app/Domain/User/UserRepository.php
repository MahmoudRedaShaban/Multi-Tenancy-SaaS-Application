<?php

namespace App\Domain\User;


interface UserRepository
{
    public function save(UserEntity $user): void;
    public function findById(string $id): ?UserEntity;
    public function findByEmail(string $email): ?UserEntity;
    public function all(): array;
    public function delete(string $id): void;
}
