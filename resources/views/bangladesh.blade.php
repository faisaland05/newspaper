@extends('layouts.app')
@section('content') 
	@php
        $first_one = $record->take(1);
        $second_three = $record->slice(1,3);
        $third_two = $record->slice(4,2);
        $fourth_four = $record->slice(6,4);

        $fifth_rour = $record->slice(10, 4);
        $sixth_one = $record->slice(14, 1);
    @endphp

	<section id="center" class="sport_pg pt-5 pb-5 bg_light">
		<div class="container-xl">
			<div class="row-cols-1 row-cols-md-2 row sport_pg1">
				
				<!-- 01 -->
				<div class="col">					
					@if ($first_one->isNotEmpty())
						@php
							$val = $first_one[0];
							$image = asset('storage/news/'.$val->newsImage[0]->file_name );

							$description = $val->newsData['description'];
							// Split by closing paragraph tag
							$paragraphs = preg_split('/(<\/p>)/i', $description, -1, PREG_SPLIT_DELIM_CAPTURE);
						@endphp
						<div class="sport_pg1_left">
							<div class="news_1_left2_inner">
								<a href="{{ route('news', $val->id) }}"><img src="{{ $image }}" class="img-fluid" alt="abc"></a>
								<span class="text-muted font_11 fw-bold d-block mt-3  text-uppercase">
									<i class="bi bi-calendar me-1 col_orange"></i> {{date('d M Y', strtotime($val->news_date))}}
									<i class="bi bi-eye me-1 col_orange ms-2"></i> {{ isset($val->view_count) ? $val->view_count : 0 }}
									<i class="bi bi-clock col_orange ms-2 me-2"></i> {{ isset($val->created_at) ? $val->created_at->diffForHumans() : '' }}
								</span>
								<b class="d-block  mt-2 fs-2"><a href="{{ route('news', $val->id) }}">{{ substr($val->title, 0, 200) }}</a></b>
								<p class="mb-0 mt-2">{!! ($paragraphs[0]) ?? '' !!}</p>
							</div>
						</div>
					@endif
				</div>

				<!-- 02 -->
				<div class="col">
					<div class="sport_pg1_right">
						<ul class="mb-0">
							@if ($second_three)
                                @foreach ($second_three as $ke => $val)
                                    @php
                                        $image = asset('storage/news/'.$val->newsImage[0]->file_name );

                                        $description = $val->newsData['description'];

                                        // Split by closing paragraph tag
                                        $paragraphs = preg_split('/(<\/p>)/i', $description, -1, PREG_SPLIT_DELIM_CAPTURE);
                                    @endphp
									<li class="d-flex border-top mt-3 pt-3">
										<div class="col-md-8">
											<b class="d-block mb-2"><a href="{{ route('news', $val->id) }}">{{ substr($val->title, 0, 140) }}</a> </b>
											<span class="family_1 font_14 d-block"> {!! substr($paragraphs[0],0,280) ?? '' !!}</span>
											<span class="text-muted font_12 mt-2 d-block  text-uppercase">
												<i class="bi bi-calendar me-1 col_orange"></i> {{date('d M Y', strtotime($val->news_date))}}
												<i class="bi bi-eye me-1 col_orange ms-2"></i> {{ isset($val->view_count) ? $val->view_count : 0 }}
												<i class="bi bi-clock col_orange ms-2 me-2"></i> {{ isset($val->created_at) ? $val->created_at->diffForHumans() : '' }}
											</span>
										</div>
										<div class="col-md-4" style="overflow: hidden;">
											<a href="{{ route('news', $val->id) }}"><img src="{{ $image }}" alt="abc" style="height: 100px;"></a>
										</div>
									</li>
                                @endforeach
                            @else
                                <li class="d-flex">
									<span class="me-3">
										<b class="d-block mb-2"><a href="news_detail.html">Vestibulum quis  Curabitur viverra at magna ac bibendum. Aliquam erat volutpat.</a> </b>
										<span class="family_1 font_14 d-block"> Proin rhoncus est ac ipsum varius fermentum. Integer </span>
										<span class="text-muted font_12 mt-2 d-block  text-uppercase">
											<i class="bi bi-calendar me-1 col_orange"></i> Aug 19, 2016
											<i class="bi bi-heart me-1 col_orange ms-2"></i> 17
										</span>
									</span>
									<a href="news_detail.html"><img src="{{ asset('assets/ui/image/6.jpg') }}" width="200" alt="abc"></a>
								</li>
                            @endif
						</ul>
					</div>
				</div>
				
			</div>
		</div>
	</section>


