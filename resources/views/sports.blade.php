@extends('layouts.app')
@section('content') 
    @php
        $first_one = $record->take(1);
        $second_two = $record->slice(1,2);
        $third_four = $record->slice(3,4);
        $fourth_three = $record->slice(7,3);
        $fifth_rest = $record->slice(10);
    @endphp
    <section id="center" class="news_pg pt-5 pb-5">
        <div class="container-xl">
            <div class="row news_pg1">

                <!-- LEFT COLUMN -->
                <div class="col-md-8">
                    <div class="news_pg1_left">

                        <!-- 01 -->
                        <div class="news_pg1_left1 position-relative">
                            @if ($first_one->isNotEmpty())
                                @php
                                    $val = $first_one[0];
                                    $image = asset('storage/news/'.$val->newsImage[0]->file_name );
                                    $description = $val->newsData['description'];
                                    // Split by closing paragraph tag
                                    $paragraphs = preg_split('/(<\/p>)/i', $description, -1, PREG_SPLIT_DELIM_CAPTURE);
                                @endphp
                                <!--  -->
                                <div class="news_pg1_left1_inner">
                                    <a href="news_detail.html"><img src="{{ $image }}" class="img-fluid" alt="abc"></a>
                                </div>
                                <div class="news_pg1_left1_inner1 position-absolute bottom-0 px-3 bg_back w-100 h-100 top-0">
                                    <ul class="mb-0">
                                        <li class="d-flex">
                                            <span class="flex-column">
                                                <b class="d-block fs-3 mt-3 mb-2">
                                                    <a class="text-white link" href="news_detail.html">{{ substr($val->title, 0, 255) }}</a>
                                                </b>
                                            </span>
                                        </li>
                                        <li class="justify-content-between d-flex border-top mt-2 pt-2"> 
                                            <span class="text-light font_12">
                                                <i class="bi bi-calendar me-1 col_orange"></i> {{date('d M Y', strtotime($val->news_date))}}
                                                <i class="bi bi-eye me-1 col_orange ms-2"></i> {{ isset($val->view_count) ? $val->view_count : 0 }}
                                                <i class="bi bi-clock col_orange ms-2 me-2"></i> {{ isset($val->created_at) ? $val->created_at->diffForHumans() : '' }}
                                            </span>
                                            <span class="d-flex font_13 mt-1">
                                                <a class="text-white link me-3" href="news_detail.html"><i class="bi bi-heart"></i></a>
                                                <a class="text-white link" href="news_detail.html"><i class="bi bi-share"></i></a>
                                            </span>
                                        </li>
                                    </ul>
                                </div>
                            @endif
                        </div>
                    
                        <!-- 02 -->
                        <div class="news_pg1_left2 row mt-4 row-cols-1 row-cols-sm-2 row-cols-md-2">
                            @if ($second_two->isNotEmpty())
                                @foreach ($second_two as $ke => $val)
                                    @php
                                        $image = asset('storage/news/'.$val->newsImage[0]->file_name );

                                        $description = isset($val->newsData) ? $val->newsData['description'] : '';

                                        // Split by closing paragraph tag
                                        $paragraphs = preg_split('/(<\/p>)/i', $description, -1, PREG_SPLIT_DELIM_CAPTURE);
                                    @endphp
                                    <div class="col mb-4">
                                        <div class="news_pg1_left2_left border_light">
                                            <div style="height:230px; width:100%; overflow:hidden;">
                                                <a href="{{ route('news', $val->id) }}">
                                                    <img src="{{ $image }}" class="img-fluid w-100 h-100" alt="abc" style="object-fit: cover;">
                                                </a>
                                            </div>
                                            <ul class="mb-0 p-3">
                                                <li class="d-flex flex-column fw-bold" style="height:80px; overflow:hidden;">
                                                    <a href="{{ route('news', $val->id) }}">{{ isset($val->title) ? substr($val->title, 0, 255) : '' }}</a>    
                                                </li>
                                                <li class="justify-content-between d-flex border-top"> 
                                                    <span class="text-muted font_11 mt-3">
                                                        <i class="bi bi-calendar col_orange me-1"></i> {{date('d M Y', strtotime($val->news_date))}}
                                                        <i class="bi bi-eye col_orange ms-2 me-1"></i> {{ isset($val->view_count) ? $val->view_count : 0 }}
                                                        <i class="bi bi-clock col_orange ms-2"></i> {{ isset($val->created_at) ? $val->created_at->diffForHumans() : '' }}
                                                    </span>
                                                </li>                                                
                                            </ul>
                                        </div>
                                    </div>
                                @endforeach
                            @else
                                <div class="col">
                                    <div class="news_pg1_left2_left border_light">
                                        <a href="news_detail.html"><img src="{{ asset('assets/ui/image/26.jpg') }}" class="img-fluid" alt="abc"></a>
                                        <ul class="mb-0 p-3">
                                            <li class="d-flex">
                                            <span class="flex-column">
                                                <span class="d-inline-block  font_13 p-1 px-3 bg-success text-white">Sport</span>
                                                <b class="d-block  mt-3 mb-2"><a href="news_detail.html">Lorem Amet to oppose Sessions for attorney generals porta</a></b>
                                            </span>
                                            </li>
                                            <li class="justify-content-between d-flex border-top mt-2 pt-2"> 
                                            <span class="font_12"><img src="{{ asset('assets/ui/image/24.jpg') }}" class="me-2 rounded-circle" alt="abc"> Nulla Quis - <span class="text-muted">Aug 17, 2016</span></span>
                                            <span class="d-flex font_13 mt-1">
                                            <a class="me-3" href="news_detail.html"><i class="bi bi-heart"></i></a>
                                            <a  href="news_detail.html"><i class="bi bi-share"></i></a>
                                            </span>
                                            </li>
                                            
                                        </ul>
                                    </div>
                                </div>
                            @endif
                        </div>

                        <!-- 03 -->
                        <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3">
                            @if ($fourth_three->isNotEmpty())
                                @foreach ($fourth_three as $ke => $val)
                                    @php
                                        $image = asset('storage/news/'.$val->newsImage[0]->file_name );

                                        $description = $val->newsData['description'];

                                        // Split by closing paragraph tag
                                        $paragraphs = preg_split('/(<\/p>)/i', $description, -1, PREG_SPLIT_DELIM_CAPTURE);
                                    @endphp
                                    <div class="col">
                                        <div class="trend_2_inner">
                                            <div class="trend_2_in position-relative">
                                                <div class="trend_2_in1" style="height:170px; overflow:hidden;">
                                                    <a href="{{ route('news', $val->id) }}">
                                                        <img src="{{ $image }}" class="img-fluid" alt="abc" style="height:100%;">
                                                    </a>
                                                </div>
                                                <div class="trend_2_in2 position-absolute top-0 p-2">
                                                    <b class="d-inline-block bg_orange text-white p-1 px-3 font_11 text-uppercase rounded-1">New</b>
                                                </div>
                                            </div>
                                            <div class="trend_2_inner_last mt-3">
                                                <div class="d-block  mb-1" style="height:75px;">
                                                    <a href="{{ route('news', $val->id) }}">{{ substr($val->title, 0, 255) }}</a>
                                                </div>
                                                <span class="text-muted font_11 fw-bold  text-uppercase">
                                                    <i class="bi bi-calendar me-1 col_orange ms-2"></i> {{date('d M Y', strtotime($val->news_date))}}
                                                    <i class="bi bi-eye me-1 col_orange ms-2"></i> {{ isset($val->view_count) ? $val->view_count : 0 }}
                                                </span>
                                                <div class="text-muted font_11 ps-2">
                                                    <i class="bi bi-clock col_orange me-1"></i> {{ isset($val->created_at) ? $val->created_at->diffForHumans() : '' }}
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            @else
                                <div class="col">
                                    <div class="trend_2_inner">
                                        <div class="trend_2_in position-relative">
                                            <div class="trend_2_in1">
                                                <a href="news_detail.html"><img src="{{ asset('assets/ui/image/6.jpg') }}" class="img-fluid" alt="abc"></a>
                                            </div>
                                            <div class="trend_2_in2 position-absolute top-0 p-2">
                                                <b class="d-inline-block bg_orange text-white p-1 px-3 font_11 text-uppercase rounded-1">New</b>
                                            </div>
                                        </div>
                                        <div class="trend_2_inner_last mt-3">
                                            <b class="d-block  mb-1"><a href="news_detail.html">Incididunt ut labore et dolore magna aliqua Ut enim</a></b>
                                            <span class="text-muted font_11 fw-bold  text-uppercase">
                                                <i class="bi bi-calendar me-1 col_orange"></i> Aug 13, 2016
                                                <i class="bi bi-heart me-1 col_orange ms-2"></i> 22
                                            </span>
                                            <p class="mt-2">It is a long established fact that a reader a page when looking at its layout.</p>
                                            <span class="font_13"> <a class="col_orange" href="news_detail.html">Popular</a> <i class="bi bi-clock col_orange me-2  ms-3"></i> 6 min read</span>
                                        </div>
                                    </div>
                                </div>
                            @endif			
                        </div>
                        <!--  -->

                        <!-- 04 -->
                        <div class="news_pg1_left2 row mt-4 row-cols-1 row-cols-sm-2 row-cols-md-2">
                            @if ($fifth_rest->isNotEmpty())
                                @foreach ($fifth_rest as $ke => $val)
                                    @php
                                        $image = asset('storage/news/'.$val->newsImage[0]->file_name );

                                        $description = isset($val->newsData) ? $val->newsData['description'] : '';

                                        // Split by closing paragraph tag
                                        $paragraphs = preg_split('/(<\/p>)/i', $description, -1, PREG_SPLIT_DELIM_CAPTURE);
                                    @endphp
                                    <div class="col mb-4">
                                        <div class="news_pg1_left2_left border_light">
                                            <div style="height:230px; width:100%; overflow:hidden;">
                                                <a href="{{ route('news', $val->id) }}">
                                                    <img src="{{ $image }}" class="img-fluid w-100 h-100" alt="abc" style="object-fit: cover;">
                                                </a>
                                            </div>
                                            <ul class="mb-0 p-3">
                                                <li class="d-flex flex-column fw-bold" style="height:80px; overflow:hidden;">
                                                    <a href="{{ route('news', $val->id) }}">{{ isset($val->title) ? substr($val->title, 0, 255) : '' }}</a>    
                                                </li>
                                                <li class="justify-content-between d-flex border-top"> 
                                                    <span class="text-muted font_11 mt-3">
                                                        <i class="bi bi-calendar col_orange me-1"></i> {{date('d M Y', strtotime($val->news_date))}}
                                                        <i class="bi bi-eye col_orange ms-2 me-1"></i> {{ isset($val->view_count) ? $val->view_count : 0 }}
                                                        <i class="bi bi-clock col_orange ms-2"></i> {{ isset($val->created_at) ? $val->created_at->diffForHumans() : '' }}
                                                    </span>
                                                </li>                                                
                                            </ul>
                                        </div>
                                    </div>
                                @endforeach
                            @else
                                <div class="col">
                                    <div class="news_pg1_left2_left border_light">
                                        <a href="news_detail.html"><img src="{{ asset('assets/ui/image/26.jpg') }}" class="img-fluid" alt="abc"></a>
                                        <ul class="mb-0 p-3">
                                            <li class="d-flex">
                                            <span class="flex-column">
                                                <span class="d-inline-block  font_13 p-1 px-3 bg-success text-white">Sport</span>
                                                <b class="d-block  mt-3 mb-2"><a href="news_detail.html">Lorem Amet to oppose Sessions for attorney generals porta</a></b>
                                            </span>
                                            </li>
                                            <li class="justify-content-between d-flex border-top mt-2 pt-2"> 
                                            <span class="font_12"><img src="{{ asset('assets/ui/image/24.jpg') }}" class="me-2 rounded-circle" alt="abc"> Nulla Quis - <span class="text-muted">Aug 17, 2016</span></span>
                                            <span class="d-flex font_13 mt-1">
                                            <a class="me-3" href="news_detail.html"><i class="bi bi-heart"></i></a>
                                            <a  href="news_detail.html"><i class="bi bi-share"></i></a>
                                            </span>
                                            </li>
                                            
                                        </ul>
                                    </div>
                                </div>
                            @endif
                        </div>

                    </div>
                </div>


                <!-- ROGHT COLUMN -->
                <div class="col-md-4">
                    <div class="news_pg1_right">

                        <div class="news_pg1_right1 bg_light py-4 px-3">
                            <b class="d-inline-block p-1 px-3 text-uppercase  text-white bg_orange">Trending News</b>
                            <hr class="line mt-0 mb-4 bg_orange">
                            <ul class="mb-0 border-top pt-3">
                                @if ($third_four->isNotEmpty())
                                    @foreach ($third_four as $ke => $val)
                                        @php
                                            $image = asset('storage/news/'.$val->newsImage[0]->file_name );
                                            $description = isset($val->newsData) ? $val->newsData['description'] : '';
                                            // Split by closing paragraph tag
                                            $paragraphs = preg_split('/(<\/p>)/i', $description, -1, PREG_SPLIT_DELIM_CAPTURE);
                                        @endphp
                                        <li class="d-flex border-bottom  pb-3 mb-3">
                                            <span class="pe-3"><a href="news_detail.html"><img width="100" alt="abc" src="{{ $image }}"></a></span>
                                            <span class="flex-column lh-1">
                                                <b class="d-block font_13  mt-2 lh-base"><a href="news_detail.html">{{ isset($val->title) ? substr($val->title, 0, 450) : '' }}</a></b>
                                            </span>
                                        </li>
                                    @endforeach
                                @else
                                    <li class="d-flex border-bottom  pb-3 mb-3">
                                        <span class="pe-3"><a href="news_detail.html"><img width="100" alt="abc" src="{{ asset('assets/ui/image/25.jpg') }}"></a></span>
                                        <span class="flex-column lh-1">
                                            <span class="text-muted font_12 fw-bold">  Sport</span>
                                            <b class="d-block font_13  mt-2 lh-base"><a href="news_detail.html">Vestibulum quis odio  viverra at magna ac bibendum</a></b>
                                        </span>
                                    </li>
                                @endif
                            </ul>
                        </div>


                        <div class="news_pg1_right1 bg_light py-4 px-3 mt-4">
                            <b class="d-inline-block p-1 px-3 text-uppercase  text-white bg_orange">Our Newsletter</b>
                            <hr class="line mt-0 mb-4 bg_orange">
                            <b class="px-3 text-uppercase font_12 border-top pt-3 d-block">Subscribe Now!</b>
                            <p class="px-3 mt-2 mb-3">Aliqm Lorem Ante, Dapibus In, Viverra Feugiat Phasellus.</p>
                            <div class="input-group px-3">
                                <input type="text" class="form-control font_12" placeholder="Your Email address...">
                                <span class="input-group-btn">
                                    <button class="btn btn-primary bg_orange border-0 rounded-0 p-3 px-4 font_11" type="button"> SEND </button>
                                </span>
                            </div>
                        </div>

                        <div class="news_pg1_right1 bg_light py-4 px-3 mt-4">
                            <b class="d-inline-block p-1 px-3 text-uppercase  text-white bg_orange">Twitter Feed</b>
                            <hr class="line mt-0 mb-4 bg_orange">
                            <ul class="mb-0 font_13 family_1">
                                <li class="d-flex">
                                    <span class="me-3"><a class="text-info" href="news_detail.html"><i class="bi bi-twitter"></i></a></span>
                                    <span>
                                    <span class="d-block col_orange mb-1">About 2 days ago</span>
                                    Nuncekon dolor mi, accumsan quis ante id, eleifend suscipit  augue eros, consectetur eu eleifend inno, eget condimentum auctor</span>
                                </li>
                                <li class="d-flex mt-3">
                                    <span class="me-3"><a class="text-info" href="news_detail.html"><i class="bi bi-twitter"></i></a></span>
                                    <span>
                                    <span class="d-block col_orange mb-1">About 4 days ago</span>
                                    Aliquam erat volutpat. Proin rhoncus est ac ipsum varius fermentum. Integer a odio ornare mauris pharetra suscipitot. Integer vulputate elit erat.</span>
                                </li>
                                <li class="d-flex mt-3">
                                    <span class="me-3"><a class="text-info" href="news_detail.html"><i class="bi bi-twitter"></i></a></span>
                                    <span>
                                    <span class="d-block col_orange mb-1">About 5 days ago</span>
                                    Praesent sapien massa, convallis a pellentesque nec, egestas non nisi. Donec sollicitudin molestie malesuada. Mauris blandit aliquet elit"</span>
                                </li>
                            </ul>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </section>
@endsection