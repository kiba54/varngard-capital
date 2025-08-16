<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <style type="text/css">
	  .ct-topbar {
          text-align: center;
          width: 130px;
          position: fixed;
          right: 20px;
          top: 30px;
          border-radius: 10px;
        }
        .ct-topbar__list {
          margin-bottom: 0px;
          text-align: center;
          border-radius: 10px;
          border-radius: 10px;
        }
        .ct-language__dropdown{
        	padding-top: 8px;
        	max-height: 0;
        	overflow: hidden;
        	position: absolute;
        	top: 110%;
        	right: -3px;
        	-webkit-transition: all 0.25s ease-in-out;
        	transition: all 0.25s ease-in-out;
        	width: 100px;
        	text-align: center;
        	padding-top: 0;
          z-index:200;
        }
        .ct-language__dropdown li{
        	background: #0F1145;
        	padding: 5px;
        }
        .ct-language__dropdown li a{
        	display: block;
          color: white;
          background-color:#0F1145;
          text-decoration: none;
        }
        .ct-language__dropdown li:first-child{
        	padding-top: 10px;
        	border-radius: 3px 3px 0 0;
        }
        .ct-language__dropdown li:last-child{
        	padding-bottom: 10px;
        	border-radius: 0 0 3px 3px;
        }
        .ct-language__dropdown li:hover{
        	background: #0F1145;
        }
        .ct-language__dropdown:before{
        	content: '';
        	position: absolute;
        	top: 0;
        	left: 0;
        	right: 0;
        	margin: auto;
        	width: 8px;
        	height: 0;
        	border: 0 solid transparent;
        	border-right-width: 8px;
        	border-left-width: 8px;
        	border-bottom: 8px solid #0F1145;
        }
        .ct-language{
        	position: relative;
          background: #0F1145;
          color: #fff;
          cursor: pointer;
          padding: 10px 0;
          border-radius: 10px;
        }
/*         .ct-language:hover .ct-language__dropdown{
        	max-height: 200px;
        	padding-top: 8px;
        } */
</style>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Scripts -->
    <script src="{{ asset('js/app.js') }}" defer></script>

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css?family=Nunito" rel="stylesheet">

    <!-- Styles -->
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
     <script type="text/javascript" src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"> </script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/2.1.3/jquery.min.js"></script>
</head>
<body>
    <div id="app">
        <div class="ct-topbar">
      <div class="container">
      <ul class="list-unstyled list-inline ct-topbar__list">
        <li class="ct-language">Language <i class="fa fa-arrow-down"></i>
        <ul class="list-unstyled ct-language__dropdown" style="z-index:9999">
          <li><a href="#googtrans(en|ru)" class="lang-en lang-select" data-lang="en">RUSSIA</a></li>
          <li><a href="#googtrans(en|pt)" class="lang-en lang-select" data-lang="pt">PORTUGAL</li>
          <li><a href="#googtrans(en|es)" class="lang-es lang-select" data-lang="es">SPANISH</li>
          <li><a href="#googtrans(en|fr)" class="lang-es lang-select" data-lang="fr">FRANCE</li>
          <li><a href="#googtrans(en|it)" class="lang-es lang-select" data-lang="it">ITALY</li>
          
          
        </ul>
        </li>
      </ul>
      </div>
    </div>
        <nav class="navbar navbar-expand-md navbar-light bg-white shadow-sm">
            <div class="container">
                <a class="navbar-brand" href="{{ url('/') }}">
                    {{ config('app.name', 'Laravel') }}
                </a>
                <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="{{ __('Toggle navigation') }}">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <!-- Left Side Of Navbar -->
                    <ul class="navbar-nav mr-auto">

                    </ul>

                    <!-- Right Side Of Navbar -->
                    <ul class="navbar-nav ml-auto">
                        <!-- Authentication Links -->
                        @guest
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('login') }}">{{ __('Login') }}</a>
                            </li>
                            @if (Route::has('register'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('register') }}">{{ __('Register') }}</a>
                                </li>
                            @endif
                        @else
                            <li class="nav-item dropdown">
                                <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                                    {{ Auth::user()->name }} <span class="caret"></span>
                                </a>

                                <div class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdown">
                                    <a class="dropdown-item" href="{{ route('logout') }}"
                                       onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();">
                                        {{ __('Logout') }}
                                    </a>

                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                                        @csrf
                                    </form>
                                </div>
                            </li>
                        @endguest
                    </ul>
                </div>
            </div>
        </nav>

        <main class="py-4">
            @yield('content')
        </main>
    </div>
<script type="text/javascript" src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>


<script>
    function googleTranslateElementInit() {
      new google.translate.TranslateElement({pageLanguage: 'en', layout: google.translate.TranslateElement.FloatPosition.TOP_LEFT}, 'google_translate_element');
    }

    function triggerHtmlEvent(element, eventName) {
      var event;
      if (document.createEvent) {
        event = document.createEvent('HTMLEvents');
        event.initEvent(eventName, true, true);
        element.dispatchEvent(event);
      } else {
        event = document.createEventObject();
        event.eventType = eventName;
        element.fireEvent('on' + event.eventType, event);
      }
    }

    jQuery('.lang-select').click(function() {
      var theLang = jQuery(this).attr('data-lang');
      jQuery('.goog-te-combo').val(theLang);

      window.location = jQuery(this).attr('href');
      location.reload();
    });








let lanButt = document.querySelector('.ct-language');
let drop = document.querySelector('.ct-language__dropdown');

lanButt.addEventListener('click', ()=>{
  if(drop.style.maxHeight == '200px'){
      drop.style.maxHeight = '0px';
      drop.style.paddingTop = '0px'
    }else{
        drop.style.maxHeight = '200px';
        drop.style.paddingTop = '8px'
    }

})

</script>





</body>
</html>
