<!doctype html>
<html lang="en">
   <head>
      <meta charset="utf-8">
      <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
      <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/css/bootstrap.min.css">
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/css/all.min.css"/>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
      <link rel="stylesheet" href="<?php echo url('/'); ?>/resources/assets/css/style.css">
      <link rel="stylesheet" href="https://cdn.jsdelivr.net/jquery.slick/1.4.1/slick.css">
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<style>
	@media print {
    .d-none {
        display: none;
    }
}
</style>
   </head>
   <body>
	   
   <header class="sticky">
		<div class="container">
			<div class="row">
				<div class="col-md-6">
					<div class="right-logout-btn">
						@if(Auth::check() &&    (auth()->user()->is_admin) > 0)
							<a class="nav-link" href="<?php  echo url('/home'); ?>">Content Portal</a>
						@endif
										{{-- <a class="button-1" href="{{ route('logout') }}" >{{ __('Logout') }}</a> --}}
						{{-- <a class="button-1" href="{{ route('logout') }}"
		  onclick="event.preventDefault();
						 document.getElementById('logout-form').submit();">
			{{ __('Logout') }}
		</a> --}}
		@if(isset($show_logout) && $show_logout)
		 <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
		      @csrf
			  <button type=submit>Logout</button>
		</form>
		@endif
					</div>
				</div>
			</div>
		</div>
	</header> 
<div class="container cstm-lay">
{{-- @include('partials._loader') --}}

 <div class="row">
                <div class="col-md-12">
                        <div class="cstm-c">
    @yield('content')
    </div>
    </div>
    </div>
</div>
   {{-- <footer>
		<div class="container">
			<div class="row">
				<div class="col-md-6">
					<div class="left-footer-logo-main">			
							<img src="https://d3dqzy9ky05fbv.cloudfront.net/wp-content/themes/pctel/img/pctel-logo-white.svg" alt="">						
					</div>
				</div>
				
			</div>
		</div>
	  </footer> --}}
<script>
	window.addEventListener('load', function() {
		$(".loader").hide();
    });
	
	$(window).on('beforeunload', function(){
      $(".loader").show();
	});
</script>
</body>
</html>
