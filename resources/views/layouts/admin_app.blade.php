<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Laravel') }}</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.10.1/styles/overlayscrollbars.min.css"
      integrity="sha256-tZHrRjVqNSRyWg2wbppGnT833E/Ys0DHWGwT04GiqQg=" crossorigin="anonymous"/>

    <link rel="stylesheet" href="{{ asset('assets/css/adminlte.min.css') }}">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
      integrity="sha256-9kPW/n5nn53j4WMRYAxe9c1rCY96Oogo/MKSVdKzPmI=" crossorigin="anonymous" />
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    
    @stack('style')
</head>
<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
  <div class="app-wrapper">       
    @include('layouts.inc.admin_top_navbar')
    
    <!--begin::Sidebar-->
    @include('layouts.inc.admin_side_nav')
    <!--end::Sidebar-->
    
    {{-- MAIN BODY --}}
    <main class="app-main">
      <div class="app-content">
        <div class="container-fluid mt-2">
          @yield('searchbar')
          @include('layouts.inc.admin_top_message')
          
          <!--begin::Row-->
          @yield('content')
          <!--end::Row-->
        </div>
      </div>
    </main>
      
    {{-- FOOTER --}}
    <footer class="app-footer">
      <div class="float-end d-none d-sm-inline">contact us</div>
      <strong>
        Copyright &copy; 2025-{{date('Y')}}&nbsp;
        <a href="" class="text-decoration-none">GERP</a>.
      </strong>
      All rights reserved.
    </footer>
    </div>

    <script src="{{ asset('assets/js/adminlte.min.js') }}"></script>
    <script src="{{ asset('assets/lib/jquery/jquery.min.js') }} "></script>
    <script src="{{ asset('assets/js/my_js.js') }}"></script>

    {{-- <script
      src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.10.1/browser/overlayscrollbars.browser.es6.min.js"
      integrity="sha256-dghWARbRe2eLlIJ56wNB+b760ywulqK3DzZYEpsg2fQ="
      crossorigin="anonymous"
    ></script> --}}
    
    {{-- NAV NOTIFICATION POPPER --}}
    <script 
      src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
      integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r"
      crossorigin="anonymous"
    ></script>
    
    {{-- BOOTSTRAP --}}
    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js"
      integrity="sha384-0pUGZvbkm6XF6gxjEnlmuGrJXVbNuzT9qBBavbLwCsOGabYfZo0T0to5eqruptLy"
      crossorigin="anonymous"
    ></script>

    {{-- ALERT & CONFIRMATIONS --}}
    <script src="{{ asset('assets/lib/sweetalert2.js') }}"></script>
    <script>
      $('.btndelete').click(function(e){
        e.preventDefault();

        var form = $(this).parents('form');

        Swal.fire({
            title: "Are you sure?",
            text: "You won't be able to revert this!",
            icon: "danger",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Yes, delete it!"
          }).then((result) => {
            if (result.isConfirmed) {
              form.submit();
            }
        });        
      });


      $('.btnActive').click(function(){
        Swal.fire({
          title: "Are you sure?",
          text: "This row will be deactivated !",
          icon: "warning",
          showCancelButton: true,
          confirmButtonColor: "#3085d6",
          cancelButtonColor: "#d33",
          confirmButtonText: "Yes, delete it!"
          
        }).then((result) => {
          if (result.isConfirmed) {
            Swal.fire({
              title: "Deleted!",
              text: "Your file has been Deleted.",
              icon: "success"
            });
          }
        });
      });
      
      $('.btnDeactive').click(function(){
        Swal.fire({
          title: "Are you sure?",
          text: "This row will be Activated !",
          icon: "warning",
          showCancelButton: true,
          confirmButtonColor: "#3085d6",
          cancelButtonColor: "#d33",
          confirmButtonText: "Yes, delete it!"
          
        }).then((result) => {
          if (result.isConfirmed) {
            Swal.fire({
              title: "Deleted!",
              text: "Your file has been deleted.",
              icon: "success"
            });
          }
        });
      });


      function searchToggle(){
        $('#searchbar_holder').slideToggle();
      }
    </script>
    @stack('scripts')
</body>
</html>
