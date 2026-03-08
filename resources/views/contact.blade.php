@extends('layouts.app')
@section('content')

<section id="center" class="contact pt-5 pb-5">
   <div class="container-xl">
     <div class="contact_1 row p-4 px-3  border_light  mx-0">
    <div class="col-md-6">
	 <div class="contact_1l bg_light p-4  rounded-3">
	   <div class="contact_1li row">
	    <div class="col-md-3">
		 <div class="contact_1lil">
		  <span class="d-inline-block p-3 border_light rounded-circle"><i class="bi bi-telephone fs-2 bg-white text-center rounded-circle border_light col_orange d-inline-block"></i></span>
		 </div>
		</div>
		<div class="col-md-9">
		 <div class="contact_1lir mt-3">
		  <h6 class="col_orange">Phone No.</h6>
		  <h4 class="mb-0 mt-3"><a href="#">+(000) 345 67 89</a></h4>
		 </div>
		</div>
	   </div><hr>
	   <div class="contact_1li row">
	    <div class="col-md-3">
		 <div class="contact_1lil">
		  <span class="d-inline-block p-3 border_light rounded-circle"><i class="bi bi-envelope fs-2 bg-white text-center rounded-circle border_light col_orange d-inline-block"></i></span>
		 </div>
		</div>
		<div class="col-md-9">
		 <div class="contact_1lir mt-3">
		  <h6 class="col_orange">Email Address.</h6>
		  <h4 class="mb-0 mt-3"><a href="#">info@gmail.com</a></h4>
		 </div>
		</div>
	   </div><hr>
	   <div class="contact_1li row">
	    <div class="col-md-3">
		 <div class="contact_1lil">
		  <span class="d-inline-block p-3 border_light rounded-circle"><i class="bi bi-geo-alt fs-2 bg-white text-center rounded-circle border_light col_orange d-inline-block"></i></span>
		 </div>
		</div>
		<div class="col-md-9">
		 <div class="contact_1lir mt-3">
		  <h6 class="col_orange">Office Address.</h6>
		  <h4 class="mb-0 mt-3">Porta, Semper, USA</h4>
		 </div>
		</div>
	   </div>
	 </div>
	</div>
	<div class="col-md-6">
	 <div class="contact_1r">
	  <h3 class="mb-4">Get in Touch <span class="col_orange">With Us</span></h3>
	  <input class="form-control" placeholder="Name" type="text">
	  <input class="form-control  mt-3" placeholder="Email" type="text">
	  <input class="form-control mt-3" placeholder="Subject" type="text">
	  <textarea placeholder="Message" class="form_text form-control mt-3"></textarea>
	  <h6 class="mb-0 mt-4 text-center"><a class="button pt-4 pb-4 d-block" href="#">Send Message </a></h6>
	 </div>
	</div>
   </div>
   <div class="row contact_2 mt-4">
    <div class="col-md-12">
	  <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d114964.53925916665!2d-80.29949920266738!3d25.782390733064336!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x88d9b0a20ec8c111%3A0xff96f271ddad4f65!2sMiami%2C+FL%2C+USA!5e0!3m2!1sen!2sin!4v1530774403788" height="450" style="border:0; width:100%;" allowfullscreen=""></iframe>
	</div>
   </div>
   </div>
</section>
@endsection