<?php

namespace App\Providers;

use App\Application\Services\CloudflareDNSService;
use App\Application\Services\TenantRegisterationService;
use App\Application\UseCases\Tenant\CreateTenantAdminUseCase;
use App\Application\UseCases\Tenant\RegisterTenantUseCase;
use App\Domain\Domain\DomainRepository;
use App\Domain\Tenant\TenantRepository;
use App\Domain\User\UserRepository;
use App\Infrastructure\Repositoreies\EloquentDomainRepository;
use App\Infrastructure\Repositoreies\EloquentTenantRepository;
use App\Infrastructure\Repositoreies\EloquentUserRepository;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Register Repository Implementations
        $this->app->bind(TenantRepository::class, EloquentTenantRepository::class);
        $this->app->bind(UserRepository::class, EloquentUserRepository::class);
        $this->app->bind(DomainRepository::class, EloquentDomainRepository::class);

        // Register Application Services
        $this->app->singleton(CloudflareDNSService::class, function($app){
            return new CloudflareDNSService();
        });

        $this->app->bind(TenantRegisterationService::class , function($app){

            return new TenantRegisterationService(
                $app->make(TenantRepository::class),
                $app->make(DomainRepository::class),
                $app->make(CloudflareDNSService::class)
            );
        });


        // Register Use Cases
        $this->app->bind(RegisterTenantUseCase::class, function($app){
            return new RegisterTenantUseCase(
                $app->make(TenantRegisterationService::class)
            );
        });

        $this->app->bind(CreateTenantAdminUseCase::class, function($app){
            return new CreateTenantAdminUseCase($app->make(UserRepository::class));
        });


    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
