<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\admin\ArchiveNews;
use App\Models\admin\ArchiveNewsData;
use App\Models\admin\ArchiveNewsImage;
use App\Models\admin\News;
use App\Models\admin\NewsData;
use App\Models\admin\NewsImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ArchiveNewsController extends Controller
{
    public function index(Request $request)
    {
        $query = ArchiveNews::query()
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
        
        return view('admin.archive.index', compact('records', 'search'));
    }

    public function store(Request $request)
    {
        $archive = '';
        if($request->news_id){
            $data = News::with(['newsData', 'newsImage'])->findOrFail($request->news_id);
            if($data){                
                // ===== Archive News =====
                $archive = ArchiveNews::create([
                    'news_date'   => $data->news_date,
                    'news_type'   => $data->news_type,
                    'category'    => $data->category,
                    'division'    => $data->division,
                    'district'    => $data->district,
                    'title'       => $data->title,
                    'sub_title'   => $data->sub_title,
                    'view_count'  => $data->view_count,
                    'is_active'   => $data->is_active,
                    'created_by'  => $data->created_by,
                    'updated_by'  => $data->updated_by,
                ]);

                // ===== Archive NewsData =====
                if ($data->newsData) {
                    ArchiveNewsData::create([
                        'archive_news_id' => $archive->id,
                        'description'     => $data->newsData->description,
                        'created_by'      => $data->newsData->created_by,
                        'updated_by'      => $data->newsData->updated_by,
                    ]);
                }

                // ===== Archive Images =====
                if ($data->newsImage && $data->newsImage->count()) {
                    foreach ($data->newsImage as $image) {
                        ArchiveNewsImage::create([
                            'archive_news_id' => $archive->id,
                            'file_name'       => $image->file_name,
                            'is_active'       => $image->is_active,
                        ]);
                    }
                }

                // ===== Delete Original Data (Children First) =====
                $data->newsData()->delete();
                $data->newsImage()->delete();
                $data->delete();
                if($data->newsImage()){
                    foreach($data->newsImage as $iVal){
                        if (Storage::exists('news/' . $iVal->file_name)) {
                            Storage::move('news/'. $iVal->file_name, 'archive/'. $iVal->file_name);
                        }                            
                    }
                }
                
            }
        }

        if ($archive) {
            session()->flash('successMessage', 'News Archived successfully!');
        } else {
            session()->flash('errorMessage', 'News Archive creation failed!');
        }

        return back();
    }

    public function show($id)
    {
        $data = ArchiveNews::findorfail($id);
        return view('admin.archive.show', compact('data'));
    }

    public function destroy($id)
    {
        $data = ArchiveNews::findOrFail($id);
        $isDelete = $data->delete();
        if ($isDelete) {
            $data->archive_newsData()->delete();
            $data->archive_newsImage()->delete();

            foreach($data->archive_newsImage as $iVal){
                if (Storage::exists('archive/' . $iVal->file_name)) {
                    Storage::delete('archive/' . $iVal->file_name);
                }                            
            }

            session()->flash('successMessage', 'Archive news deleted successfully!');
        } else {
            session()->flash('errorMessage', 'Archive news deleting failed!');
        }
        return redirect()->action([self::class, 'index']);
    }

    public function exportPdf(Request $request)
    {
        $query = ArchiveNews::query()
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
        
        // return view('admin.archive.pdf', compact('records'));
        
        // $pdf = Pdf::loadView('admin.archive.pdf', compact('records'));
        // return $pdf->download('news.pdf');
        
    }

    //===UNURCHIVE
    public function update(Request $request)
    {
        $archive = '';
        if($request->news_id){
            $data = ArchiveNews::with(['archive_newsData', 'archive_newsImage'])->findOrFail($request->news_id);
            // dd($data);
            
            if($data){                
                // ===== Archive News =====
                $archive = News::create([
                    'news_date'   => $data->news_date,
                    'news_type'   => $data->news_type,
                    'category'    => $data->category,
                    'division'    => $data->division,
                    'district'    => $data->district,
                    'title'       => $data->title,
                    'sub_title'   => $data->sub_title,
                    'view_count'  => $data->view_count,
                    'is_active'   => $data->is_active,
                    'created_by'  => $data->created_by,
                    'updated_by'  => $data->updated_by,
                ]);

                // ===== Archive NewsData =====
                if ($data->archive_newsData) {
                    NewsData::create([
                        'news_id' => $archive->id,
                        'description'     => $data->archive_newsData->description,
                        'created_by'      => $data->archive_newsData->created_by,
                        'updated_by'      => $data->archive_newsData->updated_by,
                    ]);
                }

                // ===== Archive Images =====
                if ($data->archive_newsImage && $data->archive_newsImage->count()) {
                    foreach ($data->archive_newsImage as $image) {
                        NewsImage::create([
                            'news_id' => $archive->id,
                            'file_name'       => $image->file_name,
                            'is_active'       => $image->is_active,
                        ]);
                    }
                }

                // ===== Delete Original Data (Children First) =====
                $data->archive_newsData()->delete();
                $data->archive_newsImage()->delete();
                $data->delete();
                if($data->archive_newsImage()){
                    foreach($data->archive_newsImage as $iVal){
                        if (Storage::exists('archive/' . $iVal->file_name)) {
                            Storage::move('archive/'. $iVal->file_name, 'news/'. $iVal->file_name);
                        }                            
                    }
                }
            }
        }
        
        if ($archive) {
            session()->flash('successMessage', 'News Archived successfully!');
        } else {
            session()->flash('errorMessage', 'News Archive creation failed!');
        }

        return back();
    }
}
