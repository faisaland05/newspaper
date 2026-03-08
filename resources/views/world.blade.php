@extends('layouts.app')
@section('content') 
@php
	$first_one = $record->take(1);
	$second_four = $record->slice(1,4);
	$third_one = $record->slice(5,1);
	$fourth_one = $record->slice(6,1);
	$fifth_rour = $record->slice(7, 4);
	$sixth_four = $record->slice(11, 4);
@endphp

<section id="center" class="business_pg pt-5 pb-5">
   	<div class="container-xl">
      
    	<div class="row row-cols-1 row-cols-md-2 business_pg1">
	 		@php
				$val = $first_one[0] ?? '';
				$image = isset($val->newsImage[0]->file_name) ? asset('storage/news/'.($val->newsImage[0]->file_name ?? '') ) : asset('assets/ui/image/38.jpg');
				$description = $val->newsData['description'] ?? '';
				// Split by closing paragraph tag
				$paragraphs = preg_split('/(<\/p>)/i', $description, -1, PREG_SPLIT_DELIM_CAPTURE);
			@endphp
	
			<div class="col">
	    		<div class="business_pg1_left">
		  			<div class="center_home1_left position-relative">
						<div class="center_home1_left1 border" style="height:380px; overflow:hidden">
							<a href="{{ route('news', $val->id) }}"><img src="{{ $image }}" class="img-fluid" alt="abc" style="width:100%;"></a>
						</div>
						<div class="center_home1_left3 position-absolute bottom-0 p-3 bg_back">
							<b class="d-block fs-3"><a class="text-white" href="{{ route('news', $val->id) }}">{{ isset($val->title) ? substr($val->title, 0, 255) : '' }}</a></b>
						</div>
					</div>
				</div>
	 		</div>

	 		<div class="col">
	    		<div class="business_pg1_right">
		 			<!-- <span class="font_14">
						<i class="bi bi-briefcase col_orange me-2"></i> World 
						
					</span> -->
		 			<b class="fs-2 d-block mt-3">
						<a href="{{ route('news', $val->id) }}">{{ isset($val->title) ? substr($val->title, 0, 255) : '' }}</a>
					</b>
		 			<p class="mt-3"><a href="{{ route('news', $val->id) }}">{!! ($paragraphs[0]) ?? '' !!}</a></p>
		  			<span class="font_11 text-secondary">
						<i class="bi bi-eye col_orange"></i> {{ isset($val->view_count) ? $val->view_count : 0 }} viewed
						<i class="bi bi-clock col_orange me-2 ms-2"></i> {{ isset($val->created_at) ? $val->created_at->diffForHumans() : '' }}
					</span>
				</div>
	 		</div>
		
		</div>

		<!-- 02 -->
		<b class="d-inline-block p-1 px-3 text-uppercase font_14 text-white bg_orange mt-5">Latest News</b>
		<hr class="line mt-0 mb-4 bg_orange">
		<div class="row row-cols-1 row-cols-sm-2 row-cols-md-4">
			@if ($second_four)
				@foreach ($second_four as $ke => $val)
					@php
						$image = asset('storage/news/'.$val->newsImage[0]->file_name );
						$description = $val->newsData['description'];
						// Split by closing paragraph tag
						$paragraphs = preg_split('/(<\/p>)/i', $description, -1, PREG_SPLIT_DELIM_CAPTURE);
					@endphp

					<div class="col">
						<div class="trend_2_inner">
							<div class="trend_2_in position-relative">
								<div class="trend_2_in1" style="height: 170px; overflow:hidden;">
									<a href="{{ route('news', $val->id) }}"><img src="{{ $image }}" class="img-fluid" alt="abc" style="width:100%"></a>
								</div>
								<div class="trend_2_in2 position-absolute top-0 p-2">
									<b class="d-inline-block bg_orange text-white p-1 px-3 font_11 text-uppercase rounded-1">Comp</b>
								</div>
							</div>
							<div class="trend_2_inner_last mt-3">
								<b class="d-block mb-1" style="height:100px;">
									<a href="{{ route('news', $val->id) }}">{{ substr($val->title, 0, 255) }}</a>
								</b>
								<span class="text-muted font_11">
									<i class="bi bi-calendar me-1 col_orange"></i> {{date('d M Y', strtotime($val->news_date))}}
									<i class="bi bi-eye me-1 col_orange ms-2"></i> {{ isset($val->view_count) ? $val->view_count : 0 }}
									<i class="bi bi-clock col_orange me-2 ms-2"></i> {{ isset($val->created_at) ? $val->created_at->diffForHumans() : '' }}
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
								<b class="d-inline-block bg_orange text-white p-1 px-3 font_11 text-uppercase rounded-1">Comp</b>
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

   </div>
