<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Stancl\Tenancy\Contracts\TenantWithDatabase;
use Stancl\Tenancy\Database\Concerns\HasDatabase;
use Stancl\Tenancy\Database\Concerns\HasDomains;

class Tenant extends \Stancl\Tenancy\Database\Models\Tenant implements TenantWithDatabase
{
    use HasFactory, HasDomains, HasDatabase;

    protected static function booted()
    {
        static::creating(function($tenant){
            $tenant->password = bcrypt($tenant->password); // hash password in action  createing new user in tenant
        });
        return parent::booted();
    }
}
