<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Company;

use App\Http\Resources\CompanyResource;

class CompanyController extends Controller
{
    /**
     * Display the specified resource.
     */
    public function show(Company $company)
    {
        $company->load('employees')->loadCount('employees');
        
        return new CompanyResource($company);
    }
}
