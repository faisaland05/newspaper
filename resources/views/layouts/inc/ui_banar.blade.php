@php
	$compnyname_apart = array();
	if($company->company_name){
		$compnyname_apart = explode(' ',$company->company_name);
	}
@endphp
<section id="top_head" class="pt-3 pb-3">
   <div class="container-xl">
     <div class="row row-cols-1 row-cols-md-3">
	    <div class="col">
		 <div class="top_head_left mt-2">
		   <div class="input-group bg_light p-1 border_light">
			<input type="text" class="form-control bg-transparent border-0 font_14" placeholder="Email">
			<span class="input-group-btn">
				<button class="btn btn-primary bg_orange border-0 rounded-0 p-2 px-3 font_14" type="button">
					Subscribe </button>
			</span>
		</div>
		 </div>
		</div>
		<div class="col">
		 <div class="top_head_center text-center">
		   <b class="text-uppercase fs-2 lh-1">
			<a href="{{ route('home') }}">
				<i class="bi bi-newspaper me-1 col_orange"></i>
				{{ $compnyname_apart[0] ?? 'News'}}<span class="col_orange">{{ $compnyname_apart[1] ?? 'Paper'}}</span>
				<span class="font_11 text-muted d-block mt-1">{{$company->company_slogan??''	}}</span>
			</a>
		   </b>
		 </div>
		</div>
		<div class="col">
		 <div class="top_head_right mt-4 text-end">
		   <ul class="mb-0 font_13">
	   <li class="d-inline-block"> <i class="bi bi-geo-alt me-1 col_orange"></i> {{ $company->address ?? '250 Main Street, 2nd Floor, USA'}} </li>
	 <li class="d-inline-block ms-3">  <a  href="#"><i class="bi bi-telephone me-1 col_orange"></i> {{ $company->phone ?? '+88 xxxx xxxx'}}</a></li>
	</ul>
		 </div>
		</div>
	 </div>
   </div>
 </section>