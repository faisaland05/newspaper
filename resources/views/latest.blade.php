@extends('layouts.app')
@section('content') 
    @php
        $first_three = $record->take(3);
        $second_one = $record->slice(3,1);
        $third_four = $record->slice(4,4);
        $fourth_two = $record->slice(8,2);
        $fifth_four = $record->slice(9,4);
        $sixth_four = $record->slice(13,6);

        //==========ADVERTISEMENT
        $groupedBySection = $adRecord->groupBy('ad_section');

        $section1Ads = $groupedBySection->get(1); // ad_section = 1 এর জন্য
        $section2Ads = $groupedBySection->get(2); // ad_section = 2 এর জন্য
        $section3Ads = $groupedBySection->get(3); // ad_section = 3 এর জন্য
        $section4Ads = $groupedBySection->get(4); // ad_section = 4 এর জন্য
    @endphp
    <section id="center" class="news_pg pt-5 pb-5">
        <div class="container-xl">
            <div class="row news_pg1">

                <!-- LEFT COLUMN -->
                <div class="col-md-8">
                    <div class="travel">
                        <!-- 1 -->
                        <div class="row row-cols-1 row-cols-md-3 mb-4">
                            @if ($first_three->isNotEmpty())
                                @foreach ($first_three as $ke => $val)
                                    @php
                                        $image = asset('storage/news/'.$val->newsImage[0]->file_name );

                                        $description = $val->newsData['description'];

                                        // Split by closing paragraph tag
                                        $paragraphs = preg_split('/(<\/p>)/i', $description, -1, PREG_SPLIT_DELIM_CAPTURE);
                                    @endphp
                                    <div class="col">
                                        <div class="trend_2_inner">

                                            <div class="position-relative">
                                                <a href="{{ route('news', $val->id) }}">
                                                    <img src="{{ $image }}" class="img-fluid" alt="news">
                                                </a>
                                            </div>
                                            <div class="mt-3">
                                                <b>
                                                    <a href="{{ route('news', $val->id) }}">
                                                        {{ substr($val->title, 0, 140) }}
                                                    </a>
                                                </b>
                                                <span class="text-muted font_11">
                                                    <i class="bi bi-calendar me-1 col_orange"></i> {{date('d M Y', strtotime($val->news_date))}}
                                                    <i class="bi bi-eye me-1 col_orange ms-2"></i> {{ isset($val->view_count) ? $val->view_count : 0 }}
                                                    <i class="bi bi-clock col_orange ms-2"></i> {{ isset($val->created_at) ? $val->created_at->diffForHumans() : '' }}
                                                </span>
                                                <div class="mt-2" style="height: 60px; overflow:hidden;">
                                                    <a href="{{ route('news', $val->id) }}">
                                                        {!! ($paragraphs[0]) ?? '' !!}
                                                    </a>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                @endforeach
                            @else
                                <div class="col">
                                    <div class="trend_2_inner">

                                        <div class="position-relative">
                                            <a href="news_detail.html">
                                                <img src="{{ asset('assets/ui/image/27.jpg') }}" 
                                                    class="img-fluid" alt="news">
                                            </a>
                                            <div class="position-absolute top-0 p-2">
                                                <span class="badge bg_orange text-white text-uppercase">
                                                    Politics
                                                </span>
                                            </div>
                                        </div>

                                        <div class="mt-3">
                                            <b>
                                                <a href="news_detail.html">
                                                    Incididunt ut labore et dolore magna aliqua
                                                </a>
                                            </b>
                                            <div class="text-muted small text-uppercase mt-2">
                                                <i class="bi bi-calendar me-1 col_orange"></i> Aug 13, 2016
                                                <i class="bi bi-heart ms-3 me-1 col_orange"></i> 22
                                            </div>
                                            <p class="mt-2">
                                                It is a long established fact that a reader 
                                                when looking at its layout.
                                            </p>
                                        </div>

                                    </div>
                                </div>
                            @endif
                        </div>

                        <!-- 2 -->
                        @if ($second_one->isNotEmpty())
                            @php
                                $val = $second_one[3];
                                $image = asset('storage/news/'.$val->newsImage[0]->file_name );

                                $description = $val->newsData['description'];
                                // Split by closing paragraph tag
                                $paragraphs = preg_split('/(<\/p>)/i', $description, -1, PREG_SPLIT_DELIM_CAPTURE);
                            @endphp
                            <div class="row row-cols-1 row-cols-md-2 news_1_right2_inner">
                                <div class="col">
                                    <div class="trend_2_in position-relative">
                                        <div class="trend_2_in1">
                                            <a href="{{ route('news', $val->id) }}"><img src="{{ $image }}" class="img-fluid" alt="abc"></a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="trend_2_inner_last">
                                        <b class="d-block  mb-1"><a href="{{ route('news', $val->id) }}">{{ substr($val->title, 0, 200) }}</a></b>
                                        <span class="text-muted font_11">
                                            <i class="bi bi-calendar me-1 col_orange"></i> {{date('d M Y', strtotime($val->news_date))}}
                                            <i class="bi bi-eye me-1 col_orange ms-2"></i> {{ isset($val->view_count) ? $val->view_count : 0 }}
                                            <i class="bi bi-clock col_orange ms-2"></i> {{ isset($val->created_at) ? $val->created_at->diffForHumans() : '' }}
                                        </span>
                                        <p class="mt-2"><a href="{{ route('news', $val->id) }}">{!! ($paragraphs[0]) ?? '' !!}</a></p>
                                    </div>
                                </div>
                            </div>
                        @endif
                    
                        <!-- 3 -->                         
                        <div class="row news_1_right2_inner1">
                            <div class="col col-md-12">
                                <div class="news_1_right2_inner1_left">
                                    <ul class="mb-0 mt-4">
                                        @if ($third_four->isNotEmpty())
                                            @foreach ($third_four as $ke => $val)
                                                @php
                                                    $image = asset('storage/news/'.$val->newsImage[0]->file_name );

                                                    $description = $val->newsData['description'];

                                                    // Split by closing paragraph tag
                                                    $paragraphs = preg_split('/(<\/p>)/i', $description, -1, PREG_SPLIT_DELIM_CAPTURE);
                                                @endphp
                                                <li class="d-flex border-bottom mb-3">
                                                    <span>
                                                        <a href="{{ route('news', $val->id) }}">
                                                            <img width="100" alt="abc" src="{{ $image }}">
                                                        </a>
                                                    </span>
                                                    <span class="flex-column ms-3">
                                                        <b class="d-block font_14"><a href="{{ route('news', $val->id) }}">{{ substr($val->title, 0, 140) }}</a></b>
                                                        
                                                        <span class="text-muted font_11">
                                                            <i class="bi bi-calendar col_orange me-1"></i> {{date('d M Y', strtotime($val->news_date))}}
                                                            <i class="bi bi-eye col_orange ms-2 me-1"></i> {{ isset($val->view_count) ? $val->view_count : 0 }}
                                                            <i class="bi bi-clock col_orange ms-2 me-1"></i> {{ isset($val->created_at) ? $val->created_at->diffForHumans() : '' }}
                                                        </span>

                                                        <span class="mt-2 font_14 family_1 d-block"><a href="{{ route('news', $val->id) }}">{!! ($paragraphs[0]) ?? '' !!}</a></span>
                                                    </span>
                                                </li>
                                            @endforeach
                                        @else
                                            <li class="d-flex border-bottom  pb-3 mb-3">
                                                <span><a href="news_detail.html"><img width="100" alt="abc" src="image/31.jpg"></a></span>
                                                <span class="flex-column ms-3">
                                                    <b class="d-block font_14"><a href="news_detail.html">Augue torel tempo libero 001===</a></b>
                                                    <span class="mt-2 font_14 family_1 d-block">It is a long established fact that a reader</span>
                                                </span>
                                            </li>
                                        @endif
                                    </ul>
                                </div>
                            </div>
                        </div>
                      
                        <!-- 4 -->
                        <div class="row-cols-1 row-cols-md-1 row mt-4">
                            @if ($fourth_two->isNotEmpty())
                                @php
                                    $val = $fourth_two[8] ?? array();
                                    $image = isset($val->newsImage[0]->file_name) ? asset('storage/news/'.$val->newsImage[0]->file_name ) : asset('assets/ui/image/31.jpg');

                                    $description = $val->newsData['description'];
                                    // Split by closing paragraph tag
                                    $paragraphs = preg_split('/(<\/p>)/i', $description, -1, PREG_SPLIT_DELIM_CAPTURE);
                                @endphp
                                <div class="col">
                                    <div class="news_1_left2_inner position-relative">
                                        <div class="news_1_left2_inner1">
                                            <a href="{{ route('news', $val->id) }}"><img src="{{ $image }}" class="img-fluid" alt="abc" style="width:100%;"></a>
                                        </div>
                                        <div class="news_1_left2_inner2 position-absolute bottom-0 px-4 bg_back w-100 p-3">
                                            <ul class="mb-0">
                                                <li class="d-flex">
                                                    <span class="flex-column">
                                                        <b class="d-block fs-5  mt-2 mb-2">
                                                            <a class="text-white" href="{{ route('news', $val->id) }}">{{ isset($val->title) ? substr($val->title, 0, 450) : '' }}</a>
                                                        </b>
                                                        <div class="text-light  mt-3">
                                                            <a href="{{ route('news', $val->id) }}">{!! ($paragraphs[0]) ?? '' !!}</a>
                                                        </div>
                                                        <span class="text-light font_11 fw-bold  text-uppercase">
                                                        <i class="bi bi-calendar me-1 col_orange"></i> {{date('d M Y', strtotime($val->news_date))}}
                                                        <i class="bi bi-heart me-1 col_orange ms-2"></i> 12
                                                        </span>
                                                    </span>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>

                        <!-- 5 -->
                        <div class="news_pg1_left2 row mt-4 row-cols-1 row-cols-sm-2 row-cols-md-2">
                            
                            @if ($fifth_four->isNotEmpty())
                                @foreach ($fifth_four as $ke => $val)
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
                                <div class="col mb-4">
                                    <div class="news_pg1_left2_left border_light">
                                        <a href="news_detail.html"><img src="{{ asset('assets/ui/image/31.jpg') }}" class="img-fluid" alt="abc"></a>
                                        <ul class="mb-0 p-3">
                                            <li class="d-flex">
                                                <span class="flex-column">
                                                    <span class="d-inline-block  font_13 p-1 px-3 bg-warning text-white">Politics</span>
                                                    <b class="d-block  mt-3 mb-2"><a href="news_detail.html">Suscipit class corporis   rem quos 
                                    voluptatibus habitant Fames</a></b>
                                                </span>
                                            </li>
                                                <li class="justify-content-between d-flex border-top mt-2 pt-2"> 
                                                <span class="font_12"><img src="{{ asset('assets/ui/image/33.jpg') }}" class="me-2 rounded-circle" alt="abc"> Lorem Porta - <span class="text-muted">Aug 13, 2016</span></span>
                                                <span class="d-flex font_13 mt-1">
                                                <a class="me-3" href="news_detail.html"><i class="bi bi-heart"></i></a>
                                                <a href="news_detail.html"><i class="bi bi-share"></i></a>
                                                </span>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            @endif
                            
                        </div>
                    </div>
                </div>
                
                <!-- ================= -->
                <div class="col-md-4">
                    <div class="news_pg1_right">

                        <!-- ================ AD-SECTION-3 / 1 ================ -->
                        @if(isset($section3Ads[0]))
                            @php
                                $adValue = $section3Ads[0];
                            @endphp
                            <div class="news_pg1_right1 bg_light py-4 px-3 mb-4" style="position: relative;">
                                @if ($adValue->title)
                                    <b class="d-inline-block p-1 px-3 text-uppercase  text-white bg_orange">
                                        <a href="{{ $adValue->ad_link ?? 'title or name' }}" target="_blank" class="text-light">
                                            {{ $adValue->title ?? 'title or name' }}
                                        </a>
                                    </b> 
                                @endif
                                
                                @if($adValue->file_type == 2)
                                    <a href="{{ $adValue->ad_link ?? 'title or name' }}" target="_blank">
                                        <video class="img-fluid img-thumbnail" autoplay muted loop playsinline style="height:200px;">
                                            <source src="{{ asset('storage/advertisement/'.( $adValue->file_name ?? '') ) }}" type="video/mp4">
                                        </video>
                                    </a>
                                @else
                                    <a href="{{ $adValue->ad_link ?? 'title or name' }}" target="_blank">
                                        <img src="{{ asset('storage/advertisement/'.$adValue->file_name ) }}" class="img-fluid img-thumbnail" alt="" style="max-height: 200px; width:auto;">
                                    </a>
                                @endif 
                            </div>
                        @endif

                        <div class="news_pg1_right1 bg_light py-4 px-3 mb-4">
                            <b class="d-inline-block p-1 px-3 text-uppercase  text-white bg_orange">Trending News</b>
                            <hr class="line mt-0 mb-4 bg_orange">
                            <ul class="mb-0 border-top pt-3">
                                @if ($sixth_four->isNotEmpty())
                                    @foreach ($sixth_four as $ke => $val)
                                        @php
                                            $image = asset('storage/news/'.$val->newsImage[0]->file_name );
                                            $description = isset($val->newsData) ? $val->newsData['description'] : '';
                                            // Split by closing paragraph tag
                                            $paragraphs = preg_split('/(<\/p>)/i', $description, -1, PREG_SPLIT_DELIM_CAPTURE);
                                        @endphp
                                        <li class="d-flex border-bottom  pb-3 mb-3">
                                            <span class="pe-3"><a href="{{ route('news', $val->id) }}"><img width="100" alt="abc" src="{{ $image }}"></a></span>
                                            <span class="flex-column lh-1">
                                                <b class="d-block font_13  mt-2 lh-base"><a href="{{ route('news', $val->id) }}">{{ isset($val->title) ? substr($val->title, 0, 450) : '' }}</a></b>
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

                        <!-- ================ AD-SECTION-3 / 2 ================ -->
                        @if(isset($section3Ads[1]))
                            @php
                                $adValue = $section3Ads[1];
                            @endphp
                            <div class="news_pg1_right1 bg_light py-4 px-3 mb-4" style="position: relative;">
                                @if ($adValue->title)
                                    <b class="d-inline-block p-1 px-3 text-uppercase  text-white bg_orange">
                                        <a href="{{ $adValue->ad_link ?? 'title or name' }}" target="_blank" class="text-light">
                                            {{ $adValue->title ?? 'title or name' }}
                                        </a>
                                    </b> 
                                @endif
                                
                                @if($adValue->file_type == 2)
                                    <a href="{{ $adValue->ad_link ?? 'title or name' }}" target="_blank">
                                        <video class="img-fluid img-thumbnail" autoplay muted loop playsinline style="height:200px;">
                                            <source src="{{ asset('storage/advertisement/'.( $adValue->file_name ?? '') ) }}" type="video/mp4">
                                        </video>
                                    </a>
                                @else
                                    <a href="{{ $adValue->ad_link ?? 'title or name' }}" target="_blank">
                                        <img src="{{ asset('storage/advertisement/'.$adValue->file_name ) }}" class="img-fluid img-thumbnail" alt="" style="max-height: 200px; width:auto;">
                                    </a>
                                @endif 
                            </div>
                        @endif
                    
                        <div class="news_pg1_right1 bg_light py-4 px-3 mt-4">
                            <b class="d-inline-block p-1 px-3 text-uppercase  text-white bg_orange">Our Newsletter</b>
                            <hr class="line mt-0 mb-4 bg_orange">
                            <b class="px-3 text-uppercase font_12 border-top pt-3 d-block">Subscribe Now!</b>
                            <p class="px-3 mt-2 mb-3">Aliqm Lorem Ante, Dapibus In, Viverra Feugiat Phasellus.</p>
                            <div class="input-group px-3">
                                <input type="text" class="form-control font_12" placeholder="Your Email address...">
                                <span class="input-group-btn">
                                    <button class="btn btn-primary bg_orange border-0 rounded-0 p-3 px-4 font_11" type="button">
                                        SEND </button>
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