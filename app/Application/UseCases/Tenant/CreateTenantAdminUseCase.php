<?php

namespace App\Application\UseCases\Tenant;

use App\Application\DTOs\CreateTenantAdminInputDTO;
use App\Application\DTOs\CreateTenantAdminOutputDTO;
use App\Domain\User\UserEntity;
use App\Domain\User\UserRepository;
use App\Domain\ValueObjects\Email;
use App\Domain\ValueObjects\Password;

class CreateTenantAdminUseCase
{
    public function __construct(private UserRepository $user_repository)
    {
    }

    public function execute(CreateTenantAdminInputDTO $input): CreateTenantAdminOutputDTO
    {
        // Validate input
        $email  = new Email($input->email);
        $password  = new Password($input->password);

        // Create user entity
        $user = UserEntity::create(
            name: $input->name,
            email: $email,
            password: $password,
            tenantId: $input->tenantId
        );

        // Save User (db||||)
        $this->user_repository->save($user);
        return new CreateTenantAdminOutputDTO(
            userId: $user->id(),
            name: $user->name(),
            email: $user->email()->value(),
            tenantId: $user->tenantId()
        );
    }
}
