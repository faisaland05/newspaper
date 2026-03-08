<?php

namespace App\Http\Controllers\ui;

use App\Http\Controllers\admin\AdvertisementController;
use App\Http\Controllers\Controller;
use App\Models\admin\Advertisement;
use App\Models\admin\Company;
use App\Models\admin\News;
use App\Models\admin\VideoNews;
use Illuminate\Http\Request;

class PagesController extends Controller
{
    public function latest(){
        $company = Company::first();

        $record = News::where([
            'is_active' => true, 'category' => 1
        ])
        ->latest('news_date') //DESC
        ->oldest('news_type') //ASC
        ->limit(15)
        ->select('id', 'news_date', 'category', 'title', 'sub_title','view_count', 'created_at')
        ->get();
        // dd($record);
        
        $video_record = VideoNews::where([
            'is_active' => true, 'category' => 1
        ])
        ->latest('news_date')
        ->limit(5)
        ->select('id', 'news_date', 'category', 'title', 'sub_title','view_count', 'video_link', 'file_name')
        ->get();

        $adRecord = Advertisement::where([
             'is_active' => true,'category' => 7
        ])
        ->where('ad_start', '<=', now(), )->where('ad_end', '>=', now())
        ->oldest('order') //ASC
        ->limit(4)
        ->select('id', 'ad_section', 'title', 'sub_title','view_count', 'file_type', 'file_name', 'ad_link')
        ->get();

        return view('latest', compact('company','record','video_record','adRecord'));
    }
    
    public function bangladesh(){
        $company = Company::first();

        $record = News::where([
            'is_active' => true, 'category' => 2
        ])
        ->latest('news_date') //DESC
        ->oldest('news_type') //ASC
        ->limit(15)
        ->select('id', 'news_date', 'category', 'title', 'sub_title','view_count', 'created_at')
        ->get();

        $video_record = VideoNews::where([
            'is_active' => true, 'category' => 2
        ])
        ->latest('news_date') //DESC
        ->oldest('news_type') //ASC
        ->select('id', 'news_date', 'category', 'title', 'sub_title', 'video_link', 'file_name')
        ->first();
        // dd($video_record);
        
        return view('bangladesh', compact('company','record','video_record'));
    }

    public function world(){
        $company = Company::first();
        $record = News::where([
            'is_active' => true, 'category' => 3
        ])
        ->latest('news_date') //DESC
        ->oldest('news_type') //ASC
        ->limit(15)
        ->select('id', 'news_date', 'category', 'title', 'sub_title','view_count', 'created_at')
        ->get();

        return view('world', compact('company','record'));
    }

    public function business(){
        $company = Company::first();
        
        $record = News::where([
             'is_active' => true,'category' => 4
        ])
        ->latest('news_date') //DESC
        ->oldest('news_type') //ASC
        ->limit(15)
        ->select('id', 'news_date', 'category', 'title', 'sub_title','view_count', 'created_at')
        ->get();
        
        $video_record = VideoNews::where([
            'is_active' => true, 'category' => 2
        ])
        ->latest('news_date')
        ->select('id', 'news_date', 'category', 'title', 'sub_title', 'video_link', 'file_name')
        ->first();

        return view('business', compact('company','record','video_record'));
    }

    public function politics(){
        $company = Company::first();

        $record = News::where([
             'is_active' => true,'category' => 5
        ])
        ->latest('news_date') //DESC
        ->oldest('news_type') //ASC
        ->limit(15)
        ->select('id', 'news_date', 'category', 'title', 'sub_title','view_count', 'created_at')
        ->get();

        return view('politics', compact('company','record'));
    }

    public function sports(){
        $company = Company::first();

        $record = News::where([
             'is_active' => true,'category' => 6
        ])
        ->latest('news_date') //DESC
        ->oldest('news_type') //ASC
        ->limit(15)
        ->select('id', 'news_date', 'category', 'title', 'sub_title','view_count', 'created_at')
        ->get();

        return view('sports', compact('company','record'));
    }

    public function intertainment(){
        $company = Company::first();

        $record = News::where([
             'is_active' => true,'category' => 7
        ])
        ->latest('news_date') //DESC
        ->oldest('news_type') //ASC
        ->limit(15)
        ->select('id', 'news_date', 'category', 'title', 'sub_title','view_count', 'created_at')
        ->get();


        $adRecord = Advertisement::where([
             'is_active' => true,'category' => 7
        ])
        ->where('ad_start', '<=', now(), )->where('ad_end', '>=', now())
        ->oldest('order') //ASC
        ->limit(4)
        ->select('id', 'ad_section', 'title', 'sub_title', 'file_type', 'file_name', 'ad_link')
        ->get();

        // dd($adRecord);

        return view('intertainment', compact('company','record','adRecord'));
    }

    public function openion(){
        $company = Company::first();

        $record = News::where([
             'is_active' => true,'category' => 8
        ])
        ->latest('news_date') //DESC
        ->oldest('news_type') //ASC
        ->limit(15)
        ->select('id', 'news_date', 'category', 'title', 'sub_title','view_count', 'created_at')
        ->get();

        return view('openion', compact('company','record'));
    }

    public function job(){
        $company = Company::first();

        $record = News::where([
             'is_active' => true,'category' => 9
        ])
        ->latest('news_date') //DESC
        ->oldest('news_type') //ASC
        ->limit(15)
        ->select('id', 'news_date', 'category', 'title', 'sub_title','view_count', 'created_at')
        ->get();

        return view('job', compact('company','record'));
    }

    public function lifestyle(){
        $company = Company::first();

        $record = News::where([
             'is_active' => true,'category' => 10
        ])
        ->latest('news_date') //DESC
        ->oldest('news_type') //ASC
        ->limit(15)
        ->select('id', 'news_date', 'category', 'title', 'sub_title','view_count', 'created_at')
        ->get();

        return view('lifestyle', compact('company','record'));
    }

    public function video(){
        $company = Company::first();

        return view('video', compact('company'));
    }

    //============
    public function about(){
        $company = Company::first();

        return view('about', compact('company'));
    }

    public function faq(){
        $company = Company::first();

        return view('faq', compact('company'));
    }

    public function contact(){
        $company = Company::first();

        return view('contact', compact('company'));
    }
}
