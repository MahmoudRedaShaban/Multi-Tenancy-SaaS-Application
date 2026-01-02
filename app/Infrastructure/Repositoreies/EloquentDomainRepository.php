<?php

namespace App\Infrastructure\Repositoreies;

use App\Domain\Domain\DomainEntity;
use App\Domain\Domain\DomainRepository;
use App\Models\Domain as DomainModel;

class  EloquentDomainRepository implements DomainRepository
{
    public function save(DomainEntity $domain): void
    {
        $model = DomainModel::firstOrNew(['id'=> $domain->id()]);

        $model->fill([
            'domain' => $domain->domain(),
            'tenant_id' => $domain->tenantId(),
        ]);

        $model->save();

        if(!$domain->id()){
            $domain->setId($model->id);
        }
    }

    public function findById(string $id): ?DomainEntity
    {
        $model  = DomainModel::find($id);

        if(!$model){
            return null;
        }
        return $this->mapToEntity($model);
    }
    public function findByDomain(string $domain): ?DomainEntity
    {
        $model = DomainModel::where('domain',$domain)->first();

        if(!$model){
            return null;
        }
        return $this->mapToEntity($model);
    }

    public function findByTenantId(string $tenantId): array
    {
        return DomainModel::where('tenant_id', $tenantId)
            ->get()
            ->map(fn($model)  => $this->mapToEntity($model) )
            ->toArray();
    }

    public function all(): array
    {
        return DomainModel::all()->map(fn($model) => $this->mapToEntity($model))->toArray();
    }

    public function delete(string $id): void
    {
        DomainModel::destroy($id);
    }
    private function mapToEntity(DomainModel $model){
        return new DomainEntity(
            id: $model->id,
            domain: $model->domain,
            tenantId: $model->tenant_id,
        );
    }


}
