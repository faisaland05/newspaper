<?php

namespace App\Http\Controllers\admin;

//EXCEL
use App\Imports\UsersImport;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Validators\ValidationException;
//EXCEL END

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\admin\UserRequest;

class UserController extends Controller
{
    public function login()
    {
        return view('user_login');
    }
    public function orders()
    {
        return view('user_login');
    }

    public function index(Request $request)
    {
        $sql = User::query()
        ->when($request->srcText, function($q, $srcText){
            $q->where("name","like","%".$srcText."%")
            ->orWhere("email","like","%".$srcText."%")
            ->orWhere("phone","like","%".$srcText."%");
        });
        // if ($request->srcText) {
        //     $sql->whereAny(['name', 'phone', 'email'], 'LIKE', '%' . $request->srcText . '%');
        // }
        $records = $sql->latest('id')->paginate(50);
        $search = $request;

        return view('admin.user.index', compact('records', 'search'));
    }

    public function create()
    {
        return view('admin.user.create');
    }

    public function store(UserRequest $request)
    {
        $storeData = $request->validated();

        if ($request->hasFile('profile')) {
            $file = $request->file('profile');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $isupoaded = Storage::putFileAs('users', $file, $filename);
            if ($isupoaded) {
                $storeData['profile'] = $filename;
            }
        }
        $storeData['created_by'] = Auth::user()->id;
        $data = User::create($storeData);
        if ($data) {
            session()->flash('successMessage', 'User created successfully!');
        } else {
            session()->flash('errorMessage', 'User creating failed!');
        }
        return redirect()->action([self::class, 'index']);
    }
    public function show($id)
    {
        // $data = User::with(['creator', 'updater'])->findOrFail($id);
        $data = User::findOrFail($id);

        return view('admin.user.show', compact('data'));
    }
    public function edit($id)
    {
        $data = User::findOrFail($id);

        return view('admin.user.edit', compact('data'));
    }
    public function update(UserRequest $request, $id)
    {
        $data = User::findOrFail($id);
        $storeData = $request->validated();

        if ($request->hasFile('profile')) {
            $file = $request->file('profile');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $isupoaded = Storage::putFileAs('users', $file, $filename);
            if ($isupoaded) {
                if (Storage::exists('users/' . $data->profile)) {
                    Storage::delete('users/' . $data->profile);
                }
                $storeData['profile'] = $filename;
            }
        }
        $storeData['updated_by'] = Auth::user()->id;
        if (empty($storeData['password'])) {
            unset($storeData['password']);
        }        
        $isUpdated = $data->update($storeData);

        if ($isUpdated) {
            session()->flash('successMessage', 'User updated successfully!');
        } else {
            session()->flash('errorMessage', 'User updating failed!');
        }

        return redirect()->action([self::class, 'index']);
    }
    public function destroy($id)
    {
        $data = User::findOrFail($id);
        $isDelete = $data->delete();

        if ($isDelete) {
            Storage::delete('products/' . $data->profile);

            session()->flash('successMessage', 'User delete successfully!');
        } else {
            session()->flash('errorMessage', 'User deleting failed!');
        }

        return redirect()->action([self::class, 'index']);
    }

    //===EXCEL
    public function isactive(Request $request){
        // \DB::enableQueryLog();
        $id = $request->id;
        $status = $request->status;
        $data = User::findOrFail($id);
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