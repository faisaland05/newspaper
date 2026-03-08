<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\admin\VideoNewsRequest;
use App\Models\admin\VideoNews;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class VideoNewsController extends Controller
{
    public function index(Request $request)
    {
        $query = VideoNews::query()
            ->when($request->srcText, function($q, $srcText) {
                $q->where(function($query) use ($srcText) {
                    $query->where("title", "like", "%{$srcText}%")
                        ->orWhere('sub_title', 'like', "%{$srcText}%");
                });
            });
        $records = $query->latest('id')->paginate(20);
        
        $search = $request;
        
        return view('admin.video.index', compact('records', 'search'));
    }
    
    public function create()
    {
        return view('admin.video.create');
    }

    public function store(VideoNewsRequest $request)
    {
        $storeData = $request->validated();

        // IMAGE
        if ($request->hasFile('file_name')) {
            $file = $request->file('file_name');
            $filename = '0'.time() . '.' . $file->getClientOriginalExtension();
            $isupoaded = Storage::putFileAs('newsvideo', $file, $filename);
            if ($isupoaded) {
                $storeData['file_name'] = $filename;
            }
        }
        //===IMAGE END        
        $storeData['stock_quantity'] = $request->quantity;
        $storeData['created_by'] = Auth::user()->id;
        $isInsert = VideoNews::create($storeData);
        $newsid = $isInsert->id;

        if ($isInsert) {            
            session()->flash('successMessage', 'News created successfully!');
        } else {
            session()->flash('errorMessage', 'News creating failed!');
        }

        // return back();
        return redirect()->action([self::class, 'index']);
    }

    public function show($id)
    {
        $data = VideoNews::findorfail($id);
        return view('admin.video.show', compact('data'));
    }

    public function edit($id)
    {
        $data = VideoNews::findorfail($id);
        return view('admin.video.edit', compact( 'data'));
    }

    public function update(VideoNewsRequest $request, $id)
    {
        $newsid = $id;
        $data = VideoNews::findOrFail($id);
        $updateNews = $request->validated();

        if ($request->hasFile('file_name')) {
            $file = $request->file('file_name');
            $filename = '0'.time() . '.' . $file->getClientOriginalExtension();
            $isupoaded = Storage::putFileAs('newsvideo', $file, $filename);
            if ($isupoaded) {                
                $updateNews['file_name'] = $filename;
            }
            //DELETE IMAGE IF UPLOADED NEW ONE
            Storage::delete('newsvideo/' . $data->file_name);
        }
        $updateNews['updated_by'] = Auth::user()->id;
        $isUpdated = $data->update($updateNews);
                
        if ($isUpdated) {
            session()->flash('successMessage', 'news updated successfully!');
        } else {
            session()->flash('errorMessage', 'news updating failed!');
        }
        
        return redirect(route('videonews.show', $id));
    }

    public function destroy($id)
    {
        $data = VideoNews::findOrFail($id);
        $isDelete = $data->delete();

        if ($isDelete) {
            if (Storage::exists('newsvideo/' . $data->file_name)) {
                Storage::delete('newsvideo/' . $data->file_name);
            }
            
            session()->flash('successMessage', 'news delete successfully!');
        } else {
            session()->flash('errorMessage', 'news deleting failed!');
        }
        return redirect()->action([self::class, 'index']);
    }
}
