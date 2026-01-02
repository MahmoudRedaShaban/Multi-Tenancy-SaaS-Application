<?php
namespace App\Infrastructure\Repositoreies;

use App\Domain\Tenant\TenantEntity;
use App\Domain\Tenant\TenantRepository;
use App\Domain\ValueObjects\DomainName;
use App\Models\Tenant as TenantModel;
use Stancl\Tenancy\Facades\Tenancy;

class  EloquentTenantRepository implements TenantRepository
{
    public function save(TenantEntity $tenant): void
    {
        $model = TenantModel::firstOrNew(['id'=> $tenant->id()]);

        $model->fill([
            'name' => $tenant->name(),
        ]);

        if(!$model->exists){
            $model->id = Tenancy::tenant()->make();
        }

        $model->save();

        if(!$tenant->id()){
            $tenant->setId($model->id);
        }
    }



    public function findById(string $id): ?TenantEntity
    {
        $model = TenantModel::find($id);

        if(!$model){
            return null;
        }
        return $this->mapToEntity($model);
    }

    public function findByDomain(DomainName $domain): ?TenantEntity
    {
        $model = TenantModel::whereHas('domains', function($query) use($domain){
            $query->where('domain', $domain->value());
        });

        if(!$model){
            return null;
        }

        return $this->mapToEntity($model->first());
    }

    public function all(): array
    {
        return TenantModel::all()->map(fn($model) => $this->mapToEntity($model))->toArray();
    }

    public function delete(string $id): void
    {
        TenantModel::destroy($id);
    }

    public function mapToEntity(TenantModel $model): TenantEntity
    {
        return new TenantEntity(
            $model->id,
            $model->name,
            new DomainName($model->domains()->first()?->domain ?? 'unknown')
        );
        return $entity;
    }
}
