@extends('layouts.app')
@section('content') 
    @php
        $top_first_8 = $topNews->take(8);
        $top_second_5 = $topNews->slice(8,5);


        //ADVERTISEMENT
        $groupedBySection = $adRecord->groupBy('ad_section');

        $section1Ads = $groupedBySection->get(1); // ad_section = 1 এর জন্য
        $section2Ads = $groupedBySection->get(2); // ad_section = 2 এর জন্য
        $section3Ads = $groupedBySection->get(3); // ad_section = 3 এর জন্য
        $section4Ads = $groupedBySection->get(4); // ad_section = 4 এর জন্য
    @endphp

    <section id="center" class="center_home pb-5 carousel_p">
        <div class="container-xl">
            <!-- AD-01 -->
            @if(isset($section1Ads[0]))
                <div class="row mt-4" align="center">
                    @php
                        $adValue = $section1Ads[0];
                    @endphp
                    @if($adValue->file_type == 2)
                        <a href="{{ $adValue->ad_link ?? 'title or name' }}" target="_blank">
                            <video class="img-fluid img-thumbnail" controls muted  style="max-height: 100px;">
                                <source src="{{ asset('storage/advertisement/'.$adValue->file_name ) }}" type="video/mp4">
                            </video>
                        </a>
                    @else
                        <a href="{{ $adValue->ad_link ?? 'title or name' }}" target="_blank">
                            <img src="{{ asset('storage/advertisement/'.$adValue->file_name ) }}" class="img-fluid img-thumbnail" alt="" style="max-height: 80px; width:auto;">
                        </a>
                    @endif 
                </div>
            @endif

            <!-- REAKING NEWS -->
            @include('layouts.inc.ui_breaking_news')

            
            <div class="row center_home2 mt-4">
                @include('layouts.inc.ui_sliders')
            </div>

        </div>
    </section>
    
    <!--   -->
    @include('index_treding_module')

    <!-- ===================== NEWS SECTION START ===================== -->
    <section id="news" class="pt-5 pb-5">
        <div class="container-xl">
            <div class="row news_1">
            
                <!-- ================= LEFT SIDEBAR (4 COL) ================== -->
                <div class="col-md-4">
                    <div class="news_1_left">
                        <!-- ================ AD-SECTION-03 ================ -->
                        @if(isset($section3Ads[0]))
                            <div class="row mt-4" align="center">
                                @php
                                    $adValue = $section3Ads[0];
                                @endphp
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


                        @include('index_news_left_column')
                    </div>
                </div>
                <!-- ================= END LEFT SIDEBAR ================= -->

                <!-- ================= RIGHT CONTENT (8 COL) ================= -->
                <div class="col-md-8">
                    <div class="news_1_right">
                        @include('index_news_right_column')
                    </div>
                </div>
                <!-- ================= END RIGHT CONTENT ================= -->

            </div>
        </div>
    </section>
    <!-- ===================== NEWS SECTION END ===================== -->

    <!-- ================ AD-SECTION-04 ================ -->
    @if(isset($section4Ads[0]))
        <div class="row mt-4" align="center">
            @php
                $adValue = $section3Ads[0];
            @endphp
            @if($adValue->file_type == 2)
                <a href="{{ $adValue->ad_link ?? 'title or name' }}" target="_blank" class="text-light">
                    <video class="img-fluid img-thumbnail" autoplay muted loop playsinline style="height:90px;">
                        <source src="{{ asset('storage/advertisement/'.( $adValue->file_name ?? '') ) }}" type="video/mp4">
                    </video>
                </a>
            @else
                <a href="{{ $adValue->ad_link ?? 'title or name' }}" target="_blank" class="text-light">
                    <img src="{{ asset('storage/advertisement/'.$adValue->file_name ) }}" class="img-fluid img-thumbnail" alt="" style="max-height: 90px; width:auto;">
                </a>
            @endif 
        </div>
    @endif
    
    <!-- MORE NEWS -->
    <section id="more" class="pt-5 pb-5 bg_light">
        <div class="container-xl">
            <b class="d-inline-block p-1 px-3 text-uppercase font_14 text-white bg_orange mb-4"> More News</b>
            <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 row-cols-md-2">
                <div class="col">
                <div class="news_1_left2_inner position-relative">
                    <div class="news_1_left2_inner1">
                    <a href="#"><img src="{{ asset('assets/ui/image/5.jpg') }}" class="img-fluid" alt="abc"></a>
                    </div>
                    <div class="news_1_left2_inner2 position-absolute bottom-0 px-4 bg_back w-100 p-3">
                    <ul class="mb-0">
                    <li class="d-flex">
                    <span class="flex-column">
                        <b class="d-inline-block bg_orange text-white p-1 px-3 font_11 text-uppercase rounded-1">Comp</b>
                        <b class="d-block font_14  mt-2 mb-2"><a class="text-white" href="#">Suscipit class corporis amet</a></b>
                        <span class="text-light font_10   text-uppercase">
                        <i class="bi bi-calendar me-1 col_orange"></i> Aug 17, 2016
                        <i class="bi bi-heart me-1 col_orange ms-2"></i> 24
                        </span>
                    </span>
                    </li>
                </ul>
                    </div>
                </div>
                </div>
                <div class="col">
                <div class="news_1_left2_inner position-relative">
                    <div class="news_1_left2_inner1">
                    <a href="#"><img src="{{ asset('assets/ui/image/6.jpg') }}" class="img-fluid" alt="abc"></a>
                    </div>
                    <div class="news_1_left2_inner2 position-absolute bottom-0 px-4 bg_back w-100 p-3">
                    <ul class="mb-0">
                    <li class="d-flex">
                    <span class="flex-column">
                        <b class="d-inline-block bg_orange text-white p-1 px-3 font_11 text-uppercase rounded-1">Sports</b>
                        <b class="d-block font_14  mt-2 mb-2"><a class="text-white" href="#">Vivamus minim nemo  porta</a></b>
                        <span class="text-light font_10  text-uppercase">
                        <i class="bi bi-calendar me-1 col_orange"></i> Aug 25, 2016
                        <i class="bi bi-heart me-1 col_orange ms-2"></i> 39
                        </span>
                    </span>
                    </li>
                </ul>
                    </div>
                </div>
                </div>
                <div class="col">
                <div class="news_1_left2_inner position-relative">
                    <div class="news_1_left2_inner1">
                    <a href="#"><img src="{{ asset('assets/ui/image/7.jpg') }}" class="img-fluid" alt="abc"></a>
                    </div>
                    <div class="news_1_left2_inner2 position-absolute bottom-0 px-4 bg_back w-100 p-3">
                    <ul class="mb-0">
                    <li class="d-flex">
                    <span class="flex-column">
                        <b class="d-inline-block bg_orange text-white p-1 px-3 font_11 text-uppercase rounded-1">Tech</b>
                        <b class="d-block font_14  mt-2 mb-2"><a class="text-white" href="#">Incididunt ut labore et</a></b>
                        <span class="text-light font_10  text-uppercase">
                        <i class="bi bi-calendar me-1 col_orange"></i> Aug 21, 2016
                        <i class="bi bi-heart me-1 col_orange ms-2"></i> 19
                        </span>
                    </span>
                    </li>
                </ul>
                    </div>
                </div>
                </div>
                <div class="col">
                <div class="news_1_left2_inner position-relative">
                    <div class="news_1_left2_inner1">
                    <a href="#"><img src="{{ asset('assets/ui/image/8.jpg') }}" class="img-fluid" alt="abc"></a>
                    </div>
                    <div class="news_1_left2_inner2 position-absolute bottom-0 px-4 bg_back w-100 p-3">
                    <ul class="mb-0">
                    <li class="d-flex">
                    <span class="flex-column">
                        <b class="d-inline-block bg_orange text-white p-1 px-3 font_11 text-uppercase rounded-1">Bizz</b>
                        <b class="d-block font_14  mt-2 mb-2"><a class="text-white" href="#">Pulv gont congue.</a></b>
                        <span class="text-light font_10  text-uppercase">
                        <i class="bi bi-calendar me-1 col_orange"></i> Aug 28, 2016
                        <i class="bi bi-heart me-1 col_orange ms-2"></i> 17
                        </span>
                    </span>
                    </li>
                </ul>
                    </div>
                </div>
                </div>
            </div>
            <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 row-cols-md-2 mt-4">
                <div class="col">
                <div class="news_1_left2_inner position-relative">
                    <div class="news_1_left2_inner1">
                    <a href="#"><img src="{{ asset('assets/ui/image/9.jpg') }}" class="img-fluid" alt="abc"></a>
                    </div>
                    <div class="news_1_left2_inner2 position-absolute bottom-0 px-4 bg_back w-100 p-3">
                    <ul class="mb-0">
                    <li class="d-flex">
                    <span class="flex-column">
                        <b class="d-inline-block bg_orange text-white p-1 px-3 font_11 text-uppercase rounded-1">New</b>
                        <b class="d-block font_14  mt-2 mb-2"><a class="text-white" href="#">Suscipit class corporis amet</a></b>
                        <span class="text-light font_10   text-uppercase">
                        <i class="bi bi-calendar me-1 col_orange"></i> Aug 17, 2016
                        <i class="bi bi-heart me-1 col_orange ms-2"></i> 24
                        </span>
                    </span>
                    </li>
                </ul>
                    </div>
                </div>
                </div>
                <div class="col">
                <div class="news_1_left2_inner position-relative">
                    <div class="news_1_left2_inner1">
                    <a href="#"><img src="{{ asset('assets/ui/image/10.jpg') }}" class="img-fluid" alt="abc"></a>
                    </div>
                    <div class="news_1_left2_inner2 position-absolute bottom-0 px-4 bg_back w-100 p-3">
                    <ul class="mb-0">
                    <li class="d-flex">
                    <span class="flex-column">
                        <b class="d-inline-block bg_orange text-white p-1 px-3 font_11 text-uppercase rounded-1">Popular</b>
                        <b class="d-block font_14  mt-2 mb-2"><a class="text-white" href="#">Vivamus minim nemo  porta</a></b>
                        <span class="text-light font_10  text-uppercase">
                        <i class="bi bi-calendar me-1 col_orange"></i> Aug 25, 2016
                        <i class="bi bi-heart me-1 col_orange ms-2"></i> 39
                        </span>
                    </span>
                    </li>
                </ul>
                    </div>
                </div>
                </div>
                <div class="col">
                <div class="news_1_left2_inner position-relative">
                    <div class="news_1_left2_inner1">
                    <a href="#"><img src="{{ asset('assets/ui/image/11.jpg') }}" class="img-fluid" alt="abc"></a>
                    </div>
                    <div class="news_1_left2_inner2 position-absolute bottom-0 px-4 bg_back w-100 p-3">
                    <ul class="mb-0">
                    <li class="d-flex">
                    <span class="flex-column">
                        <b class="d-inline-block bg_orange text-white p-1 px-3 font_11 text-uppercase rounded-1">Trend</b>
                        <b class="d-block font_14  mt-2 mb-2"><a class="text-white" href="#">Incididunt ut labore et</a></b>
                        <span class="text-light font_10  text-uppercase">
                        <i class="bi bi-calendar me-1 col_orange"></i> Aug 21, 2016
                        <i class="bi bi-heart me-1 col_orange ms-2"></i> 19
                        </span>
                    </span>
                    </li>
                </ul>
                    </div>
                </div>
                </div>
                <div class="col">
                <div class="news_1_left2_inner position-relative">
                    <div class="news_1_left2_inner1">
                    <a href="#"><img src="{{ asset('assets/ui/image/12.jpg') }}" class="img-fluid" alt="abc"></a>
                    </div>
                    <div class="news_1_left2_inner2 position-absolute bottom-0 px-4 bg_back w-100 p-3">
                    <ul class="mb-0">
                    <li class="d-flex">
                    <span class="flex-column">
                        <b class="d-inline-block bg_orange text-white p-1 px-3 font_11 text-uppercase rounded-1">Health</b>
                        <b class="d-block font_14  mt-2 mb-2"><a class="text-white" href="#">Pulv gont congue.</a></b>
                        <span class="text-light font_10  text-uppercase">
                        <i class="bi bi-calendar me-1 col_orange"></i> Aug 28, 2016
                        <i class="bi bi-heart me-1 col_orange ms-2"></i> 17
                        </span>
                    </span>
                    </li>
                </ul>
                    </div>
                </div>
                </div>
            </div>
        </div>
    </section>

@endsection