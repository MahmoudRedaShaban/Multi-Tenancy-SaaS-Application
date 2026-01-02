<?php

namespace App\Http\Controllers;

use App\Application\DTOs\RegisterTenantInputDTO;
use App\Application\UseCases\Tenant\RegisterTenantUseCase;
use App\Http\Requests\RegisteredTenantRequest;
use Illuminate\Http\Request;

class RegisteredTenantController extends Controller
{
    public function __construct(
        private RegisterTenantUseCase $register_tenant_use_case
    )
    {
    }

    public function create()
    {
        return view('auth.register');
    }
    public function store(RegisteredTenantRequest $request)
    {
        try {
            // Create DTO from request
            $inputDto = RegisterTenantInputDTO::fromRequest($request->validated());

            // Execute use case
            $outputDTO = $this->register_tenant_use_case->execute($inputDto);

            // Get the tenant and redirect
            $tenant = \App\Models\Tenant::find($outputDTO->tenantId);

            return redirect(tenant_route($tenant->domains->first()->domain,'tenant.login'));
        } catch  (\Exception $e) {
            return back()
                ->withErrors(['error' => 'Failed to register tenant: ' . $e->getMessage()])
                ->withInput();
        }
    }


}
