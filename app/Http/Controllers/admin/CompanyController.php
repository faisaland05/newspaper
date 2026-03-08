<?php

namespace App\Http\Controllers\admin;


use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

use App\Models\admin\Company;
use App\Http\Controllers\Controller;
use App\Http\Requests\admin\CompanyRequest;

class CompanyController extends Controller
{
    public function index()
    {
        $data = Company::query()->first();
        if ($data) {
            return view('admin.company.show', compact('data'));
        } else {
            return view('admin.company.create');
        }
    }

    public function store(CompanyRequest $request)
    {
        $storeData = $request->validated();
        if ($request->hasFile('company_logo')) {
            $file = $request->file('company_logo');
            // $filename = time() . '.' . $file->getClientOriginalExtension();
            $filename = $request->company_name . '.' . $file->getClientOriginalExtension();
            $isupoaded = Storage::putFileAs('company', $file, $filename);

            if ($isupoaded) {
                $storeData['company_logo'] = $filename;
            }
        }
        $storeData['created_by'] = Auth::user()->id;

        $isInsert = Company::create($storeData);

        if ($isInsert) {
            session()->flash('successMessage', 'User created successfully!');
        } else {
            session()->flash('errorMessage', 'User creating failed!');
        }

        return redirect()->action([self::class, 'index']);
    }

    public function show($id)
    {
        $data = Company::findOrFail($id);
        return view('admin.company.show', compact('data'));
    }

    public function edit($id)
    {
        $data = Company::findOrFail($id);
        return view('admin.company.edit', compact('data'));
    }

    public function update(CompanyRequest $request, $id)
    {
        $data = Company::findOrFail($id);
        $storeData = $request->validated();

        if ($request->hasFile('company_logo')) {
            $file = $request->file('company_logo');
            $filename = $data->company_name . '.' . $file->getClientOriginalExtension();
            $isupoaded = Storage::putFileAs('company', $file, $filename);
            if ($isupoaded) {
                if (Storage::exists('company/' . $data->company_logo)) {
                    Storage::delete('company/' . $data->company_logo);
                }
                $storeData['company_logo'] = $filename;
            }
        }

        $storeData['updated_by'] = Auth::user()->id;
        $isUpdated = $data->update($storeData);

        if ($isUpdated) {
            session()->flash('successMessage', 'Company updated successfully!');
        } else {
            session()->flash('errorMessage', 'Company updating failed!');
        }

        // return back();
        return redirect(route('company.show', $id));
    }
}
