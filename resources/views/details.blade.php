@extends('layouts.app')

@section('meta_title', $data->meta_title)
@section('meta_description', $data->meta_description)
@section('meta_keywords', $data->meta_keywords)

@section('content')
    @php
        $news_images = $data->newsImage;
    
        $description = $data->newsData['description'];

        // Split by closing paragraph tag
        $paragraphs = preg_split('/(<\/p>)/i', $description, -1, PREG_SPLIT_DELIM_CAPTURE);

        // Example: Images coming from DB
        $images = $data->newsImage ?? [];

        // First 2
        $firstFour = $relatedNews->take(4);
        $secondFour = $relatedNews->slice(4);
    @endphp
    
    <section id="center" class="news_pg pt-5 pb-5">
        <div class="container-xl">
            <div class="row news_pg1">

                <!-- LEFT COLUMN -->
                <div class="col-md-8">
                    <div class="news_dt">

                        <div class="news_dt1">
                            <a href="#">
                                <img src="{{asset('storage/news/'.$news_images[0]->file_name)}}" class="img-fluid" alt="abc" style="width:100%;">
                            </a>
                            <ul class="mb-0 mt-3">
                                <li class="d-flex">
                                    <span class="flex-column">
                                    <span class="d-inline-block text-white font_13 p-1 px-3 bg_orange">
                                        {{ $data->category >0 ? newsCategory($data->category) : $data->category }}
                                    </span>
                                        <b class="d-block fs-2 mt-3 mb-2">
                                            <a href="#">{{ $data->title }}</a></b>
                                    </span>
                                </li>
                                <li class="justify-content-between d-flex border-top mt-2 pt-2"> 
                                    <span class="text-muted font_11 mt-3 mb-3">
                                        <i class="bi bi-calendar col_orange me-1"></i> {{date('d M Y', strtotime($data->news_date))}}
                                        <i class="bi bi-eye col_orange ms-2 me-1"></i> {{ isset($data->view_count) ? $data->view_count : 0 }}
                                        <i class="bi bi-clock col_orange ms-2"></i> {{ isset($data->created_at) ? $data->created_at->diffForHumans() : '' }}
                                    </span>
                                </li>
                            </ul>
                            <div>
                                @php 
                                    $imgIndex = 0; 
                                @endphp

                                @for($i = 0; $i < count($paragraphs); $i += 2)

                                    {{-- Print paragraph with its closing </p> --}}
                                    {!! $paragraphs[$i] !!}
                                    {!! $paragraphs[$i+1] ?? '' !!}

                                    {{-- Insert image after every 2 paragraphs --}}

                                    @if($imgIndex < count($images) && ($i/2 + 1) % 2 == 0)
                                        @if($imgIndex>0)
                                        <div class="my-4 text-center">
                                            <img src="{{asset('storage/news/'.$images[$imgIndex]['file_name'])}}" class="img-fluid" alt="">
                                        </div>
                                        @endif

                                        @php $imgIndex++; @endphp
                                    @endif

                                @endfor
                            </div>

                            <b class="d-block mt-4 fs-4">Like This Post?</b>
                            <ul class="mb-0 mt-3">
                                <li class="d-inline-block"><a href="news_detail.html">Share On:</a></li>
                                <li class="d-inline-block ms-3"><a href="news_detail.html"><i class="bi bi-facebook"></i></a></li>
                                <li class="d-inline-block ms-3"><a href="news_detail.html"><i class="bi bi-instagram"></i></a></li>
                                <li class="d-inline-block ms-3"><a href="news_detail.html"><i class="bi bi-vimeo"></i></a></li>
                                <li class="d-inline-block ms-3"><a href="news_detail.html"><i class="bi bi-youtube"></i></a></li>
                            </ul>

                            <b class="d-inline-block p-1 px-3 text-uppercase  text-white bg_orange mt-4">Related Posts</b>
                            <hr class="line mt-0 mb-4 bg_orange">
                            <div class="news_pg1_left2 row mt-4 row-cols-1 row-cols-sm-2 row-cols-md-2">
                                
                                @if ($firstFour->isNotEmpty())
                                    @foreach ($firstFour as $ke => $val)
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
                                @endif

                            </div>
                        </div>
            
                        <div class="news_dt2 mt-4">
                            <b class="d-inline-block p-1 px-3 text-uppercase  text-white bg_orange mt-4">Recent Comments</b>
                            <hr class="line mt-0 mb-4 bg_orange">
                            <ul class="justify-content-between fs-6 mt-4 mb-0">
                                <li class="d-flex">
                                    <img src="{{ asset('assets/ui/image/35.jpg') }}" width="100" height="100" alt="abc">
                                    <span class="ms-4">
                                        <b class="d-block"><a href="#"><i class="bi bi-person col_orange me-1 fs-5 align-middle"></i> Mr Quis Sem</a> <span class="text-muted font_12 fw-normal">/ 13 July 2017</span></b>
                                        <span class="text-muted family_1 d-block font_14 mt-3">Hi, this is a comment. To delete a comment, just log in and view the post's comments. There you will have the option to edit or delete them.</span>
                                        <span class="d-inline-block mt-3"><a class="button p-2 px-4" href="#">Reply</a></span>
                                    </span>
                                </li>
                                <li class="d-flex border-top mt-3 pt-3">
                                    <img src="{{ asset('assets/ui/image/36.jpg') }}" width="100" height="100" alt="abc">
                                    <span class="ms-4">
                                        <b class="d-block"><a href="#"><i class="bi bi-person col_orange me-1 fs-5 align-middle"></i> Mr Lorem porta</a> <span class="text-muted font_12 fw-normal">/ 16 July 2017</span></b>
                                        <span class="text-muted family_1 d-block font_14 mt-3">Hi, this is a comment. To delete a comment, just log in and view the post's comments. There you will have the option to edit or delete them.</span>
                                        <span class="d-inline-block mt-3"><a class="button p-2 px-4" href="#">Reply</a></span>
                                    </span>
                                </li>
                            </ul>
                        </div>

                    </div>
                </div>

                <!-- ROGHT COLUMN START -->
                <div class="col-md-4">
                    <div class="news_pg1_right">

                        <!-- TRAND NEWS -->
                        <div class="news_pg1_right1 bg_light py-4 px-3">
                            <b class="d-inline-block p-1 px-3 text-uppercase  text-white bg_orange">Trending News</b>
                            <hr class="line mt-0 mb-4 bg_orange">
                            <ul class="mb-0 border-top pt-3">
                                @if ($secondFour)
                                    @foreach ($secondFour as $val)
                                        <li class="d-flex border-bottom  pb-3 mb-3">
                                            <span class="pe-3"><a href="{{ route('news', $val->id) }}"><img width="100" alt="abc" src="{{asset('storage/news/'.$val->newsImage[0]->file_name )}}"></a></span>
                                            <span class="flex-column lh-1">
                                                <b class="d-block font_13  mt-2 lh-base"><a href="{{ route('news', $val->id) }}">{{ substr($val->title, 0, 255) }}</a></b>
                                            </span>
                                        </li>
                                    @endforeach
                                @else
                                    <li class="d-flex border-bottom  pb-3 mb-3">
                                        <span class="pe-3"><a href="news_detail.html"><img width="100" alt="abc" src="image/25.jpg"></a></span>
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
                                    <span class="me-3"><a class="text-info" href="#"><i class="bi bi-twitter"></i></a></span>
                                    <span>
                                    <span class="d-block col_orange mb-1">About 2 days ago</span>
                                    Nuncekon dolor mi, accumsan quis ante id, eleifend suscipit  augue eros, consectetur eu eleifend inno, eget condimentum auctor</span>
                                </li>
                                <li class="d-flex mt-3">
                                    <span class="me-3"><a class="text-info" href="#"><i class="bi bi-twitter"></i></a></span>
                                    <span>
                                    <span class="d-block col_orange mb-1">About 4 days ago</span>
                                    Aliquam erat volutpat. Proin rhoncus est ac ipsum varius fermentum. Integer a odio ornare mauris pharetra suscipitot. Integer vulputate elit erat.</span>
                                </li>
                                <li class="d-flex mt-3">
                                    <span class="me-3"><a class="text-info" href="#"><i class="bi bi-twitter"></i></a></span>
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