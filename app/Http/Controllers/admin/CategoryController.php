<?php

namespace App\Http\Controllers\admin;

use Illuminate\Http\Request;
use App\Models\admin\Category;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\admin\CategoryRequest;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        $sql = Category::query();
        if ($request->srcText) {
            $sql->whereAny(['category_name'], 'LIKE', '%' . $request->srcText . '%');
        }
        $records = $sql->latest('id')->paginate(10);
        $search = $request;
        return view('admin.category.index', compact('records', 'search'));
    }

    public function create()
    {
        $categoryRecord = Category::query()->where(['is_active' => true, 'category_id' => null])->get();
        return view('admin.category.create', compact('categoryRecord'));
    }

    public function store(CategoryRequest $request)
    {
        $storeData = $request->validated();
        if ($request->hasFile('category_image')) {
            $file = $request->file('category_image');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $isupoaded = Storage::putFileAs('category', $file, $filename);
            if ($isupoaded) {
                $storeData['category_image'] = $filename;
            }
        }
        $storeData['created_by'] = Auth::user()->id;
        $isInsert = Category::create($storeData);

        if ($isInsert) {
            session()->flash('successMessage', 'Data generated successfully!');
        } else {
            session()->flash('errorMessage', 'Data generating failed!');
        }

        return redirect()->action([self::class, 'index']);
    }

    public function edit($id)
    {
        $data = Category::findOrFail($id);
        $categoryRecord = Category::query()->where(['is_active' => true, 'category_id' => null])->get();
        // dd($data);
        return view('admin.category.edit', compact('data', 'categoryRecord'));
    }

    public function update(CategoryRequest $request, $id)
    {
        $data = Category::findOrFail($id);
        $storeData = $request->validated();
        if ($request->hasFile('category_image')) {
            $file = $request->file('category_image');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $isupoaded = Storage::putFileAs('category', $file, $filename);
            if ($isupoaded) {
                if (Storage::exists('category/' . $data->category_image)) {
                    Storage::delete('category/' . $data->category_image);
                }
                $storeData['category_image'] = $filename;
            }
        }
        $storeData['updated_by'] = Auth::user()->id;
        $isUpdated = $data->update($storeData);

        if ($isUpdated) {
            session()->flash('successMessage', 'Data updated successfully!');
        } else {
            session()->flash('errorMessage', 'Data updating failed!');
        }

        return redirect()->action([self::class, 'index']);
    }

    public function destroy($id)
    {
        $data = Category::findOrFail($id);
        $isDelete = $data->delete();

        if ($isDelete) {
            Storage::delete('category/' . $data->category_image);

            session()->flash('successMessage', 'Category delete successfully!');
        } else {
            session()->flash('errorMessage', 'Category deleting failed!');
        }

        return redirect()->action([self::class, 'index']);
    }
    
    public function isactive(Request $request){
        // \DB::enableQueryLog();
        $id = $request->id;
        $status = $request->status;
        $data = Category::findOrFail($id);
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