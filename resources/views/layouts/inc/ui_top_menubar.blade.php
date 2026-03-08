
@php
	$CRouteArra = explode('.',Route::currentRouteName());
	$currentRoute = ($CRouteArra) ? $CRouteArra[0] : '';
@endphp
<section id="header">
 	<nav class="navbar navbar-expand-lg navbar-light w-100 border-bottom bg_orange">
      	<div class="container-xl">


			<a class="d-flex" href="{{ route('home') }}">
				<b class="fs-3  d-block logo hide text-white"> <i class="bi bi-newspaper me-1 align-middle"></i>{{$company->company_name}}</b>
			</a>
			<button class="navbar-toggler offcanvas-nav-btn  ms-auto me-3" type="button">
				<img src="{{ asset('assets/ui/image/icons-svg/list.svg') }}" width="40" height="40" alt="Open TemplateOnweb website menu"/>
			</button>
			<div class="offcanvas offcanvas-start offcanvas-nav" style="width: 20rem">
				<div class="offcanvas-header shadow">
					<a class="d-flex" href="{{ route('home') }}">
						<b class="fs-3  d-block logo hide text-white"> <i class="bi bi-newspaper me-1 align-middle"></i> {{$company->company_name}}</b>
					</a>
					<img src="{{ asset('assets/ui/image/icons-svg/x.svg') }}" width="40" height="40" class="ms-auto" data-bs-dismiss="offcanvas" aria-label="Close" alt="Close TemplateOnweb website menu"/>
				</div>
				<div class="offcanvas-body pt-0 align-items-center">
					<ul class="navbar-nav align-items-lg-center">
						<li class="nav-item"> 
							<a class="nav-link dropdown-toggle fs-3 px-3 p-2"  href="{{ route('home') }}" title="Visit home page">
								<i class="bi bi-house"></i>
							</a>
						</li>
						@foreach (newsCategory() as $cke => $catVal)
							<li class="nav-item"> 
								<a class="nav-link dropdown-toggle p-3 {{ ($currentRoute == routename($catVal))?'active':''}}" href="{{ route( routename($catVal) ) }}" title="Visit home page">
									{{$catVal}}
								</a>
							</li>
						@endforeach
					</ul>

					<!-- SEARCH -->
					<ul class="navbar-nav align-items-lg-center ms-auto">
						<li class="nav-item dropdown drop_border">
							<a class="nav-link dropdown-toggle border-0 bg_orange_dark" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
								<i class="bi bi-search"></i>
							</a>
							<ul class="dropdown-menu drop_1 drop_search shadow p-3" aria-labelledby="navbarDropdown">
								<li>
									<div class="input-group">
										<input type="text" class="form-control" placeholder="Search Here">
										<span class="input-group-btn">
											<button class="btn btn-primary bg_orange rounded-0 p-2 px-3 border-0" type="button">
												<i class="bi bi-search"></i> 
											</button>
										</span>
									</div>
								</li>
							</ul>          
						</li>
					</ul>
				</div>
			</div>


      	</div>
   	</nav>
 </section>