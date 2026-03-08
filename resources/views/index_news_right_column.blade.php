
	@php		
		$breaking_first_3 = $breakingNews->take(3);
	@endphp
	<!-- TAB -->
	<div class="news_1_right">
		<div class="news_1_right1">

			<!-- NAV TABS -->
			<ul class="nav nav-tabs mb-0 flex-wrap font_13">
				@if($breaking_first_3)
				<li class="nav-item">
					<a href="#profile1" data-bs-toggle="tab" class="nav-link active">
						<span class="d-md-block">ব্রেকিং নিউজ</span>
					</a>
				</li>
				@endif
				<li class="nav-item">
					<a href="#profile2" data-bs-toggle="tab" class="nav-link">
						<span class="d-md-block">Most Popular</span>
					</a>
				</li>
				<li class="nav-item">
					<a href="#profile3" data-bs-toggle="tab" class="nav-link">
						<span class="d-md-block">Most Commented</span>
					</a>
				</li>
			</ul>

			<!-- TAB CONTENT -->
			<div class="tab-content mt-4">

				<!-- ================= TAB ONE ================= -->
				<div class="tab-pane fade show active" id="profile1">
					<div class="row row-cols-1 row-cols-md-3">

						<!-- COL 1 -->
						 @if($breaking_first_3)
							@foreach ($breaking_first_3 as $val)
								@php
									$image = asset('storage/news/'.$val->newsImage[0]->file_name );
									$description = isset($val->newsData) ? $val->newsData['description'] : '';
									// Split by closing paragraph tag
									$paragraphs = preg_split('/(<\/p>)/i', $description, -1, PREG_SPLIT_DELIM_CAPTURE);
								@endphp
								<div class="col">
									<div class="trend_2_inner">
										<div class="trend_2_in position-relative">
											<div class="trend_2_in1">
												<a href="{{ route('news', $val->id) }}"><img src="{{$image}}" class="img-fluid" alt=""></a>
											</div>
											<div class="trend_2_in2 position-absolute top-0 p-2">
												<b class="bg_orange text-white p-1 px-3 font_11 text-uppercase rounded-1">{{ $val->category >0 ? newsCategory($val->category) : $val->category }}</b>
											</div>
										</div>
										<div class="trend_2_inner_last mt-3">
											<b class="d-block mb-1" style="height:100px; overflow:hidden;">
												<a href="{{ route('news', $val->id) }}">{{ substr($val->title, 0, 255) }}</a>
											</b>
											<span class="text-muted font_11 text-uppercase">
												<i class="bi bi-calendar me-1 col_orange"></i> {{date('d M Y', strtotime($val->news_date))}}
												<i class="bi bi-eye me-1 col_orange ms-2"></i> {{ isset($val->view_count) ? $val->view_count : 0 }}
											</span>
										</div>
									</div>
								</div>
							@endforeach
						@endif

						

					</div>
				</div>

				<!-- ================= TAB TWO ================= -->
				<div class="tab-pane fade" id="profile2">
					<div class="row row-cols-1 row-cols-md-3">

						<!-- COL 1 -->
						<div class="col">
							<div class="trend_2_inner">
								<div class="trend_2_in position-relative">
									<div class="trend_2_in1">
										<a href="#"><img src="{{ asset('assets/ui/image/8.jpg') }}" class="img-fluid" alt=""></a>
									</div>
									<div class="trend_2_in2 position-absolute top-0 p-2">
										<b class="bg_orange text-white p-1 px-3 font_11 text-uppercase rounded-1">Comp</b>
									</div>
								</div>
								<div class="trend_2_inner_last mt-3">
									<b class="d-block mb-1"><a href="#">TITLE-2-1</a></b>
									<span class="text-muted font_11 fw-bold text-uppercase">
										<i class="bi bi-calendar me-1 col_orange"></i> Aug 13, 2016
										<i class="bi bi-heart me-1 col_orange ms-2"></i> 22
									</span>
									<p class="mt-2">It is a long established fact that a reader a page when looking at its layout.</p>
								</div>
							</div>
						</div>

						<!-- COL 2 -->
						<div class="col">
							<div class="trend_2_inner">
								<div class="trend_2_in position-relative">
									<div class="trend_2_in1">
										<a href="#"><img src="{{ asset('assets/ui/image/9.jpg') }}" class="img-fluid" alt=""></a>
									</div>
									<div class="trend_2_in2 position-absolute top-0 p-2">
										<b class="bg_orange text-white p-1 px-3 font_11 text-uppercase rounded-1">Bizz</b>
									</div>
								</div>
								<div class="trend_2_inner_last mt-3">
									<b class="d-block mb-1"><a href="#">TITLE-2-2</a></b>
									<span class="text-muted font_11 fw-bold text-uppercase">
										<i class="bi bi-calendar me-1 col_orange"></i> Aug 15, 2016
										<i class="bi bi-heart me-1 col_orange ms-2"></i> 24
									</span>
									<p class="mt-2">It is a long established fact that a reader a page when looking at its layout.</p>
								</div>
							</div>
						</div>

						<!-- COL 3 -->
						<div class="col">
							<div class="trend_2_inner">
								<div class="trend_2_in position-relative">
									<div class="trend_2_in1">
										<a href="#"><img src="{{ asset('assets/ui/image/10.jpg') }}" class="img-fluid" alt=""></a>
									</div>
									<div class="trend_2_in2 position-absolute top-0 p-2">
										<b class="bg_orange text-white p-1 px-3 font_11 text-uppercase rounded-1">Sports 000</b>
									</div>
								</div>
								<div class="trend_2_inner_last mt-3">
									<b class="d-block mb-1"><a href="#">TITLE-2-3</a></b>
									<span class="text-muted font_11 fw-bold text-uppercase">
										<i class="bi bi-calendar me-1 col_orange"></i> Aug 19, 2016
										<i class="bi bi-heart me-1 col_orange ms-2"></i> 12
									</span>
									<p class="mt-2">It is a long established fact that a reader a page when looking at its layout.</p>
								</div>
							</div>
						</div>

					</div>
				</div>

				<!-- ================= TAB THREE ================= -->
				<div class="tab-pane fade" id="profile3">
					<div class="row row-cols-1 row-cols-md-3">

						<div class="col">
							<div class="trend_2_inner">
								<div class="trend_2_in position-relative">
									<div class="trend_2_in1">
										<a href="#"><img src="{{ asset('assets/ui/image/11.jpg') }}" class="img-fluid" alt=""></a>
									</div>
									<div class="trend_2_in2 position-absolute top-0 p-2">
										<b class="bg_orange text-white p-1 px-3 font_11 text-uppercase rounded-1">Trend</b>
									</div>
								</div>
								<div class="trend_2_inner_last mt-3">
									<b class="d-block mb-1"><a href="#">TITLE-3-1</a></b>
									<span class="text-muted font_11 fw-bold text-uppercase">
										<i class="bi bi-calendar me-1 col_orange"></i> Aug 13, 2016
										<i class="bi bi-heart me-1 col_orange ms-2"></i> 22
									</span>
									<p class="mt-2">It is a long established fact that a reader a page when looking at its layout.</p>
								</div>
							</div>
						</div>

						<div class="col">
							<div class="trend_2_inner">
								<div class="trend_2_in position-relative">
									<div class="trend_2_in1">
										<a href="#"><img src="{{ asset('assets/ui/image/12.jpg') }}" class="img-fluid" alt=""></a>
									</div>
									<div class="trend_2_in2 position-absolute top-0 p-2">
										<b class="bg_orange text-white p-1 px-3 font_11 text-uppercase rounded-1">Health</b>
									</div>
								</div>
								<div class="trend_2_inner_last mt-3">
									<b class="d-block mb-1"><a href="#">TITLE-3-2</a></b>
									<span class="text-muted font_11 fw-bold text-uppercase">
										<i class="bi bi-calendar me-1 col_orange"></i> Aug 15, 2016
										<i class="bi bi-heart me-1 col_orange ms-2"></i> 24
									</span>
									<p class="mt-2">It is a long established fact that a reader a page when looking at its layout.</p>
								</div>
							</div>
						</div>

						<div class="col">
							<div class="trend_2_inner">
								<div class="trend_2_in position-relative">
									<div class="trend_2_in1">
										<a href="#"><img src="{{ asset('assets/ui/image/15.jpg') }}" class="img-fluid" alt=""></a>
									</div>
									<div class="trend_2_in2 position-absolute top-0 p-2">
										<b class="bg_orange text-white p-1 px-3 font_11 text-uppercase rounded-1">World</b>
									</div>
								</div>
								<div class="trend_2_inner_last mt-3">
									<b class="d-block mb-1"><a href="#">TITLE-3-3</a></b>
									<span class="text-muted font_11 fw-bold text-uppercase">
										<i class="bi bi-calendar me-1 col_orange"></i> Aug 19, 2016
										<i class="bi bi-heart me-1 col_orange ms-2"></i> 12
									</span>
									<p class="mt-2">It is a long established fact that a reader a page when looking at its layout.</p>
								</div>
							</div>
						</div>

					</div>
				</div>

			</div>
		</div>
	</div>

	<!-- TAB END -->		
	<!-- ================ AD-SECTION-2 / 1 ================ -->
	@if(isset($section2Ads[0]))
		<div class="row mt-4 center" align="center">
			@php
				$adValue = $section2Ads[0];
			@endphp
			@if($adValue->file_type == 2)
				<a href="{{ $adValue->ad_link ?? 'title or name' }}" target="_blank">
					<video class="img-fluid img-thumbnail" autoplay muted loop playsinline style="height:90px;">
						<source src="{{ asset('storage/advertisement/'.( $adValue->file_name ?? '') ) }}" type="video/mp4">
					</video>
				</a>
			@else
				<a href="{{ $adValue->ad_link ?? 'title or name' }}" target="_blank">	
					<img src="{{ asset('storage/advertisement/'.$adValue->file_name ) }}" class="img-fluid img-thumbnail" alt="" style="max-height: 90px; width:auto;">
				</a>
			@endif 
		</div>
	@endif

	<!-- 02 রাজনীতি -->
	<div class="news_1_right2 mt-4">
		<b class="d-inline-block p-1 px-3 text-uppercase font_14 text-white bg-primary">রাজনীতি</b>
		<hr class="line mt-0 mb-4 bg-primary">
		
		@if ($politicalNews)
			@php
				$firstRow = $politicalNews->take(1);
				$lastFour = $politicalNews->slice(1, 4);
			@endphp

			@if ($firstRow)
				@php
					$val = $firstRow[0] ?? array(); 
				@endphp
				@if ($val)
					<div class="row row-cols-1 row-cols-md-2 news_1_right2_inner">
						<div class="col">
							<div class="trend_2_in position-relative">
								<div class="trend_2_in1">
									<a href="{{ route('news', $val->id) }}"><img src="{{asset('storage/news/'.$val->newsImage[0]->file_name )}}" class="img-fluid" alt="abc"></a>
								</div>
							</div>
						</div>
						<div class="col">
							<div class="trend_2_inner_last">
								<b class="d-block  mb-1"><a href="{{ route('news', $val->id) }}">{{ substr($val->title, 0, 200) }}</a></b>
								<span class="text-muted font_11 text-uppercase">
									<i class="bi bi-calendar me-1 col_orange"></i> {{date('d M Y', strtotime($val->news_date))}}
									<i class="bi bi-eye me-1 col_orange ms-2"></i> {{ isset($val->view_count) ? $val->view_count : 0 }}
								</span>
								<p class="mt-2">{!! substr($val->newsData['description'], 0, 690) !!}</p>
							</div>
						</div>
					</div>
				@endif
			@endif

			<div class="row row-cols-1 row-cols-md-2 news_1_right2_inner1">
				<div class="col-md-12">
					<div class="news_1_right2_inner1_left">

						<ul class="mb-0 mt-4">
							@foreach ($lastFour as $val)
								<li class="d-flex border-bottom  pb-3 mb-3">
									<span><a href="{{ route('news', $val->id) }}"><img width="100" alt="abc" src="{{asset('storage/news/'.$val->newsImage[0]->file_name )}}"></a></span>
									<span class="flex-column ms-3">
										<b class="d-block font_14" style="height: 40px; overflow: hidden;">
											<a href="{{ route('news', $val->id) }}">{{ substr($val->title, 0, 255) }}</a>
										</b>
										<span class="text-muted font_11 text-uppercase">
											<i class="bi bi-calendar me-1 col_orange"></i> {{date('d M Y', strtotime($val->news_date))}}
											<i class="bi bi-eye me-1 col_orange ms-2"></i> {{ isset($val->view_count) ? $val->view_count : 0 }}
										</span>
									</span>
								</li>
							@endforeach
						</ul>

					</div>
				</div>

				<!-- 
				<div class="col">
					<div class="news_1_right2_inner1_left">
						<ul class="mb-0 mt-4">
							<li class="d-flex border-bottom  pb-3 mb-3">
								<span><a href="news_detail.html"><img width="100" alt="abc" src="image/7.jpg"></a></span>
								<span class="flex-column ms-3">
									<b class="d-block font_14"><a href="#">Vebsidoe felis and sed</a></b>
									<span class="mt-2 font_14 family_1 d-block">It is a long established fact that a reader</span>
								</span>
							</li>
							<li class="d-flex">
								<span><a href="news_detail.html"><img width="100" alt="abc" src="image/5.jpg"></a></span>
								<span class="flex-column ms-3">
									<b class="d-block font_14"><a href="#">Mauris volutpat enim quis</a></b>
									<span class="mt-2 font_14 family_1 d-block">Readable content of a page when looking at its layout</span>
								</span>
							</li>
						</ul>
					</div>
				</div>
				-->

			</div>
		@endif
	</div>

	<!-- ================ AD-SECTION-2 / 2 ================ -->
	@if(isset($section2Ads[1]))
		<div class="row mt-4" align="center">
			@php
				$adValue = $section2Ads[1];
			@endphp
			@if($adValue->file_type == 2)
				<a href="{{ $adValue->ad_link ?? 'title or name' }}" target="_blank" class="text-light">
					<video class="img-fluid img-thumbnail" autoplay muted loop playsinline style="height:90px;">
						<source src="{{ asset('storage/advertisement/'.( $adValue->file_name ?? '') ) }}" type="video/mp4">
					</video>
				</a>
			@else
				<a href="{{ $adValue->ad_link ?? 'title or name' }}" target="_blank">	
					<img src="{{ asset('storage/advertisement/'.$adValue->file_name ) }}" class="img-fluid img-thumbnail" alt="" style="max-height: 90px; width:auto;">
				</a>
			@endif 
		</div>
	@endif

	<!-- 02 => বাংলাদেশ -->
	<div class="news_1_right3 mt-4">
		<b class="d-inline-block p-1 px-3 text-uppercase font_14 text-white bg-success">বাংলাদেশ</b>
		<hr class="line mt-0 mb-4 bg-success">
		<div class="row row-cols-1 row-cols-md-2 news_1_right3_inner">
			
			<div class="col">
				@if ($bangladeshNews)
					@php
						$firstRow = $bangladeshNews->take(1);
						$lastFive = $bangladeshNews->slice(1, 5);
					@endphp

					@if ($firstRow)
						@php
							$val = $firstRow[0] ?? array(); 
						@endphp
						@if ($val)
							<div class="news_1_right3_inner_left">
								<div class="trend_2_in position-relative">
									<div class="trend_2_in1">
										<a href="{{ route('news', $val->id) }}"><img src="{{asset('storage/news/'.$val->newsImage[0]->file_name )}}" class="img-fluid" alt="abc"></a>
									</div>
								</div>
								<div class="trend_2_inner_last mt-3">
									<b class="d-block  mb-1"><a href="{{ route('news', $val->id) }}">{{ substr($val->title, 0, 200) }}</a></b>
									<span class="text-muted font_11  text-uppercase">
										<i class="bi bi-calendar me-1 col_orange"></i> {{date('d M Y', strtotime($val->news_date))}}
										<i class="bi bi-eye me-1 col_orange ms-2"></i> {{ isset($val->view_count) ? $val->view_count : 0 }}
									</span>
									<p class="mt-2">{!! substr($val->newsData['description'], 0, 690) !!}</p>
								</div>
							</div>								
						@endif
					@endif
				@endif
			</div>

			<div class="col">
				<div class="news_1_right3_inner_right">
					<ul class="mb-0">
						@if ($lastFive)
							@foreach ($lastFive as $val)
								<li class="d-flex border-bottom  pb-3 mb-3">
									<span>
										<a href="{{ route('news', $val->id) }}"><img width="100" alt="abc" src="{{asset('storage/news/'.$val->newsImage[0]->file_name )}}"></a>
									</span>
									<span class="flex-column ms-3">
										<b class="d-block font_14"><a href="{{ route('news', $val->id) }}">{{ substr($val->title, 0, 200) }}</a></b>
										<!-- <span class="mt-2 font_14 family_1 d-block">{!! substr($val->newsData['description'], 0, 150) !!}</span> -->

										<div class="text-muted font_11">
											<i class="bi bi-calendar me-1 col_orange"></i> {{date('d M Y', strtotime($val->news_date))}}
											<i class="bi bi-eye me-1 col_orange ms-2"></i> {{ isset($val->view_count) ? $val->view_count : 0 }}
										</div>
									</span>
								</li>
							@endforeach
						@else								
							<li class="d-flex">
								<span><a href="news_detail.html"><img width="100" alt="abc" src="image/12.jpg"></a></span>
								<span class="flex-column ms-3">
									<b class="d-block font_14"><a href="#">Mauris volutpat enim quis</a></b>
									<span class="mt-2 font_14 family_1 d-block">Readable content of a page when looking at its layout</span>
								</span>
							</li>
						@endif
					</ul>
				</div>
			</div>

		</div>
	</div>

	<!-- ================ AD-SECTION-2 / 3 ================ -->
	@if(isset($section2Ads[2]))
		<div class="row mt-4" align="center">
			@php
				$adValue = $section2Ads[2];
			@endphp
			@if($adValue->file_type == 2)
				<a href="{{ $adValue->ad_link ?? 'title or name' }}" target="_blank" class="text-light">
					<video class="img-fluid img-thumbnail" autoplay muted loop playsinline style="height:90px;">
						<source src="{{ asset('storage/advertisement/'.( $adValue->file_name ?? '') ) }}" type="video/mp4">
					</video>
				</a>
			@else
				<a href="{{ $adValue->ad_link ?? 'title or name' }}" target="_blank">	
					<img src="{{ asset('storage/advertisement/'.$adValue->file_name ) }}" class="img-fluid img-thumbnail" alt="" style="max-height: 90px; width:auto;">
				</a>
			@endif 
		</div>
	@endif

	<!-- 04-- বাণিজ্য -->
	<div class="news_1_right3 mt-4">
		<b class="d-inline-block p-1 px-3 text-uppercase font_14 text-white bg-danger">বাণিজ্য</b>
		<hr class="line mt-0 mb-4 bg-success">
		<div class="row row-cols-1 row-cols-md-2 news_1_right3_inner">
			
			<div class="col">
				@if ($businessNews)
					@php
						$firstRow = $businessNews->take(1);
						$lastFour = $businessNews->slice(1, 4);
					@endphp

					@if ($firstRow)
						@php
							$val = $firstRow[0] ?? array(); 
						@endphp
						@if($val)
							<div class="news_1_right3_inner_left">
								<div class="trend_2_in position-relative">
									<div class="trend_2_in1">
										<a href="{{ route('news', $val->id) }}"><img src="{{asset('storage/news/'.($val->newsImage[0]->file_name??'') )}}" class="img-fluid" alt="abc"></a>
									</div>
								</div>
								<div class="trend_2_inner_last mt-3">
									<b class="d-block  mb-1"><a href="{{ route('news', $val->id) }}">{{ substr($val->title, 0, 200) }}</a></b>
									<span class="text-muted font_11  text-uppercase">
										<i class="bi bi-calendar me-1 col_orange"></i> {{date('d M Y', strtotime($val->news_date))}}
										<i class="bi bi-eye me-1 col_orange ms-2"></i> {{ isset($val->view_count) ? $val->view_count : 0 }}
									</span>
									<p class="mt-2">{!! substr($val->newsData['description'], 0, 690) !!}</p>
								</div>
							</div>
						@endif
					@endif
				@endif
			</div>

			<div class="col">
				<div class="news_1_right3_inner_right">
					<ul class="mb-0">
						@if ($lastFour)
							@foreach ($lastFour as $val)
								<li class="d-flex border-bottom  pb-3 mb-3">
									<span>
										<a href="{{ route('news', $val->id) }}"><img width="100" alt="abc" src="{{asset('storage/news/'.$val->newsImage[0]->file_name )}}"></a>
									</span>
									<span class="flex-column ms-3">
										<b class="d-block font_14"><a href="{{ route('news', $val->id) }}">{{ substr($val->title, 0, 200) }}</a></b>
										<!-- <span class="mt-2 font_14 family_1 d-block">{!! substr($val->newsData['description'], 0, 150) !!}</span> -->

										<div class="text-muted font_11">
											<i class="bi bi-calendar me-1 col_orange"></i> {{date('d M Y', strtotime($val->news_date))}}
											<i class="bi bi-eye me-1 col_orange ms-2"></i> {{ isset($val->view_count) ? $val->view_count : 0 }}
										</div>
									</span>
								</li>
							@endforeach
						@else								
							<li class="d-flex">
								<span><a href="news_detail.html"><img width="100" alt="abc" src="image/12.jpg"></a></span>
								<span class="flex-column ms-3">
									<b class="d-block font_14"><a href="#">Mauris volutpat enim quis</a></b>
									<span class="mt-2 font_14 family_1 d-block">Readable content of a page when looking at its layout</span>
								</span>
							</li>
						@endif
					</ul>
				</div>
			</div>

		</div>
	</div>
	
	<!-- ================ AD-SECTION-2 / 4 ================ -->
	@if(isset($section2Ads[3]))
		<div class="row mt-4" align="center">
			@php
				$adValue = $section2Ads[3];
			@endphp
			@if($adValue->file_type == 2)
				<a href="{{ $adValue->ad_link ?? 'title or name' }}" target="_blank" class="text-light">
					<video class="img-fluid img-thumbnail" autoplay muted loop playsinline style="height:90px;">
						<source src="{{ asset('storage/advertisement/'.( $adValue->file_name ?? '') ) }}" type="video/mp4">
					</video>
				</a>
			@else
				<a href="{{ $adValue->ad_link ?? 'title or name' }}" target="_blank">	
					<img src="{{ asset('storage/advertisement/'.$adValue->file_name ) }}" class="img-fluid img-thumbnail" alt="" style="max-height: 90px; width:auto;">
				</a>
			@endif 
		</div>
	@endif

	<!-- ভিডিও -->
	<div class="news_1_right4 mt-4 p-3 bg-black">
		<b class="d-inline-block p-1 px-3 text-uppercase font_14 text-white bg_orange mb-4">ভিডিও</b>
		<div class="row row-cols-1 row-cols-md-3">

			@if ($videoNews)
				@foreach ($videoNews as $val)
					<div class="col">
						<div class="profile3_inner1">
							
							<div class="schedule2_left1_left position-relative watch">
								<div class="schedule2_left1_left1">
									<a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#templateVideoModal">
										<img src="{{asset('storage/newsvideo/'.$val->file_name )}}" alt="abc" class="img-fluid rounded_10" style="height:130px;">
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

							<span class="d-block mt-2 mb-2 font_13 text-light text-center-">
								<a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#templateVideoModal" data-video="{{ $val->video_link }}">{{ substr($val->title, 0, 200) }}</a>
							</span>
							<span class="font_11 text-white-50 d-block  text-center">
								<i class="bi bi-calendar me-1 col_orange"></i> {{date('d M Y', strtotime($val->news_date))}}
								<i class="bi bi-eye me-1 col_orange ms-2"></i> {{ isset($val->view_count) ? $val->view_count : 0 }}
							</span>
						</div>
					</div>
				@endforeach
			@else
				<div class="col">
					<div class="profile3_inner1">
						<div class="schedule2_left1_left position-relative watch">
							<div class="schedule2_left1_left1">
								<a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#templateVideoModal"><img src="{{ asset('assets/ui/image/7.jpg') }}" alt="abc" class="img-fluid rounded_10"></a>
							</div>
							<div class="schedule2_left1_left2 position-absolute top-0 text-end w-100 p-2">
								<span class="d-inline-block bg-black text-white right-0 font_10 p-1 px-2 rounded-pill">9:110</span>
							</div>
							<div class="schedule2_left1_left3 position-absolute  p-2 bottom-0">
								<span><a class="d-inline-block bg_orange text-white rounded-circle fs-5 video text-center" href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#templateVideoModal"><i class="bi bi-play"></i></a></span>
							</div>

						</div>
							<b class="d-block mt-2 mb-2 font_13 text-light text-center"><a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#templateVideoModal">Incididunt ut labore et dolore magna aliqua Ut enim</a></b>
							<span class="font_11 text-white-50 d-block  text-center"><i class="bi bi-calendar col_orange me-1"></i> Dec 07, 2023</span>
						</div>
					</div>
				</div>
			@endif


		</div>
	</div>
	
	<!-- ================ AD-SECTION-2 / 5 ================ -->
	@if(isset($section2Ads[4]))
		<div class="row mt-4" align="center">
			@php
				$adValue = $section2Ads[4];
			@endphp
			@if($adValue->file_type == 2)
				<a href="{{ $adValue->ad_link ?? 'title or name' }}" target="_blank" class="text-light">
					<video class="img-fluid img-thumbnail" autoplay muted loop playsinline style="height:90px;">
						<source src="{{ asset('storage/advertisement/'.( $adValue->file_name ?? '') ) }}" type="video/mp4">
					</video>
				</a>
			@else
				<a href="{{ $adValue->ad_link ?? 'title or name' }}" target="_blank">	
					<img src="{{ asset('storage/advertisement/'.$adValue->file_name ) }}" class="img-fluid img-thumbnail" alt="" style="max-height: 90px; width:auto;">
				</a>
			@endif 
		</div>
	@endif

	<!-- 6 => খেলাধুলা -->
	<div class="news_1_right5 mt-4">
		<b class="d-inline-block p-1 px-3 text-uppercase font_14 text-white bg_orange mb-4">05-- খেলাধুলা</b>
		<div class="row row-cols-1 row-cols-md-4">
			@if ($sportsNews)
				@foreach ($sportsNews as $val)
					<div class="col">
						<div class="trend_2_inner">
							<div class="trend_2_in position-relative">
								<div class="trend_2_in1">
									<a href="{{ route('news', $val->id) }}"><img src="{{asset('storage/news/'.$val->newsImage[0]->file_name )}}" class="img-fluid" alt="abc"></a>
								</div>
							</div>
							<div class="trend_2_inner_last mt-3">
								<b class="d-block  mb-1 font_13"><a href="{{ route('news', $val->id) }}">{{ substr($val->title, 0, 200) }}</a></b>
								<span class="text-muted font_9 fw-bold  text-uppercase">
									<i class="bi bi-calendar me-1 col_orange"></i> {{date('d M Y', strtotime($val->news_date))}}
									<i class="bi bi-eye me-1 col_orange ms-2"></i> {{ isset($val->view_count) ? $val->view_count : 0 }}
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
								<a href="#"><img src="{{ asset('assets/ui/image/6.jpg') }}" class="img-fluid" alt="abc"></a>
							</div>
							<div class="trend_2_in2 position-absolute top-0 p-1">
								<b class="d-inline-block bg_orange text-white p-1 px-2 font_11 text-uppercase rounded-1">Sport</b>
							</div>
						</div>
						<div class="trend_2_inner_last mt-3">
							<b class="d-block  mb-1 font_13"><a href="#">Mauris volutpat enim quis pulv gont congue.</a></b>
							<span class="text-muted font_9 fw-bold  text-uppercase">
								<i class="bi bi-calendar me-1 col_orange"></i> Aug 15, 2016
								<i class="bi bi-heart me-1 col_orange ms-2"></i> 12
							</span>
						</div>
					</div>
				</div>
			@endif

			

		</div>
	</div>
	<!-- RIGHT COLUMN END -->