<!-- =========== -->


<section id="sport_page" class="pt-5 pb-5">
   	<div class="container-xl">
      	<!-- 03 -->
		<div class="row-cols-1 row-cols-sm-2 row-cols-md-2 row">

			@if ($third_two->isNotEmpty())
				@foreach ($third_two as $ke => $val)
					@php
						$image = asset('storage/news/'.$val->newsImage[0]->file_name );

						$description = $val->newsData['description'];

						// Split by closing paragraph tag
						$paragraphs = preg_split('/(<\/p>)/i', $description, -1, PREG_SPLIT_DELIM_CAPTURE);
					@endphp
					<div class="col">
						<div class="news_1_left2_inner position-relative">
							<div class="news_1_left2_inner1 bg-dark"  style="height:350px; overflow:hidden;">
								<a href="{{ route('news', $val->id) }}"><img src="{{ $image }}" class="img-fluid" alt="abc" style="width:100%;"></a>
							</div>
							<div class="news_1_left2_inner2 position-absolute bottom-0 px-4 bg_back w-100 p-3">
								<ul class="mb-0">
									<li class="d-flex">
										<span class="flex-column">
											<b class="d-block fs-5  mt-2 mb-2">
												<a class="text-white" href="{{ route('news', $val->id) }}">{{ substr($val->title, 0, 140) }} </a>
											</b>
											<div class="text-light  mt-3"> 
												<a href="{{ route('news', $val->id) }}">{!! ($paragraphs[0]) ?? '' !!}</a>
												</div>
											<span class="text-light font_11 fw-bold  text-uppercase">
												<i class="bi bi-calendar me-1 col_orange"></i> {{date('d M Y', strtotime($val->news_date))}}
												<i class="bi bi-eye me-1 col_orange ms-2"></i> {{ isset($val->view_count) ? $val->view_count : 0 }}
												<i class="bi bi-clock col_orange ms-2 me-2"></i> {{ isset($val->created_at) ? $val->created_at->diffForHumans() : '' }}
											</span>
										</span>
									</li>
								</ul>
							</div>
						</div>
					</div>
				@endforeach
			@else
				<div class="col">
					<div class="news_1_left2_inner position-relative">
						<div class="news_1_left2_inner1">
							<a href="news_detail.html"><img src="{{ asset('assets/ui/image/46.jpg') }}" class="img-fluid" alt="abc"></a>
						</div>
						<div class="news_1_left2_inner2 position-absolute bottom-0 px-4 bg_back w-100 p-3">
							<ul class="mb-0">
								<li class="d-flex">
									<span class="flex-column">
										<b class="d-inline-block bg-warning text-white p-1 px-3 font_11 text-uppercase rounded-1">Sports</b>
										<b class="d-block fs-5  mt-2 mb-2">
											<a class="text-white" href="news_detail.html">vivamus minim nemo  </a>
										</b>
										<p class="text-light  mt-3"> Aliquam erat volutpat. Proin rhoncus est ac ipsum varius fermentum. Integer a odio ornare mauris pharetra suscipitot. Integer vulputate elit erat. Vestibulum quam velit, sagittis et ipsum id.</p>
										<span class="text-light font_11 fw-bold  text-uppercase">
											<i class="bi bi-calendar me-1 col_orange"></i> Aug 19, 2016
											<i class="bi bi-heart me-1 col_orange ms-2"></i> 17
										</span>
									</span>
								</li>
							</ul>
						</div>
					</div>
				</div>
			@endif

		</div>

		<!-- 04 -->	  	
		<b class="d-inline-block p-1 px-3 text-uppercase font_14 text-white bg_orange mt-5">Latest Articles</b>
		<hr class="line mt-0 mb-4 bg_orange">
	 	<div class="row row-cols-1 row-cols-sm-2 row-cols-md-4">
		  	@if ($fourth_four->isNotEmpty())
				@foreach ($fourth_four as $ke => $val)
					@php
						$image = asset('storage/news/'.$val->newsImage[0]->file_name );

						$description = $val->newsData['description'];

						// Split by closing paragraph tag
						$paragraphs = preg_split('/(<\/p>)/i', $description, -1, PREG_SPLIT_DELIM_CAPTURE);
					@endphp
					<div class="col">
						<div class="trend_2_inner">
							<div class="trend_2_in position-relative">
								<div class="trend_2_in1 border" style="height:170px; overflow:hidden;">
									<a href="{{ route('news', $val->id) }}">
										<img src="{{ $image }}" class="img-fluid" alt="abc" style="height:100%;">
									</a>
								</div>
								<div class="trend_2_in2 position-absolute top-0 p-2">
									<b class="d-inline-block bg_orange text-white p-1 px-3 font_11 text-uppercase rounded-1">New</b>
								</div>
							</div>
							<div class="trend_2_inner_last mt-3">
								<b class="d-block  mb-1">
									<a href="{{ route('news', $val->id) }}">{{ substr($val->title, 0, 140) }}</a>
								</b>
								<span class="text-muted font_11 fw-bold  text-uppercase">
									<i class="bi bi-calendar me-1 col_orange"></i> {{date('d M Y', strtotime($val->news_date))}}
									<i class="bi bi-eye me-1 col_orange ms-2"></i> {{ isset($val->view_count) ? $val->view_count : 0 }}
								</span>
								<p class="mt-2">{!! ($paragraphs[0]) ?? '' !!}</p>
								<span class="font_13">
									<i class="bi bi-clock col_orange me-2"></i> {{ isset($val->created_at) ? $val->created_at->diffForHumans() : '' }}
								</span>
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
		
		<b class="d-inline-block p-1 px-3 text-uppercase font_14 text-white bg_orange mt-5">News & Videos</b>
		<hr class="line mt-0 mb-4 bg_orange">
	 	<div class="row row-cols-1 row-cols-md-2 video_pg">
	    	<!-- 05 -->
			<div class="col">
		  		<div class="video_pg_left">
		    		<div class="news_1_left1">

						@if ($fifth_rour)
							@foreach ($fifth_rour as $ke => $val)
								@php
									$image = asset('storage/news/'.$val->newsImage[0]->file_name );

									$description = $val->newsData['description'];

									// Split by closing paragraph tag
									$paragraphs = preg_split('/(<\/p>)/i', $description, -1, PREG_SPLIT_DELIM_CAPTURE);
								@endphp
								<div class="news_1_left1_inner row border-top mt-3 pt-3 mx-0">
									<div class="col-md-4 col-sm-4  ps-0">
										<div class="trend_2_in position-relative">
											<div class="trend_2_in1">
												<a href="{{ route('news', $val->id) }}"><img src="{{ $image }}" class="img-fluid" alt="abc"></a>
											</div>
										</div>
									</div>
									<div class="col-md-8 col-sm-8 ps-0">
										<div class="news_1_left1_inner_right">
											<b class="d-block  mb-1"><a href="{{ route('news', $val->id) }}">{{ $val->title }}</a></b>
											<p class="font_13 mb-2 mt-2">{!! ($paragraphs[0]) ?? '' !!}</p>
											<span class="text-muted font_10 fw-bold  text-uppercase">
												<i class="bi bi-calendar me-1 col_orange"></i> {{date('d M Y', strtotime($val->news_date))}}
												<i class="bi bi-eye me-1 col_orange ms-2"></i> {{ isset($val->view_count) ? $val->view_count : 0 }}
												<i class="bi bi-clock col_orange ms-2 me-2"></i> {{ isset($val->created_at) ? $val->created_at->diffForHumans() : '' }}
											</span>
										</div>
									</div>
								</div>
							@endforeach
						@else
							<div class="news_1_left1_inner row border-top mt-3 pt-3 mx-0">
								<div class="col-md-4 col-sm-4  ps-0">
									<div class="trend_2_in position-relative">
										<div class="trend_2_in1">
											<a href="news_detail.html"><img src="{{ asset('assets/ui/image/10.jpg') }}" class="img-fluid" alt="abc"></a>
										</div>
										<div class="trend_2_in2 position-absolute top-0 p-1">
											<b class="d-inline-block bg-warning text-white p-1 px-2 font_9 text-uppercase rounded-1">Sport</b>
										</div>
									</div>
								</div>
								<div class="col-md-8 col-sm-8 ps-0">
									<div class="news_1_left1_inner_right">
										<b class="d-block  mb-1"><a href="news_detail.html">Vebsidoe  felis and sed vehicula tortor malesuada</a></b>
										<p class="font_13 mb-2 mt-2">Ut enim ad minim veniam, quis nostrud exercitation  consequat.sed do eiusmod tempor incididunt ut</p>
										<span class="text-muted font_10 fw-bold  text-uppercase">
											<i class="bi bi-calendar me-1 col_orange"></i> Aug 17, 2016
											<i class="bi bi-heart me-1 col_orange ms-2"></i> 18
										</span>
									</div>
								</div>
							</div>
						@endif	
			  			

		  			</div>
		  		</div>
			</div>

			<!-- 06 -->
			<div class="col">
				@if ($video_record)
					@php
						$val = $video_record;
						$image = asset('storage/newsvideo/'.$val->file_name );
					@endphp
					<div class="video_pg_right">
						<div class="profile3_inner1">
						<div class="schedule2_left1_left position-relative watch">
								<div class="schedule2_left1_left1">
									<a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#templateVideoModal">
										<img src="{{ $image }}" alt="abc" class="img-fluid rounded_10">
									</a>
								</div>
								<div class="schedule2_left1_left2 position-absolute top-0 text-end w-100 p-2">
									<span class="d-inline-block bg-black text-white right-0 font_10 p-1 px-2 rounded-pill">6:10</span>
								</div>
								<div class="schedule2_left1_left3 position-absolute  p-2 bottom-0">
									<span>
										<a class="d-inline-block bg_orange text-white rounded-circle fs-5 video text-center" href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#templateVideoModal" data-video="{{ $val->video_link }}">
											<i class="bi bi-play"></i>
										</a>
									</span>
								</div>
							</div>

							<span class="text-muted font_11 d-block mt-3">TRENDING</span>
								<b class="d-block mt-1 mb-3 fs-5"><a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#templateVideoModal">Lorem ipsum dolor sit amet, cibo mundi ea duo, vim exerci</a></b>
								<p>Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>
								<span class="font_11 text-muted d-block"><i class="bi bi-calendar col_orange me-1"></i> Dec 09, 2023</span>
							</div>						
						</div>
					</div>
				@endif
	 		</div>

			<!--  -->
	 		<!-- <div class="row row-cols-1 row-cols-md-2 mt-5 subs py-5 px-4 rounded-3  mx-0 bg_light">
	  			<div class="col">
	   				<div class="subs_left">
	     				<span class="font_13 text-uppercase d-block text-muted">Get First Update</span>
		 				<b class="d-block fs-4 mt-3">Get the news in front line by <a class="col_orange" href="news_detail.html">subscribe</a> our latest updates</b>
	   				</div>
	  			</div>
	  
				<div class="col">
	   				<div class="subs_right pt-4">
	     				<div class="input-group">		
							<input type="text" class="form-control" placeholder="Your Email">
							<span class="input-group-btn">
								<button class="btn btn-primary bg_orange rounded-0 p-3 px-4 border-0" type="button">Subscribe </button>
							</span>
						</div>
	   				</div>
	  			</div>
			</div> -->
		</div>
		
   	</div>
</section>
@endsection