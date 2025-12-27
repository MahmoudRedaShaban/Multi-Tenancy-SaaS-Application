<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Stancl\Tenancy\Database\Models\Domain as ModelsDomain;

class Domain extends ModelsDomain
{
    use HasFactory;

    protected static function booted(): void
    {
        parent::booted();

        // static::creating(function($domain){
        //     $domain->domain = $domain->domain . '.'.config('tenancy.central_domains')[0];
        // });
    }
}
