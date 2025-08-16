<!doctype html>
<html class="no-js" lang="en">
    <head>
        <base href="{{url('/')}}"/>
        <title>Varngard Capitals</title>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width,initial-scale=0.5" />
        <meta name="robots" content="index, follow">
        <meta name="apple-mobile-web-app-title" content="{{$set->site_name}}"/>
        <meta name="application-name" content="{{$set->site_name}}"/>
        <meta name="msapplication-TileColor" content="#ffffff"/>
        <meta name="description" content="{{$set->site_desc}}" />


	<!-- GOOGLE FONTS -->
		<link href="https://fonts.googleapis.com/css2?family=Rubik:wght@300;400;500;700&display=swap" rel="stylesheet">

		<!-- BOOTSTRAP CSS -->
		<link href="{{url('/')}}/asset/HTML/css/bootstrap.min.css" rel="stylesheet">

		<!-- FONT ICONS -->
		<link href="{{url('/')}}/asset/HTML/css/flaticon.css" rel="stylesheet">

		<!-- PLUGINS STYLESHEET -->
		<link href="{{url('/')}}/asset/HTML/css/menu.css" rel="stylesheet">
		<link id="effect" href="{{url('/')}}/asset/HTML/css/dropdown-effects/fade-down.css" media="all" rel="stylesheet">
		<link href="{{url('/')}}/asset/HTML/css/magnific-popup.css" rel="stylesheet">
		<link href="{{url('/')}}/asset/HTML/css/owl.carousel.min.css" rel="stylesheet">
		<link href="{{url('/')}}/asset/HTML/css/owl.theme.default.min.css" rel="stylesheet">

		<!-- ON SCROLL ANIMATION -->
		<link href="{{url('/')}}/asset/HTML/css/animate.css" rel="stylesheet">

		<!-- TEMPLATE CSS -->
		<link href="{{url('/')}}/asset/HTML/css/style.css" rel="stylesheet">

		<!-- RESPONSIVE CSS -->
		<link href="{{url('/')}}/asset/HTML/css/responsive.css" rel="stylesheet">

<!--RIP AND TEAR TILL IT IS DONE -->

        <link rel="shortcut icon" href="{{url('/')}}/asset/{{ $logo->image_link }}" />
        <link rel="apple-touch-icon" href="{{url('/')}}/asset/{{ $logo->image_link }}" />
        <link rel="apple-touch-icon" sizes="72x72" href="{{url('/')}}/asset/{{ $logo->image_link }}" />
        <link rel="apple-touch-icon" sizes="114x114" href="{{url('/')}}/asset/{{ $logo->image_link }}" />
        <link rel="stylesheet" type="text/css" href="https://fonts.googleapis.com/css?family=Ubuntu:400,500,600,700&display=swap">
        <link rel="stylesheet" type="text/css" href="{{url('/')}}/asset/vendor/fontawesome/css/all.min.css">
        <link rel="stylesheet" type="text/css" href="{{url('/')}}/asset/vendor/swiper/css/swiper.min.css">
        <link rel="stylesheet" type="text/css" href="{{url('/')}}/asset/vendor/wow/css/animate.css">
        <link rel="stylesheet" type="text/css" href="{{url('/')}}/asset/vendor/magnific-popup/css/magnific-popup.css">
        <link rel="stylesheet" type="text/css" href="{{url('/')}}/asset/vendor/components-elegant-icons/css/elegant-icons.min.css">
        <!-- Site Stylesheet -->
        <link rel="stylesheet" href="{{url('/')}}/asset/css/color-1.css" type="text/css">
        <link rel="stylesheet" href="{{url('/')}}/asset/global_assets/css/icons/fontawesome/styles.min.css" />
        <link rel="stylesheet" href="{{url('/')}}/asset/css/app.css" type="text/css">
        <link rel="stylesheet" href="{{url('/')}}/asset/css/sweetalert.css" type="text/css">
        <!--Donald's stuff-->
        <link rel="stylesheet" href="{{url('/')}}/asset/assets/fonts/flaticon.css" type="text/css">
         <link rel="stylesheet" href="{{url('/')}}/asset/assets/css/owl.carousel.min.css" type="text/css">
         @yield('css')
		<script src="{{url('/')}}/asset/HTML/js/jquery-3.6.0.min.js"></script>
     <script src="{{url('/')}}/asset/assets/js/jquery-migrate-3.0.1.js"></script>
    </head>
