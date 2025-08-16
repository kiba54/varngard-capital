@extends('layout')
@section('css')

@stop
@section('content')
<!-- PAGE HERO
			============================================= -->	
			<div style="background-image: url({{url('/')}}/asset/HTML/images/download-page.jpg)" id="download-page" class="page-hero-section division">
				<div class="page-hero-overlay division">
					<div class="container">	
						<div class="row justify-content-center">	
							<div class="col-lg-10 col-xl-8">
								<div class="hero-txt text-center white-color">

									<!-- Title -->
									<h3 class="h3-xl">{{$title}}</h3>

									<!-- Text -->	
									<p class="p-xl">{{$set->title}}
									</p>

								</div>
							</div>	
						</div>	  <!-- End row -->
					</div>	   <!-- End container --> 
				</div>	 <!-- End hero-overlay -->


				<!-- WAVE SHAPE BOTTOM -->	
				<div class="wave-shape-bottom">
					<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 80"><path fill="#ffffff" fill-opacity="1" d="M0,32L120,42.7C240,53,480,75,720,74.7C960,75,1200,53,1320,42.7L1440,32L1440,320L1320,320C1200,320,960,320,720,320C480,320,240,320,120,320L0,320Z"></path></svg>
				</div>
				

			</div>	<!-- END PAGE HERO -->

<section id="header" class="page-backg blog-details-backg">
    <div class="animation-shape">
        <img src="{{url('/')}}/asset/img/element-shape/oval-1.svg" alt="" class="oval-one">
        <img src="{{url('/')}}/asset/img/shape/shape-square-1.svg" alt="" class="shape-three">
        <img src="{{url('/')}}/asset/img/shape/shape-cross-1.svg" alt="" class="shape-four">
        <img src="{{url('/')}}/asset/img/shape/shape-square-1.svg" alt="" class="shape-eleven">
        <img src="{{url('/')}}/asset/img/shape/shape-cross-1.svg" alt="" class="shape-two">
        <img src="{{url('/')}}/asset/img/shape/shape-wave-1.svg" alt="" class="shape-six">
    </div>
    <div class="container">
        <div class="page-title-wrapper">
            <ul class="post-meta color-theme">
                <li><a href="javascript:void;">{{date("M j, Y", strtotime($post->created_at))}}</a></li>
            </ul>
            <h1 class="page-title">{{$post->title}}</h1>
            <ul class="post-meta">
                <li><span>By</span> <a href="#">Admin</a></li>
                <li><a href="cat/{{$xcat->id}}">{{$xcat->categories}}</a></li>
            </ul>
        </div>
    </div>
</section>
<section class="blog-single">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 left-blog-d">
                <div class="post-wrapper">
                    <article class="post post-signle">
                        <div class="feature-image"><a href="javascript:void;"><img src="{{url('/')}}/asset/thumbnails/{{$post->image}}" alt=""></a></div>
                        <div class="blog-content">
                            <p>{!!$post->details!!}</p>                           
                            <div class="single-blog-bottom-content">
                                <div class="blog-share">
                                    <div class="share-title">
                                        <p>Share:</p>
                                    </div>
            @include('partials.share')
                                </div>
                            </div>
                        </div>
                    </article>
                </div>
            </div>
            @include('partials.sidebar')
        </div>
        <!-- NAV -->
    </div>
</section>
@stop