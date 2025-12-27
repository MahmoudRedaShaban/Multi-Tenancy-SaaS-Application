<?php

namespace App\Http\Controllers;

use App\Http\Requests\RegisteredTenantRequest;
use App\Models\Tenant;
use Illuminate\Http\Request;

class RegisteredTenantController extends Controller
{
    public function create()
    {
        return view('auth.register');
    }
    public function store(RegisteredTenantRequest $request)
    {
        // create core | reposiroy and | service |
        $tenant = Tenant::create($request->validated()); //Test
        $tenant->createDomain(['domain'=>$request->domain]);
    }
}
