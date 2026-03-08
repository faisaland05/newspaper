<?php

namespace App\Http\Controllers\ui;

use App\Http\Controllers\Controller;
use App\Models\admin\Advertisement;
use App\Models\admin\Company;
use App\Models\admin\News;
use App\Models\admin\VideoNews;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(){
        $company = Company::first();

        $breakingNews = News::where([
            'is_active' => true, 'news_type' => 1 // 'Breaking News'
        ])
        ->latest('news_date')
        ->limit(5)
        ->select('id', 'news_date', 'category', 'title', 'sub_title','view_count')
        ->get();
        

        $banarNews = News::where([
            'is_active' => true
        ])
        ->where('banar', '>', 0)
        ->latest('news_date')
        ->limit(4)
        ->select('id', 'news_date', 'category', 'title', 'sub_title', 'view_count', 'banar') // Added 'banar' here
        ->get();


        $topNews = News::where([
            'is_active' => true, 'banar' => null, 'news_type' => 2 // 'Top News'
        ])
        ->latest('news_date')
        ->limit(11)
        ->select('id', 'news_date', 'category', 'title', 'sub_title','view_count')
        ->get();


        //  1 => 'সর্বশেষ' Latest
        $latestNews = News::where('is_active', true)
        ->where('news_type', '!=', 1)
        ->where('category', 1)
        ->latest('news_date')
        ->limit(5)
        ->select('id', 'news_date', 'category', 'title', 'sub_title','view_count')
        ->get();

        // 5 => 'রাজনীতি',
        $politicalNews = News::where('is_active', true)
        ->where('news_type', '!=', 1)
        ->where('category', 5)
        ->latest('news_date')
        ->limit(5)
        ->select('id', 'news_date', 'category', 'title', 'sub_title','view_count')
        ->get();

        // 2 => 'বাংলাদেশ',
        $bangladeshNews = News::where('is_active', true)
        ->where('news_type', '!=', 1)
        ->where('category', 2)
        ->latest('news_date')
        ->limit(6)
        ->select('id', 'news_date', 'category', 'title', 'sub_title','view_count')
        ->get();

        // 2 => 'বাণিজ্য',
        $businessNews = News::where('is_active', true)
        ->where('news_type', '!=', 1)
        ->where('category', 4)
        ->latest('news_date')
        ->limit(5)
        ->select('id', 'news_date', 'category', 'title', 'sub_title','view_count')
        ->get();

        // 6 => 'খেলাধুলা',
        $sportsNews = News::where('is_active', true)
        ->where('news_type', '!=', 1)
        ->where('category', 6)
        ->latest('news_date')
        ->limit(5)
        ->select('id', 'news_date', 'category', 'title', 'sub_title','view_count')
        ->get();

        // 6 => 'খেলাধুলা',
        $videoNews = VideoNews::where('is_active', true)
        ->latest('news_date')
        ->limit(6)
        ->select('id', 'news_date', 'category', 'title', 'sub_title', 'video_link', 'file_name')
        ->get();

        $adRecord = Advertisement::where([
             'is_active' => true,'category' => null
        ])
        ->where('ad_start', '<=', now(), )->where('ad_end', '>=', now())
        ->oldest('order') //ASC
        ->limit(4)
        ->select('id', 'ad_section', 'title', 'sub_title', 'file_type', 'file_name', 'ad_link')
        ->get();
        // dd();
        // dd($adRecord);
        return view('index', compact('company','breakingNews','banarNews','topNews', 'latestNews', 'politicalNews', 'bangladeshNews','businessNews', 'sportsNews','videoNews','adRecord'));
    }
}
