
    <!-- TOP NEWS second 5 -->
    <div class="news_1_left1">
        <b class="d-inline-block p-1 px-3 text-uppercase font_14 text-white bg_orange mb-4">শীর্ষ খবর</b>
        @if ($top_second_5)
			@foreach ($top_second_5 as $ke => $val)
                <div class="news_1_left1_inner row mx-0 mb-2">
                    <div class="col-md-4 col-sm-4 ps-0">
                        <div class="trend_2_in position-relative">
                            <div class="trend_2_in1" style="height:170px;">
                                <a href="{{ route('news', $val->id) }}">
                                    <img src="{{asset('storage/news/'.$val->newsImage[0]->file_name )}}" class="img-fluid" alt="abc" style="min-height:100px; object-fit: cover;">
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-8 col-sm-8 ps-0">
                        <div class="news_1_left1_inner_right">
                            <b class="d-block  mb-1 font_12" style="height: 70px;">
                                <a href="{{ route('news', $val->id) }}">{{ substr($val->title, 0, 255) }}</a>
                            </b>
                            <span class="text-muted font_10 text-uppercase">
                                <i class="bi bi-calendar me-1 col_orange"></i> {{date('d M Y', strtotime($val->news_date))}}
								<i class="bi bi-eye me-1 col_orange ms-2"></i> {{ isset($val->view_count) ? $val->view_count : 0 }}
                            </span>
                        </div>	
                    </div>
                </div>
            @endforeach
        @else
            <div class="news_1_left1_inner row border-top mt-3 pt-3 mx-0">
                <div class="col-md-4  col-sm-4  ps-0">
                    <div class="trend_2_in position-relative">
                        <div class="trend_2_in1">
                            <a href="#"><img src="{{ asset('assets/ui/image/6.jpg') }}" class="img-fluid" alt="abc"></a>
                        </div>
                        <div class="trend_2_in2 position-absolute top-0 p-1">
                            <b class="d-inline-block bg-warning text-white p-1 px-2 font_9 text-uppercase rounded-1">Sport</b>
                        </div>
                    </div>
                </div>
                <div class="col-md-8  col-sm-8 ps-0">
                    <div class="news_1_left1_inner_right">
                        <b class="d-block  mb-1 font_14"><a href="#">Vebsidoe  felis and sed vehicula tortor malesuada</a></b>
                        <span class="text-muted font_10 fw-bold  text-uppercase">
                            <i class="bi bi-calendar me-1 col_orange"></i> Aug 17, 2016
                            <i class="bi bi-heart me-1 col_orange ms-2"></i> 18
                        </span>
                    </div>
                </div>
            </div>
        @endif
    </div>
    <!-- TOP NEWS END -->

    <!-- POPULAR NEWS -->
    <div class="news_1_left2 mt-5">
        <b class="d-inline-block p-1 px-3 text-uppercase font_14 text-white bg_orange mb-4">Popular News</b>
        <div class="news_1_left2_inner">
            <a href="#"><img src="{{ asset('assets/ui/image/4.jpg') }}" class="img-fluid" alt="abc"></a>
            <span class="text-muted font_11 fw-bold d-block mt-3  text-uppercase">
                <i class="bi bi-calendar me-1 col_orange"></i> Aug 19, 2016
                <i class="bi bi-heart me-1 col_orange ms-2"></i> 36
            </span>
            <b class="d-block  mt-2"><a href="#">Suspendisse  non porta lectus tortor et elit.</a></b>
            <p class="mb-0 mt-2">It is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout.</p>
            <ul class="mb-0 mt-4">
                <li class="d-flex border-bottom  pb-3 mb-3">
                    <span><a href="news_detail.html"><img width="100" alt="abc" src="image/9.jpg"></a></span>
                    <span class="flex-column ms-3">
                        <b class="d-block font_14"><a href="#">Augue torel tempo libero</a></b>
                        <span class="mt-2 font_14 family_1 d-block">It is a long established fact that a reader</span>
                    </span>
                </li>
                <li class="d-flex border-bottom  pb-3 mb-3">
                    <span><a href="news_detail.html"><img width="100" alt="abc" src="image/10.jpg"></a></span>
                    <span class="flex-column ms-3">
                        <b class="d-block font_14"><a href="#">Porta lectus tortor et elit.</a></b>
                        <span class="mt-2 font_14 family_1 d-block">Readable content of a page when looking at its layout</span>
                    </span>
                </li>
                <li class="d-flex border-bottom  pb-3 mb-3">
                    <span><a href="news_detail.html"><img width="100" alt="abc" src="image/11.jpg"></a></span>
                    <span class="flex-column ms-3">
                        <b class="d-block font_14"><a href="#">Vebsidoe felis and sed</a></b>
                        <span class="mt-2 font_14 family_1 d-block">It is a long established fact that a reader</span>
                    </span>
                </li>
                <li class="d-flex">
                    <span><a href="news_detail.html"><img width="100" alt="abc" src="image/12.jpg"></a></span>
                    <span class="flex-column ms-3">
                        <b class="d-block font_14"><a href="#">Mauris volutpat enim quis</a></b>
                        <span class="mt-2 font_14 family_1 d-block">Readable content of a page when looking at its layout</span>
                    </span>
                </li>
            </ul>
        </div>
    </div>
    <!-- POPULAR NEWS END -->

    <!-- News Gallery  -->
    <div class="news_1_left3 mt-5 carousel_p">
        <b class="d-inline-block p-1 px-3 text-uppercase font_14 text-white bg_orange mb-4"> News Gallery</b>
        <div id="carouselExampleCaptions4" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-indicators">
                <button type="button" data-bs-target="#carouselExampleCaptions4" data-bs-slide-to="0" class="active" aria-label="Slide 1" aria-current="true"></button>
                <button type="button" data-bs-target="#carouselExampleCaptions4" data-bs-slide-to="1" aria-label="Slide 2" class=""></button>
            </div>
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <div class="row row-cols-1 row-cols-md-1">
                        <div class="col">
                            <div class="center_home1_left position-relative">
                                <div class="center_home1_left1">
                                    <a href="#"><img src="{{ asset('assets/ui/image/1.jpg') }}" class="img-fluid" alt="abc"></a>
                                </div>
                                <div class="center_home1_left2 position-absolute top-0 p-3">
                                    <ul class="mb-0 d-flex font_12 text-uppercase">
                                        <li><a class="d-inline-block bg-warning text-white p-1 px-3 rounded-1" href="#">Popular</a></li>
                                        <li class="ms-2"><a class="d-inline-block bg-info text-white p-1 px-3 rounded-1" href="#">World</a></li>
                                    </ul>
                                </div>
                                <div class="center_home1_left3 position-absolute bottom-0 p-3 bg_back">
                                    <b class="d-block"><a class="text-white" href="#">Augue torel tempo  Ipsum non porta quis  lectus </a></b>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="carousel-item">
                    <div class="row row-cols-1 row-cols-md-1">
                        <div class="col">
                            <div class="center_home1_left position-relative">
                                <div class="center_home1_left1">
                                    <a href="#"><img src="{{ asset('assets/ui/image/2.jpg') }}" class="img-fluid" alt="abc"></a>
                                </div>
                                <div class="center_home1_left2 position-absolute top-0 p-3">
                                    <ul class="mb-0 d-flex font_12 text-uppercase">
                                        <li><a class="d-inline-block bg-warning text-white p-1 px-3 rounded-1" href="#">New</a></li>
                                        <li class="ms-2"><a class="d-inline-block bg-info text-white p-1 px-3 rounded-1" href="#">Politics</a></li>
                                    </ul>
                                </div>
                                <div class="center_home1_left3 position-absolute bottom-0 p-3 bg_back">
                                    <b class="d-block"><a class="text-white" href="#">Mauris volutpat enim quis pulv gont porta congue.</a></b>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- News Gallery END  -->
     
    