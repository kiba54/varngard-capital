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
									<h3 class="h3-xl">Latest News</h3>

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



<div style="margin-top:100px;" class="blog-post-archive pb-100">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 left-blog-d">
                <div class="post-wrapper post-wrapper-v2">
                    @foreach($posts as $vblog)
                    <article class="post wow soneFadeUp" data-wow-delay="0.3s">
                        <div class="feature-image">
                            <a href="{{url('/')}}/single/{{$vblog->id}}/{{str_slug($vblog->title)}}"><img src="{{url('/')}}/asset/thumbnails/{{$vblog->image}}" alt=""></a>
                        </div>
                        <div class="blog-content">
                            <ul class="post-meta">
                                <li><a href="javascript:void;">{{date("M j, Y", strtotime($vblog->created_at))}}</a></li>
                            </ul>
                            <h3 class="entry-title">
                                <a href="{{url('/')}}/single/{{$vblog->id}}/{{str_slug($vblog->title)}}">{{$vblog->title}}</a>
                            </h3>
                            <p>{!!  str_limit($vblog->content, 60);!!}..</p>
                            <a href="{{url('/')}}/single/{{$vblog->id}}/{{str_slug($vblog->title)}}" class="read-more">Read More <i class="ei ei-arrow_right"></i></a>
                        </div>
                    </article>
                    @endforeach
                    <div class="text-center margin-50px-top margin-50px-bottom sm-margin-50px-top wow fadeInUp">
                        {{$posts->render()}}
                    </div>
                </div>
            </div>
            @include('partials.sidebar')
        </div>
    </div>
</div>
@stop