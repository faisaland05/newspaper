<?php

namespace App\Http\Controllers\admin;

use App\Models\admin\Brand;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\admin\BrandRequest;

class BrandController extends Controller
{
    public function index(Request $request)
    {
        $sql = Brand::query();
        if ($request->srcText) {
            $sql->whereAny(['brand_name'], 'LIKE', '%' . $request->srcText . '%');
        }
        $records = $sql->latest('id')->paginate(10);
        $search = $request;
        return view('admin.brand.index', compact('records', 'search'));
    }

    public function create()
    {
        return view('admin.brand.create');
    }

    public function store(BrandRequest $request)
    {
        $storeData = $request->validated();

        if ($request->hasFile('brand_logo')) {
            $file = $request->file('brand_logo');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $isupoaded = Storage::putFileAs('brand', $file, $filename);
            if ($isupoaded) {
                $storeData['brand_logo'] = $filename;
            }
        }
        $storeData['created_by'] = Auth::user()->id;
        $data = Brand::create($storeData);

        if ($data) {
            session()->flash('successMessage', 'Brand created successfully!');
        } else {
            session()->flash('errorMessage', 'Brand creating failed!');
        }

        return redirect()->action([self::class, 'index']);
    }

    public function show(Brand $brand)
    {
        //
    }

    public function edit($id)
    {
        $data = Brand::findOrFail($id);

        return view('admin.brand.edit', compact('data'));
    }

    public function update(BrandRequest $request, $id)
    {
        $data = Brand::findOrFail($id);
        $storeData = $request->validated();

        if ($request->hasFile('brand_logo')) {
            $file = $request->file('brand_logo');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $isupoaded = Storage::putFileAs('brand', $file, $filename);
            if ($isupoaded) {
                if (Storage::exists('brand/' . $data->brand_logo)) {
                    Storage::delete('brand/' . $data->brand_logo);
                }
                $storeData['brand_logo'] = $filename;
            }
        }

        $storeData['updated_by'] = Auth::user()->id;
        $isUpdated = $data->update($storeData);

        if ($isUpdated) {
            session()->flash('successMessage', 'Product updated successfully!');
        } else {
            session()->flash('errorMessage', 'Product updating failed!');
        }

        return redirect()->action([self::class, 'index']);
    }

    public function destroy($id)
    {
        $data = Brand::findOrFail($id);
        $isDelete = $data->delete();

        if ($isDelete) {
            Storage::delete('brand/' . $data->brand_logo);

            session()->flash('successMessage', 'Brand delete successfully!');
        } else {
            session()->flash('errorMessage', 'Brand deleting failed!');
        }

        return redirect()->action([self::class, 'index']);
    }
    public function isactive(Request $request){
        // \DB::enableQueryLog();
        $id = $request->id;
        $status = $request->status;
        $data = Brand::findOrFail($id);
        $updateData['is_active'] = $status;
        $updateData['updated_by'] = Auth::user()->id;
        $isUpdated = $data->update($updateData);
        // $query = \DB::getQueryLog();       

        if ($isUpdated) {
            session()->flash('successMessage', 'Data updated successfully!');
        } else {
            session()->flash('errorMessage', 'Data update failed!');
        }
        return back();
    }
}