<!-- header begin-->
<body data-style="default">
    <style>
        #jvlabelWrap{
        right: 170px !important;
}
.btn-violet-red, .scroll .btn-violet-red, .white-color .btn-violet-red, .violet-red-hover:hover, .scroll .violet-red-hover:hover, .white-color .violet-red-hover:hover {
    color: #fff!important;
    background-color: #1d2330 !important;
    border-color: #c73e9b!important;
}
.btn-skyblue, .scroll .btn-skyblue, .white-color .btn-skyblue, .skyblue-hover:hover, .scroll .skyblue-hover:hover, .white-color .skyblue-hover:hover {
    color: #fff!important;
    background-color: #1d2330;
    border-color: yellow!important;
}
    </style>


    <div id="google_translate_element" style=" position: fixed; z-index: 8888; top: 20%; background-color: white; left:15px"></div>

    <script type="text/javascript" src="https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit">
    </script>

    <script type="text/javascript">
        function googleTranslateElementInit() {
            new google.translate.TranslateElement(
                {pageLanguage: 'en'},
                'google_translate_element'
            );
        }
    </script>





    <!--<div style="position: fixed; z-index: 999; top: 20%; right: 0px" id="ytWidget"></div><script src="https://translate.yandex.net/website-widget/v1/widget.js?widgetId=ytWidget&pageLang=en&widgetTheme=light&autoMode=false" type="text/javascript"></script>-->

		<!-- PRELOADER SPINNER
		============================================= -->
		<div id="loading">
			<div id="loading-center">
				<div id="loading-center-absolute">
					<div class="object" id="object_one"></div>
					<div class="object" id="object_two"></div>
					<div class="object" id="object_three"></div>
					<div class="object" id="object_four"></div>
				</div>
			</div>
		</div>


    <div id="page" class="page">


        <!-- HEADER
			============================================= -->
			<header id="header" class="header tra-menu navbar-light">
				<div class="header-wrapper">


					<!-- MOBILE HEADER -->
				    <div class="wsmobileheader clearfix">
				    	<span class="smllogo"><img style="max-width: 200px; min-width: 150px; max-height: unset" src="{{url('/')}}/asset/{{$logo->image_link}}" alt="mobile-logo"/></span>
				    	<a id="wsnavtoggle" class="wsanimated-arrow"><span></span></a>
				 	</div>


				 	<!-- NAVIGATION MENU -->
				  	<div class="wsmainfull menu clearfix">
	    				<div class="wsmainwp clearfix">


	    					<!-- HEADER LOGO -->
	    					<div class="desktoplogo"><a href="#hero-9" class="logo-black"><img style="max-width: 200px; min-width: 150px; max-height: unset" src="{{url('/')}}/asset/{{$logo->image_link}}" alt="header-logo"></a></div>
	    					<div class="desktoplogo"><a href="#hero-9" class="logo-white"><img style="max-width: 200px; min-width: 150px; max-height: unset" src="{{url('/')}}/asset/{{$logo->image_link}}" alt="header-logo"></a></div>


	    					<!-- MAIN MENU -->
	      					<nav class="wsmenu clearfix">
	      					    <div class="overlapblackbg"></div>
	        					<ul class="wsmenu-list nav-skyblue-hover">

							    	<li class="nl-simple" aria-haspopup="true"><a href="{{route('plans')}}">Packages</a></li>

	        						<!-- DROPDOWN MENU -->
						          	<li aria-haspopup="true"><a href="#">Help <span class="wsarrow"></span></a>
	            						<ul class="sub-menu">
	            							<li aria-haspopup="true"><a href="{{route('faq')}}">FAQs</a></li>
	            							<!--<li aria-haspopup="true"><a href="{{route('blog')}}">Supporting articles</a></li>-->
	            							<li aria-haspopup="true"><a href="{{route('terms')}}">Terms & Conditions</a></li>
	            							<li aria-haspopup="true"><a href="{{route('privacy')}}">Privacy policy</a></li>
	            							<li aria-haspopup="true"><a href="{{route('contact')}}">Contact us</a></li>
						           		</ul>
								    </li>


							    	<!-- DROPDOWN MENU -->
                                    <li aria-haspopup="true"><a href="#">More <span class="wsarrow"></span></a>
	            						<ul class="sub-menu">
	            							 @foreach($pages as $vpages)
	            							     @if(!empty($vpages))
	            							<li aria-haspopup="true"><a href="{{url('/')}}/page/{{$vpages->id}}">{{$vpages->title}}</a></li>
    	            							  @endif
    	            						  @endforeach
						           		</ul>
								    </li>


						          	<!-- SIMPLE NAVIGATION LINK -->
							    	<li class="nl-simple" aria-haspopup="true"><a href="{{route('about')}}">About us</a></li>


						          	<!-- SIMPLE NAVIGATION LINK -->
							    	<li class="nl-simple" aria-haspopup="true"><a href="{{route('login')}}">Login</a></li>


							    	<!-- SIMPLE NAVIGATION LINK -->
							    	<li class="nl-simple" aria-haspopup="true"><a href="{{route('register')}}">Register</a></li>


								    <!-- HEADER BUTTON -->
								    <li class="nl-simple" aria-haspopup="true">
								    	<a href="{{route('register')}}" class="btn btn-skyblue tra-skyblue-hover last-link">Let's Started</a>
								    </li>
	        					</ul>
	        				</nav>	<!-- END MAIN MENU -->


	    				</div>
	    			</div>	<!-- END NAVIGATION MENU -->


				</div>     <!-- End header-wrapper -->
			</header>	<!-- END HEADER -->









