<?php

namespace App\Http\Controllers\ui;

use App\Http\Controllers\Controller;
use App\Models\admin\Company;
use App\Models\admin\News;
use Illuminate\Http\Request;

class Details extends Controller
{
    public function show($id){
        $company = Company::first();
        $data = News::findorfail($id);
        $relatedNews = array();
        $trandingNews = array();
        if($data){
            $relatedNews = News::where([
                'is_active' => true, 'category' => $data->category
            ])
            ->where('id', '!=', $id)
            ->latest('news_date')
            ->limit(20)
            ->select('id', 'news_date', 'category', 'title', 'sub_title','view_count')
            ->get();
        }

        // increase view count
        // $data->increment('view_count');
        if (!session()->has('news_'.$data->id)) {
            $data->increment('view_count');
            session()->put('news_'.$data->id, true);
        }

        return view('details', compact('company','data','relatedNews'));
    }
}
