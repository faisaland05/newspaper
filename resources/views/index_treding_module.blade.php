
<section id="trend" class="pt-5 pb-5 bg_light">
   	<div class="container-xl">
		<div class="row trend_1 mb-4">
			<div class="col-md-12">
				<b class="d-inline-block p-1 px-3 text-uppercase font_14 text-white bg-warning">শীর্ষ খবর</b>
			</div>
		</div>
	 	<div class="row row-cols-1 row-cols-sm-2 row-cols-md-4">
			@if ($top_first_8->count() > 0)
				@foreach ($top_first_8 as $val)
					<div class="col mb-3">
						<div class="trend_2_inner">
							<div class="trend_2_in position-relative">
								<div class="trend_2_in1">
									<a href="{{ route('news', $val->id) }}"><img src="{{asset('storage/news/'.$val->newsImage[0]->file_name )}}" class="img-fluid" alt="abc" style="height:170px; object-fit: cover;"></a>
								</div>
								<div class="trend_2_in2 position-absolute top-0 p-2">
									<b class="d-inline-block bg_orange text-white p-1 px-3 font_11 text-uppercase rounded-1">{{ $val->category >0 ? newsCategory($val->category) : $val->category }}</b>
								</div>
							</div>
							<div class="trend_2_inner_last mt-3">
								<b class="d-block  mb-1" style="height: 70px;" >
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
			@else
				<div class="col">
					<div class="trend_2_inner">
						<div class="trend_2_in position-relative">
							<div class="trend_2_in1">
								<a href="#"><img src="{{ asset('assets/ui/image/5.jpg') }}" class="img-fluid" alt="abc"></a>
							</div>
							<div class="trend_2_in2 position-absolute top-0 p-2">
								<b class="d-inline-block bg_orange text-white p-1 px-3 font_11 text-uppercase rounded-1">Business</b>
							</div>
						</div>
						<div class="trend_2_inner_last mt-3">
							<b class="d-block  mb-1"><a href="#">Incididunt ut labore et dolore magna aliqua Ut enim</a></b>
							<span class="text-muted font_11 fw-bold  text-uppercase">
								<i class="bi bi-calendar me-1 col_orange"></i> Aug 13, 2016
								<i class="bi bi-heart me-1 col_orange ms-2"></i> 22
							</span>
						</div>
					</div>
				</div>
			@endif
		</div>
   </div>
 </section>