@yield('content')





			<!-- FOOTER-4
			============================================= -->
			<footer id="footer-4" class="footer division">
				<div class="container">


					<!-- FOOTER CONTENT -->
					<div class="row">


						<!-- FOOTER INFO -->
						<div class="col-lg-3">
							<div class="footer-info mb-2">
								<img style="max-width: 200px; min-width: 150px; max-height: unset" class="footer-logo" src="{{url('/')}}/asset/{{$logo->image_link}}" alt="footer-logo">
							</div>
							 <p>Varngard Capitals delivers a secure, intuitive platform with powerful tools for smarter investing.

Let me know if you want it even shorter or tailored for a specific section like a hero banner or app intro.</p>
						</div>


						<!-- FOOTER LINKS -->
						<div class="col-sm-6 col-md-3 col-lg-2 col-lg-2 col-xl-2 offset-xl-1">
							<div class="footer-links mb-40">

								<!-- Title -->
								<h6 class="h6-xl">Navigation</h6>

								<!-- Footer Links -->
								<ul class="foo-links text-secondary clearfix">
									<li><p class="p-md"><a href="{{route('about')}}">About Us</a></p></li>
									<li><p class="p-md"><a href="{{route('contact')}}">Contact</a></p></li>
									<li><p class="p-md"><a href="{{route('terms')}}">Terms & conditions</a></p></li>
									<li><p class="p-md"><a href="{{route('privacy')}}">Privacy policy</a></p></li>
								</ul>

							</div>
						</div>


						<!-- FOOTER LINKS -->
						<div class="col-sm-6 col-md-3 col-lg-2">
							<div class="footer-links mb-40">

								<!-- Title -->
								<h6 class="h6-xl">Information</h6>

								<!-- Footer List -->
								<ul class="foo-links text-secondary clearfix">
									<li><p class="p-md"><a href="{{url('/')}}/#services">Services</a></p></li>
									<li><p class="p-md"><a href="{{url('/')}}/about/#subscribe">Newsletter</a></p></li>
									<li><p class="p-md"><a href="{{url('/')}}/about/#review">Review</a></p></li>
									@if(count($faq)>0)
									<li><p class="p-md"><a href="{{route('faq')}}">FAQs</a></p></li>
									 @endif
								</ul>

							</div>
						</div>


						<!-- FOOTER LINKS -->
						<div class="col-sm-6 col-md-3 col-lg-2">
							<div class="footer-links mb-40">

								<!-- Title -->
								<h6 class="h6-xl">More</h6>

								<!-- Footer List -->
								<ul class="foo-links text-secondary clearfix">
												 @foreach($pages as $vpages)
                            @if(!empty($vpages))
									<li><p class="p-md"><a href="{{url('/')}}/page/{{$vpages->id}}">{{$vpages->title}}</a></p></li>
									@endif
                        @endforeach
								</ul>

							</div>
						</div>


						<!-- FOOTER LINKS -->
						<div class="col-sm-6 col-md-3 col-lg-3 col-xl-2">
							<div class="footer-links mb-40">

								<!-- Title -->
								<h6 class="h6-xl">Connect With Us</h6>

								<!-- Social Links -->
								<ul class="footer-socials text-secondary ico-25 text-center clearfix">
									<li><a href="#"><span class="flaticon-facebook"></span></a></li>
									<li><a href="#"><span class="flaticon-twitter"></span></a></li>
									<li><a href="#"><span class="flaticon-github"></span></a></li>
									<li><a href="#"><span class="flaticon-youtube"></span></a></li>
								</ul>

							</div>
						</div>


					</div>	<!-- END FOOTER CONTENT -->


					<hr>


					<!-- BOTTOM FOOTER -->
					<div class="bottom-footer">
						<div class="row row-cols-1 row-cols-md-2 d-flex align-items-center">


							<!-- FOOTER COPYRIGHT -->
							<div class="col">
								<div class="footer-copyright">
									<p> Varngard Capitals &copy; 2022. All Rights Reserved. </p>
								</div>
							</div>





						</div>  <!-- End row -->
					</div>	<!-- BOTTOM FOOTER -->


				</div>
			</footer>	<!-- FOOTER-4 -->










