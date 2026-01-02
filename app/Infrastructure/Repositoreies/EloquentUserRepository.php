<?php

namespace App\Infrastructure\Repositoreies;

use App\Domain\User\UserEntity;
use App\Domain\User\UserRepository;
use App\Domain\ValueObjects\Email;
use App\Domain\ValueObjects\Password;
use App\Models\User as UserModel;

class EloquentUserRepository implements UserRepository
{
    public function save(UserEntity $user): void
    {
        $model = UserModel::firstOrNew(['id' => $user->id()]);
        $model->fill([
            'name' => $user->name(),
            'email' => $user->email(),
            'email' => $user->password()->hash()
        ]);

        $model->save();

        if (!$user->id()) {
            $user->setId($model->id);
        }

    }

    public function findById(string $id): ?UserEntity
    {
        $model = UserModel::find($id);

        if(!$model){
            return null;
        }

        return $this->mapToEntity($model);
    }

    public function findByEmail(string $email): ?UserEntity
    {
        $model = UserModel::where('email', $email)->first();

        if(!$model){
            return null;
        }
        return $this->mapToEntity($model);
    }

    public function all(): array
    {
        return UserModel::all()->map(fn ($model) => $this->mapToEntity($model))->toArray();
    }

    public function delete(string $id): void
    {
        UserModel::destroy($id);
    }

    public function mapToEntity(UserModel $model): UserEntity
    {
        return UserEntity::create(
            name: $model->name,
            email: new Email($model->email),
            password: Password::fromHash($model->password),
            tenantId: $model->tenant_id ?? null
        );
    }
}
