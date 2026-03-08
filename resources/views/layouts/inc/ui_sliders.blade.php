<!-- ========= -->
 @php
    $groupedBySection = $banarNews->groupBy('banar');
    $largBanar = $groupedBySection->get(1);
    $smallBanar = $groupedBySection->get(2);
@endphp
    <!-- dd($groupedBySection); -->
<div class="col-md-8">
    <div class="center_home2_left">
        <div id="carouselExampleCaptions1" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-indicators">
                <button type="button" data-bs-target="#carouselExampleCaptions1" data-bs-slide-to="0" class="active" aria-label="Slide 1" aria-current="true"></button>
                <button type="button" data-bs-target="#carouselExampleCaptions1" data-bs-slide-to="1" aria-label="Slide 2" class=""></button>
            </div>

            <div class="carousel-inner">
                
                @if($topNews)
                    @php
                        $large_banar = $largBanar->take(3);
                    @endphp
                    @foreach ($large_banar as $ke => $val)
                        <div class="carousel-item {{ $ke == 0 ? 'active' : '' }}">
                            <div class="news_1_left2_inner position-relative">
                                <div class="news_1_left2_inner1" style="height:395px; overflow: hidden;">
                                    <a href="{{ route('news', $val->id) }}">
                                        <img src="{{asset('storage/news/'.$val->newsImage[0]->file_name )}}" class="img-fluid" alt="abc" style="width:100%;">
                                    </a>
                                </div>
                                <div class="news_1_left2_inner2 position-absolute bottom-0 px-4 bg_back w-100 p-3">
                                    <ul class="mb-0">
                                        <li class="d-flex">
                                            <span class="flex-column">
                                                <b class="d-inline-block bg_orange text-white p-1 px-3 font_11 text-uppercase rounded-1">{{ $val->category >0 ? newsCategory($val->category) : '' }}</b>
                                                <b class="d-block fs-5  mt-2 mb-2">
                                                    <a class="text-white" href="{{ route('news', $val->id) }}">{{ $val->title ?? 'title here' }}
                                                        <span class="col_orange">rem quos voluptatibus</span> habitant Fames
                                                    </a>
                                                </b>
                                                <span class="text-light font_11 fw-bold  text-uppercase">
                                                    <i class="bi bi-calendar me-1 col_orange"></i> Aug 13, 2016
                                                    <i class="bi bi-heart me-1 col_orange ms-2"></i> 22
                                                </span>
                                            </span>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>                        
                    @endforeach
                @else
                    <div class="carousel-item active">
                        <div class="news_1_left2_inner position-relative">
                            <div class="news_1_left2_inner1">
                                <a href="#"><img src="{{ asset('assets/ui/image/1.jpg') }}" class="img-fluid" alt="abc"></a>
                            </div>
                            <div class="news_1_left2_inner2 position-absolute bottom-0 px-4 bg_back w-100 p-3">
                                <ul class="mb-0">
                                    <li class="d-flex">
                                        <span class="flex-column">
                                            <b class="d-inline-block bg_orange text-white p-1 px-3 font_11 text-uppercase rounded-1">Trending</b>
                                            <b class="d-block fs-5  mt-2 mb-2"><a class="text-white" href="#">Suscipit class corporis  <span class="col_orange">rem quos 
                                            voluptatibus</span> habitant Fames</a></b>
                                            <span class="text-light font_11 fw-bold  text-uppercase">
                                                <i class="bi bi-calendar me-1 col_orange"></i> Aug 13, 2016
                                                <i class="bi bi-heart me-1 col_orange ms-2"></i> 22
                                            </span>
                                        </span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                @endif

            </div>
        </div>
    </div>
</div>