</section>


<!-- ============ -->
<section id="buiss_pg" class="pt-5 pb-5 bg_light">
   	<div class="container-xl">
		<b class="d-inline-block p-1 px-3 text-uppercase font_14 text-white bg_orange">Must Read</b>
		<hr class="line mt-0 mb-4 bg_orange">
		
		<div class="buiss_pg1 row">
			<!-- 03 -->
			<div class="col-md-3">
				@php
					$val = $third_one[5] ?? '';
					$image = asset('storage/news/'.($val->newsImage[0]->file_name ?? '') );
					$description = $val->newsData['description'] ?? '';
					// Split by closing paragraph tag
					$paragraphs = preg_split('/(<\/p>)/i', $description, -1, PREG_SPLIT_DELIM_CAPTURE);
				@endphp
				<div class="buiss_pg1_left">
					<div class="trend_2_inner">
						<div class="trend_2_in position-relative ">
							<div class="trend_2_in1">
								<a href="{{ route('news', $val->id) }}"><img src="{{ $image }}" class="img-fluid" alt="abc"></a>
							</div>
							<div class="trend_2_in2 position-absolute top-0 p-2">
								<b class="d-inline-block bg_orange text-white p-1 px-3 font_11 text-uppercase rounded-1">Latest</b>
							</div>
						</div>
						<div class="trend_2_inner_last mt-3">
							<b class="d-block  mb-1"><a href="{{ route('news', $val->id) }}">{{ isset($val->title) ? substr($val->title, 0, 255) : '' }}</a></b>
							<span class="text-muted font_11">
								<i class="bi bi-calendar me-1 col_orange"></i> {{ isset($val->news_date) ? date('d M Y', strtotime($val->news_date)) : ''}}
								<i class="bi bi-eye me-1 col_orange ms-2"></i> {{ isset($val->view_count) ? $val->view_count : '' }}
								<i class="bi bi-clock col_orange me-2"></i> {{ isset($val->created_at) ? $val->created_at->diffForHumans() : '' }}
							</span>
						</div>
					</div>
				</div>
			</div>

			<!-- 04 -->
			<div class="col-md-6">
				@php
					$val = $fourth_one[6] ?? '';
					$image = isset($val->newsImage[0]->file_name) ? asset('storage/news/'.($val->newsImage[0]->file_name ?? '') ) : asset('assets/ui/image/38.jpg');
					$description = $val->newsData['description'] ?? '';
					// Split by closing paragraph tag
					$paragraphs = preg_split('/(<\/p>)/i', $description, -1, PREG_SPLIT_DELIM_CAPTURE);
				@endphp
				<div class="buiss_pg1_middle">
					<div class="news_1_left2_inner position-relative">
						<div class="news_1_left2_inner1">
							<a href="{{ route('news', $val->id) }}"><img src="{{ $image }}" class="img-fluid" alt="abc"></a>
						</div>
						<div class="news_1_left2_inner2 position-absolute bottom-0 px-4 bg_back w-100 p-3">
							<ul class="mb-0">
								<li class="d-flex">
									<span class="flex-column">
										<b class="d-inline-block bg_orange text-white p-1 px-3 font_11 text-uppercase rounded-1">Popular</b>
										<b class="d-block fs-5  mt-2 mb-2">
											<a class="text-white" href="{{ route('news', $val->id) }}">{{ isset($val->title) ? substr($val->title, 0, 255) : '' }}</a>
										</b>
										<span class="text-light font_11">
											<i class="bi bi-calendar me-1 col_orange"></i> {{ isset($val->news_date) ? date('d M Y', strtotime($val->news_date)) : ''}}
											<i class="bi bi-eye me-1 col_orange ms-2"></i> {{ isset($val->view_count) ? $val->view_count : 0 }}
										</span>
									</span>
								</li>
							</ul>
						</div>
					</div>
				</div>
			</div>

			<!-- 05 -->
			<div class="col-md-3">
				<div class="buiss_pg1_right">
					<ul class="mb-0">						
						@if ($fifth_rour)
							@foreach ($fifth_rour as $ke => $val)
								@php
									$image = isset($val->newsImage[0]->file_name) ? asset('storage/news/'.($val->newsImage[0]->file_name ?? '') ) : asset('assets/ui/image/38.jpg');

									$description = $val->newsData['description'];
									// Split by closing paragraph tag
									$paragraphs = preg_split('/(<\/p>)/i', $description, -1, PREG_SPLIT_DELIM_CAPTURE);
								@endphp
								<li class="d-flex border-bottom  pb-3 mb-3">
									<span><a href="{{ route('news', $val->id) }}"><img width="70" alt="abc" src="{{ $image }}"></a></span>
									<span class="flex-column ms-3">
										<a href="{{ route('news', $val->id) }}">{{ substr($val->title, 0, 255) }}</a>
									</span>
								</li>
							@endforeach
						@else
							<li class="d-flex border-bottom  pb-3 mb-3">
								<span><a href="news_detail.html"><img width="70" alt="abc" src="{{ asset('assets/ui/image/6.jpg') }}"></a></span>
								<span class="flex-column ms-3">
									<b class="d-block font_14"><a href="news_detail.html">Augue torel tempo libero</a></b>
									<span class="mt-2 font_14 family_1 d-block">It is a long established fact that a reader</span>
								</span>
							</li>
						@endif
					</ul>
				</div>
			</div>
			
		</div>

	</div>