</div>


<script src="//code.jivosite.com/widget/LPRbIwd0CN" async></script>


<!-- GetButton.io widget -->
<script type="text/javascript">
    (function () {
        var options = {
            whatsapp: "+1 360 362 5656", // WhatsApp number
            call_to_action: "Message us", // Call to action
            position: "left", // Position may be 'right' or 'left'
        };
        var proto = document.location.protocol, host = "getbutton.io", url = proto + "//static." + host;
        var s = document.createElement('script'); s.type = 'text/javascript'; s.async = true; s.src = url + '/widget-send-button/js/init.js';
        s.onload = function () { WhWidgetSendButton.init(host, proto, options); };
        var x = document.getElementsByTagName('script')[0]; x.parentNode.insertBefore(s, x);
    })();

    // var t = document.getElementsByClassName('wh-widget-button-icon').style.transform = "scale(2)";
</script>
<!-- /GetButton.io widget -->

<!-- GetButton.io widget -->
<script type="text/javascript">
    (function () {
        var options = {
            telegram: "+1 820 304 8602", // Telegram bot username
            call_to_action: "Message us", // Call to action
            position: "left", // Position may be 'right' or 'left'
			 position: "left", // Position may be 'right' or 'left'
                shift_vertical: 100,
                shift_horizontal: 20,
        };
        var proto = document.location.protocol, host = "getbutton.io", url = proto + "//static." + host;
        var s = document.createElement('script'); s.type = 'text/javascript'; s.async = true; s.src = url + '/widget-send-button/js/init.js';
        s.onload = function () { WhWidgetSendButton.init(host, proto, options); };
        var x = document.getElementsByTagName('script')[0]; x.parentNode.insertBefore(s, x);
    })();
</script>
<!-- /GetButton.io widget -->

        <!-- end footer -->

<!--RIP AND TEAR -->

	<!-- EXTERNAL SCRIPTS
		============================================= -->
		<script src="{{url('/')}}/asset/HTML/js/bootstrap.min.js"></script>
		<script src="{{url('/')}}/asset/HTML/js/modernizr.custom.js"></script>
		<script src="{{url('/')}}/asset/HTML/js/jquery.easing.js"></script>
		<script src="{{url('/')}}/asset/HTML/js/jquery.appear.js"></script>
		<script src="{{url('/')}}/asset/HTML/js/jquery.scrollto.js"></script>
		<script src="{{url('/')}}/asset/HTML/js/menu.js"></script>
		<script src="{{url('/')}}/asset/HTML/js/owl.carousel.min.js"></script>
		<script src="{{url('/')}}/asset/HTML/js/jquery.magnific-popup.min.js"></script>
		<script src="{{url('/')}}/asset/HTML/js/quick-form.js"></script>
		<script src="{{url('/')}}/asset/HTML/js/request-form.js"></script>
		<script src="{{url('/')}}/asset/HTML/js/jquery.validate.min.js"></script>
		<script src="{{url('/')}}/asset/HTML/js/jquery.ajaxchimp.min.js"></script>
		<script src="{{url('/')}}/asset/HTML/js/wow.js"></script>

		<!-- Custom Script -->
		<script src="{{url('/')}}/asset/HTML/js/custom.js"></script>