<!-- ========= -->
<div class="col-md-4">
    <div class="center_home2_right">
        <div class="center_home2_right1">
            <ul class="mb-0 d-flex justify-content-between social_brands_big flex-wrap">
                <li class="me-2">
                    <a class="bg_orange d-inline-block text-white text-center" href="#"><i class="bi bi-facebook"></i></a>
                    <span class="d-block font_12 mt-3 text-center">
                        <span>53553</span><br>
                        <b>Likes</b>
                    </span>
                </li>
                <li class="me-2">
                    <a class="bg-warning d-inline-block text-white text-center" href="#"><i class="bi bi-rss"></i></a>
                    <span class="d-block font_12 mt-3 text-center">
                        <span>Subscribe</span><br>
                        <b>Rss Feeds</b>
                    </span>
                </li>
                <li class="me-2">
                    <a class="bg-info d-inline-block text-white text-center" href="#"><i class="bi bi-twitter"></i></a>
                    <span class="d-block font_12 mt-3 text-center">
                        <span>54</span><br>
                        <b>Followers</b>
                    </span>
                </li>
                <li>
                    <a class="bg-danger d-inline-block text-white text-center" href="#"><i class="bi bi-youtube"></i></a>
                    <span class="d-block font_12 mt-3 text-center">
                        <span>194</span><br>
                        <b>Subscribers</b>
                    </span>
                </li>
            </ul>
        </div>
        <div class="center_home2_right2 mt-4">
            <div id="carouselExampleCaptions2" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-indicators">
                    <button type="button" data-bs-target="#carouselExampleCaptions2" data-bs-slide-to="0" class="active" aria-label="Slide 1" aria-current="true"></button>
                    <button type="button" data-bs-target="#carouselExampleCaptions2" data-bs-slide-to="1" aria-label="Slide 2" class=""></button>
                </div>
                <div class="carousel-inner">
                    
                    @if($smallBanar)
                        @php
                            $small_banar = $smallBanar->take(3);
                        @endphp 
                        @foreach ($small_banar as $ke => $val)
                            <div class="carousel-item {{$ke==0?'active':''}}">
                                <div class="news_1_left2_inner position-relative">
                                    <div class="news_1_left2_inner1" style="height:243px; overflow:hidden;">
                                        <a href="{{ route('news', $val->id) }}">
                                            <img src="{{asset('storage/news/'.$val->newsImage[0]->file_name )}}" class="img-fluid" alt="abc" style="height:100%; width:100%; object-fit:cover;">
                                        </a>
                                    </div>
                                    <div class="news_1_left2_inner2 position-absolute bottom-0 px-4 bg_back w-100 p-3">
                                        <ul class="mb-0">
                                            <li class="d-flex">
                                                <span class="flex-column">
                                                    <b class="d-inline-block bg_orange text-white p-1 px-3 font_11 text-uppercase rounded-1">
                                                        {{ $val->category >0 ? newsCategory($val->category) : $val->category }}
                                                    </b>
                                                    <b class="d-block fs-6  mt-2 mb-2">
                                                        <a class="text-white" href="{{ route('news', $val->id) }}">{{ substr($val->title, 0, 140) }}</a>
                                                    </b>
                                                    <span class="text-light font_11 fw-bold  text-uppercase">
                                                        <i class="bi bi-calendar me-1 col_orange"></i> {{date('d M Y', strtotime($val->news_date))}}
                                                        <i class="bi bi-heart me-1 col_orange ms-2"></i> 24
                                                    </span>
                                                </span>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="carousel-item">
                            <div class="news_1_left2_inner position-relative">
                                <div class="news_1_left2_inner1">
                                    <a href="#"><img src="{{ asset('assets/ui/image/4.jpg') }}" class="img-fluid" alt="abc"></a>
                                </div>
                                <div class="news_1_left2_inner2 position-absolute bottom-0 px-4 bg_back w-100 p-3">
                                    <ul class="mb-0">
                                        <li class="d-flex">
                                            <span class="flex-column">
                                                <b class="d-inline-block bg_orange text-white p-1 px-3 font_11 text-uppercase rounded-1">Travel</b>
                                                <b class="d-block fs-6  mt-2 mb-2"><a class="text-white" href="#">vivamus minim nemo  <span class="col_orange">rem quos 
                                                voluptatibus</span>  gravida lobortis</a></b>
                                                <span class="text-light font_11 fw-bold  text-uppercase">
                                                    <i class="bi bi-calendar me-1 col_orange"></i> Aug 23, 2016
                                                    <i class="bi bi-heart me-1 col_orange ms-2"></i> 29
                                                </span>
                                            </span>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    @endif

                </div>  
            </div>
        </div>
    </div>
</div>