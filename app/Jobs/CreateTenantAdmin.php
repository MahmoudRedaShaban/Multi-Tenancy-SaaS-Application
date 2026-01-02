<?php

namespace App\Jobs;

use App\Application\DTOs\CreateTenantAdminInputDTO;
use App\Application\UseCases\Tenant\CreateTenantAdminUseCase;
use App\Models\Tenant;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class CreateTenantAdmin implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(public Tenant $tenant)
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(CreateTenantAdminUseCase $useCase): void
    {
            $this->tenant->run(function () use($useCase) {
                    // Create DTO with tenant data
                    $inputDTO = new  CreateTenantAdminInputDTO(
                        tenantId: $this->tenant->id,
                        name: $this->tenant->name,
                        email: $this->tenant->email,
                        password: $this->tenant->password,
                    );
                    // Execute use case
                    $useCase->execute($inputDTO);
            });
    }
}
