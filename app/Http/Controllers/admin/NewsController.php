<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\admin\NewsRequest;
use App\Models\admin\News;
use App\Models\admin\NewsData;
use App\Models\admin\NewsImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class NewsController extends Controller
{
    public function index(Request $request)
    {
        $query = News::query()
            ->when($request->srcText, function($q, $srcText) {
                $q->where(function($query) use ($srcText) {
                    $query->where("title", "like", "%{$srcText}%")
                        ->orWhere('sub_title', 'like', "%{$srcText}%");
                });
            })

            ->when($request->srcDateFrom, function($q, $srcDateFrom) {
                $q->whereDate('created_at', '>=', $srcDateFrom);
            })
            ->when($request->srcDateTo, function($q, $srcDateTo) {
                $q->whereDate('created_at', '<=', $srcDateTo);
            })
            
            ->when($request->srcCategory, function($q, $brand) {
                $q->whereIn('category', (array)$brand);
            })
            ->when($request->srcDivision, function($q, $category) {
                $q->whereIn('division', (array)$category);
            });
        $records = $query->latest('id')->paginate(20);
        
        $search = $request;
        
        return view('admin.news.index', compact('records', 'search'));
    }
    
    public function create()
    {
        return view('admin.news.create');
    }

    public function store(NewsRequest $request)
    {
        $storeData = $request->validated();
        $storeData['scheduled_at'] = $request->scheduled_at ?? date('Y-m-d H:i:s', strtotime($request->news_date));
        $storeData['created_by'] = Auth::user()->id;
        $isInsert = News::create($storeData);
        $newsid = $isInsert->id;

        if ($isInsert) {
            NewsData::create([
                'news_id' => $newsid,
                'description' => $request->description,
                'created_by' => Auth::id(),
            ]);
            
            // IMAGE
            if ($request->hasFile('image1')) {
                $file = $request->file('image1');
                $filename = '0'.time() . '.' . $file->getClientOriginalExtension();
                $isupoaded = Storage::putFileAs('news', $file, $filename);
                
                if ($isupoaded) {
                    $fileData[] = [
                        'news_id'=> $newsid,
                        'file_name'=> $filename,
                        'file_path'=> 'news/' . $filename,
                        'alt_text'=> $request->alt_text1,
                        'caption'=> $request->caption1,
                        'sort_order'=> 1,
                        'is_primary'=> $request->is_primary_3 ? 1 : 0,
                        'is_active'=> 1,
                        'created_by'=> Auth::id(),
                    ];
                }
            }

            if ($request->hasFile('image2')) {
                $file = $request->file('image2');
                $filename = '1'.time() . '.' . $file->getClientOriginalExtension();
                $isupoaded = Storage::putFileAs('news', $file, $filename);
                if ($isupoaded) {
                    $fileData[] = [
                        'news_id'=> $newsid,
                        'file_name'=> $filename,
                        'file_path'=> 'news/' . $filename,
                        'alt_text'=> $request->alt_text2,
                        'caption'=> $request->caption2,
                        'sort_order'=> 2,
                        'is_primary'=> $request->is_primary_3 ? 1 : 0,
                        'is_active'=> 1,
                        'created_by'=> Auth::id(),
                    ];
                }
            }

            if ($request->hasFile('image3')) {
                $file = $request->file('image3');
                $filename = '1'.time() . '.' . $file->getClientOriginalExtension();
                $isupoaded = Storage::putFileAs('news', $file, $filename);
                if ($isupoaded) {
                    $fileData[] = [
                        'news_id'=> $newsid,
                        'file_name'=> $filename,
                        'file_path'=> 'news/' . $filename,
                        'alt_text'=> $request->alt_text3,
                        'caption'=> $request->caption3,
                        'sort_order'=> 3,
                        'is_primary'=> $request->is_primary_3 ? 1 : 0,
                        'created_by'=> Auth::id(),
                    ];
                }
            }
            if (!empty($fileData)) {
                NewsImage::insert($fileData);
            }
            //===IMAGE END
            
            session()->flash('successMessage', 'News created successfully!');
        } else {
            session()->flash('errorMessage', 'News creating failed!');
        }

        // return back();
        return redirect()->action([self::class, 'index']);
    }

    public function show($id)
    {
        $data = News::findorfail($id);
        return view('admin.news.show', compact('data'));
    }

    public function edit($id)
    {
        $data = News::findorfail($id);
        return view('admin.news.edit', compact( 'data'));
    }

    public function update(NewsRequest $request, $id)
    {
        $newsid = $id;
        $data = News::findOrFail($id);
        $updateNews = $request->validated();
        $storeData['scheduled_at'] = $request->scheduled_at ?? date('Y-m-d H:i:s', strtotime($request->news_date));
        $updateNews['updated_by'] = Auth::user()->id;
        $isUpdated = $data->update($updateNews);
                
        if ($isUpdated) {
            $data->newsData()->update([
                'description' => $request->description,
                'updated_by'  => Auth::id(),
            ]); 
            
            // IMAGE 
            if ($request->hasFile('image1')) {
                $file = $request->file('image1');
                $filename = '0'.time() . '.' . $file->getClientOriginalExtension();
                $isupoaded = Storage::putFileAs('news', $file, $filename);
                if ($isupoaded) {
                    NewsImage::updateOrCreate(
                        [
                            'news_id' => $newsid,
                            'file_name' => $request->old_image1
                        ],
                        [
                            'file_name' => $filename,
                            'file_path' => 'news/' . $filename,
                            'alt_text' => $request->alt_text1,
                            'caption' => $request->caption1,
                            'sort_order' => 1,
                            'is_primary' => $request->is_primary_1 ? 1 : 0,
                            'updated_by' => Auth::id(),
                        ]
                    );
                }
            }

            if ($request->hasFile('image2')) {
                $file = $request->file('image2');
                $filename = '1'.time() . '.' . $file->getClientOriginalExtension();
                $isupoaded = Storage::putFileAs('news', $file, $filename);
                if ($isupoaded) {
                    NewsImage::updateOrCreate(
                        [
                            'news_id' => $newsid,
                            'file_name' => $request->old_image2
                        ],
                        [
                            'file_name' => $filename,
                            'file_path' => 'news/' . $filename,
                            'alt_text' => $request->alt_text2,
                            'caption' => $request->caption2,
                            'sort_order' => 2,
                            'is_primary' => $request->is_primary_2 ? 1 : 0,
                            'updated_by' => Auth::id(),
                        ]
                    );
                }
            }

            if ($request->hasFile('image3')) {
                $file = $request->file('image3');
                $filename = '1'.time() . '.' . $file->getClientOriginalExtension();
                $isupoaded = Storage::putFileAs('news', $file, $filename);
                if ($isupoaded) {
                    NewsImage::updateOrCreate(
                        [
                            'news_id' => $newsid,
                            'file_name' => $request->old_image3
                        ],
                        [
                            'file_name' => $filename,
                            'file_path' => 'news/' . $filename,
                            'alt_text' => $request->alt_text3,
                            'caption' => $request->caption3,
                            'sort_order' => 3,
                            'is_primary' => $request->is_primary_3 ? 1 : 0,
                            'updated_by' => Auth::id(),
                        ]
                    );
                }
            }

            //DELETE IMAGE IF UPLOADED NEW ONE
            if($request->hasFile('old_image1')){
                Storage::delete('news/' . $data->old_image1);
            }            
            if($request->hasFile('old_image2')){
                Storage::delete('news/' . $data->old_image2);
            }
            if($request->hasFile('old_image3')){
                Storage::delete('news/' . $data->old_image3);
            }

            if (!empty($fileData)) {
                NewsImage::insert($fileData);
            }
            //===IMAGE END


            session()->flash('successMessage', 'news updated successfully!');
        } else {
            session()->flash('errorMessage', 'news updating failed!');
        }
        
        return redirect(route('news.show', $id));
    }

    public function destroy($id)
    {
        $data = News::findOrFail($id);
        if($data->newsData){
            $data->newsData()->delete();
        }
        if($data->newsImage){
            $data->newsImage()->delete();
        }
        $isDelete = $data->delete();

        if ($isDelete) {
            if($data->newsImage){
                foreach($data->newsImage as $iVal){
                    if (Storage::exists('news/' . $iVal->file_name)) {
                        Storage::delete('news/' . $iVal->file_name);
                    }                            
                }
            }           
            
            session()->flash('successMessage', 'news delete successfully!');
        } else {
            session()->flash('errorMessage', 'news deleting failed!');
        }
        return redirect()->action([self::class, 'index']);
    }

    public function destroyImage($id)
    {
        $data = NewsImage::findOrFail($id);
        $isDelete = $data->delete();
        if ($isDelete) {
            if (!empty($data)) {
                if (Storage::exists('news/' . $data->image)) {
                    Storage::delete('news/' . $data->image);
                }
            }
            session()->flash('successMessage', 'news image delete successfully!');
        } else {
            session()->flash('errorMessage', 'news image deleting failed!');
        }
        return back();
    }

    public function isactive(Request $request){
        // \DB::enableQueryLog();
        $id = $request->id;
        $status = $request->status;
        $data = News::findOrFail($id);
        $updateData['is_active'] = $status;
        $updateData['updated_by'] = Auth::user()->id;
        $isUpdated = $data->update($updateData);
        // $query = \DB::getQueryLog();       
        // dd($query);

        if ($isUpdated) {
            session()->flash('successMessage', 'Data updated successfully!');
        } else {
            session()->flash('errorMessage', 'Data update failed!');
        }
        return back();
    }

    public function exportPdf(Request $request)
    {
        $query = News::query()
            ->when($request->srcText, function($q, $srcText) {
                $q->where(function($query) use ($srcText) {
                    $query->where("title", "like", "%{$srcText}%")
                        ->orWhere('description', 'like', "%{$srcText}%");
                });
            })
            //srcDivision 
            ->when($request->srcDivision, function($q, $category) {
                $q->whereIn('division', (array)$category);
            })
            ->when($request->srcCategory, function($q, $brand) {
                $q->whereIn('brand_id', (array)$brand);
            });
        $records = $query->latest('id')->paginate(1);
        
        // return view('admin.news.pdf', compact('records'));
        
        // $pdf = Pdf::loadView('admin.news.pdf', compact('records'));
        // return $pdf->download('news.pdf');
        
    }
}