<!--RIP AND TEAR UNTILL IT IS DONE !!!!!!!!!!!!!!!!! -->

    <!-- Dependency Scripts -->
    <script src="{{url('/')}}/asset/vendor/popper.js/popper.min.js"></script>
    <!--<script src="{{url('/')}}/asset/vendor/jquery/jquery.min.js"></script>-->
    <!--Donald's stuff-->
     <!--<script src="{{url('/')}}/asset/assets/js/jquery-migrate-3.0.1.js"></script>-->
      <script src="{{url('/')}}/asset/assets/js/owl.carousel.js"></script>
      <script src="{{url('/')}}/asset/assets/js/jquery.counterup.min.js"></script>
    <script src="{{url('/')}}/asset/assets/js/waypoints.min.js"></script>
     <script src="{{url('/')}}/asset/assets/js/main.js"></script>

    <!--<script src="{{url('/')}}/asset/js/particles.js"></script>-->
    <!--<script src="{{url('/')}}/asset/vendor/bootstrap/js/bootstrap.min.js"></script>-->
    <script src="{{url('/')}}/asset/vendor/swiper/js/swiper.min.js"></script>
    <script src="{{url('/')}}/asset/vendor/jquery.appear/jquery.appear.js"></script>
    <script src="{{url('/')}}/asset/vendor/wow/js/wow.min.js"></script>
    <script src="{{url('/')}}/asset/vendor/countUp.js/countUp.min.js"></script>
    <script src="{{url('/')}}/asset/vendor/isotope-layout/isotope.pkgd.min.js"></script>
    <script src="{{url('/')}}/asset/vendor/imagesloaded/imagesloaded.pkgd.min.js"></script>
    <script src="{{url('/')}}/asset/vendor/jquery.parallax-scroll/js/jquery.parallax-scroll.js"></script>
    <!--<script src="{{url('/')}}/asset/vendor/magnific-popup/js/jquery.magnific-popup.min.js"></script>-->
    <script src="{{url('/')}}/asset/vendor/theia-sticky-sidebar/theia-sticky-sidebar.min.js"></script>
    <!-- Site Scripts -->
    <script src="{{url('/')}}/asset/js/header.js"></script>
    <!--<script src="{{url('/')}}/asset/js/app.js"></script>-->
    <script src="{{url('/')}}/asset/js/sweetalert.js"></script>


    @include('sweetalert::alert')
@yield('script')
@if (session('success'))
    <script>
        $(document).ready(function () {
            swal("Success!", "{{ session('success') }}", "success");
        });
    </script>
@endif

@if (session('alert'))
    <script>
        $(document).ready(function () {
            swal("Sorry!", "{{ session('alert') }}", "error");
        });
    </script>
@endif
<script>
            @if(Session::has('message'))
    var type = "{{Session::get('alert-type','info')}}";
    switch (type) {
        case 'info':
            toastr.info("{{Session::get('message')}}");
            break;
        case 'warning':
            toastr.warning("{{Session::get('message')}}");
            break;
        case 'success':
            toastr.success("{{Session::get('message')}}");
            break;
        case 'error':
            toastr.error("{{Session::get('message')}}");
            break;
    }
    @endif

    // var today = new Date();
    // var date = today.getFullYear()+'-'+(today.getMonth()+1)+'-'+today.getDate();
    // var time = today.getHours() + ":" + today.getMinutes() + ":" + today.getSeconds();
    // var dateTime = date+' '+time;
    // document.getElementById('time').innerHTML = dateTime;

    // var date1 = new Date('12/25/2017');
    // var date2 = new Date();
    // var difference = date2.getTime() - date1.getTime() ;
    // var days = Math.ceil(difference / (1000 * 3600 * 24));
    // document.getElementById('days').innerHTML = days;


    function googleElementInit() {
      new google.translate.TranslateElement({pageLanguage: 'en'}, 'google_element');
    }
</script>

    <style>
        .goog-logo-link, .goog-logo-link:link, .goog-logo-link:visited, .goog-logo-link:hover, .goog-logo-link:active{
            display:none;
        }
        .goog-te-gadget .goog-te-combo{
            padding:10px;
            margin:0px;
        }
    </style>

</body>

</html>
