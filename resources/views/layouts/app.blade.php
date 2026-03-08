<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>{{ config('app.name', 'News Paper') }}</title>

	<!-- ============= -->  
    <title>@yield('meta_title', config('app.name'))</title>
    <meta name="description" content="@yield('meta_description', 'আপনার বিশ্বস্ত নিউজ পোর্টাল')">
    <meta name="keywords" content="@yield('meta_keywords', 'নিউজ, খবর, বাংলাদেশ, রাজনীতি, অর্থনীতি, খেলা')">
	<!-- ============= -->

	<link href="{{ asset('assets/ui/css/bootstrap.min.css') }}" rel="stylesheet" >
	<link href="{{ asset('assets/ui/css/global.css') }}" rel="stylesheet">
	<link href="{{ asset('assets/ui/css/index.css') }}" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
	<link href="https://fonts.googleapis.com/css2?family=Faculty+Glyphic&display=swap" rel="stylesheet">
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

	<style>
		.breaking-news-wrapper {
			overflow: hidden;
			white-space: nowrap;
			position: relative;
		}

		.breaking-news {
			display: inline-block;
			padding-left: 100%;
			animation: scrollNews 20s linear infinite;
		}

		.breaking-news span {
			display: inline-block;
		}

		@keyframes scrollNews {
			0% {
				transform: translateX(0%);
			}
			100% {
				transform: translateX(-100%);
			}
		}

		.breaking-news-wrapper:hover .breaking-news {
			animation-play-state: paused;
		}
	</style>
</head>
<body>

	@include('layouts.inc.ui_top_bar')
	
	@include('layouts.inc.ui_banar')
	
    @include('layouts.inc.ui_top_menubar')
	
	<!-- ========== -->
 	@yield('content')

	@include('layouts.inc.ui_footer')

	<!-- Video Modal -->
	<div class="modal fade" id="templateVideoModal" tabindex="-1" aria-labelledby="videoModalLabel" aria-hidden="true">
		<div class="modal-dialog modal-lg modal-dialog-centered">
			<div class="modal-content">
				<div class="modal-header">
					<h2 class="modal-title" id="videoModalLabel">  Video</h2>
					<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
				</div>
				<div class="modal-body">
					<!-- YouTube Embed -->
					<div class="ratio ratio-16x9">
						<iframe id="youtubeVideo" src="" title="YouTube video player" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope" loading="lazy" allowfullscreen></iframe>
					</div>
				</div>
			</div>
		</div>
	</div>		

	
		
	<script src="{{ asset('assets/ui/js/bootstrap.bundle.min.js') }}"></script>
	<script src="{{ asset('assets/ui/js/theme.min.js') }}"></script>
	<script src="{{ asset('assets/ui/js/youtube-player.js') }}"></script>
	
	<!-- JavaScript to pause the video when modal is closed -->
	<!-- <script>
		var templateVideoModal = document.getElementById('templateVideoModal');
		templateVideoModal.addEventListener('hide.bs.modal', function () {
			var iframe = document.getElementById('youtubeVideo');
			iframe.src = ''; 
		});
		
		templateVideoModal.addEventListener('show.bs.modal', function () {
			var iframe = document.getElementById('youtubeVideo');
			iframe.src = 'https://www.youtube.com/watch?v=t99Z5ym-nJY&list=RDt99Z5ym-nJY&start_radio=1'; 
		});
	</script> -->


	<script>
		var templateVideoModal = document.getElementById('templateVideoModal');

		templateVideoModal.addEventListener('show.bs.modal', function (event) {
			var button = event.relatedTarget; // যে বাটনে ক্লিক করা হয়েছে
			var videoId = button.getAttribute('data-video');
			
			var iframe = document.getElementById('youtubeVideo');
			iframe.src = "https://www.youtube.com/embed/" + videoId + "?autoplay=1";
		});

		templateVideoModal.addEventListener('hide.bs.modal', function () {
			var iframe = document.getElementById('youtubeVideo');
			iframe.src = "";
		});
	</script>
</body>
</html>