</section>


<!-- 06 -->
<section id="buiss_pg" class="mb-5">
   	<div class="container-xl">
	 	<b class="d-inline-block p-1 px-3 text-uppercase font_14 text-white bg_orange mt-5">Editor's Pick</b>
		<hr class="line mt-0 mb-4 bg_orange">
		
		<div class="row row-cols-1 row-cols-sm-2 row-cols-md-4">
		  	@if ($sixth_four)
				@foreach ($sixth_four as $ke => $val)
					@php
						$image = asset('storage/news/'.$val->newsImage[0]->file_name );
						$description = $val->newsData['description'];
						// Split by closing paragraph tag
						$paragraphs = preg_split('/(<\/p>)/i', $description, -1, PREG_SPLIT_DELIM_CAPTURE);
					@endphp
					<div class="col">
						<div class="trend_2_inner">
							<div class="trend_2_in position-relative">
								<div class="trend_2_in1">
									<a href="{{ route('news', $val->id) }}">
										<img src="{{ $image }}" class="img-fluid" alt="abc" style="height:150px; width:100%;">
									</a>
								</div>
							</div>
							<div class="trend_2_inner_last mt-3">
								<b class="d-block  mb-1">
									<a href="{{ route('news', $val->id) }}">{{ substr($val->title, 0, 140) }}</a>
								</b>
								<span class="text-muted font_11">
									<i class="bi bi-calendar col_orange me-1"></i> {{date('d M Y', strtotime($val->news_date))}}
									<i class="bi bi-eye col_orange ms-2 me-1"></i> {{ isset($val->view_count) ? $val->view_count : 0 }}
									<i class="bi bi-clock col_orange ms-2 me-1"></i> {{ isset($val->created_at) ? $val->created_at->diffForHumans() : '' }}
								</span>
								<p class="mt-2">{!! ($paragraphs[0]) ?? '' !!}</p>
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

	</div>
</section>

@endsection