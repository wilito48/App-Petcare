<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Company;
use App\Http\Requests\UpdateCompanyRequest;

class CompanyController extends Controller
{
    public function edit() {
        $company = Company::first() ?? new Company();
        return view('admin.company', compact('company'));
    }

    public function update(UpdateCompanyRequest $request) {
        $data = $request->validated();
        
        $company = Company::first() ?? new Company();
        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('company_logos', 'public');
        }
        $company->fill($data)->save();
        return back()->with('message', 'Datos de la empresa actualizados.');
    }
}
