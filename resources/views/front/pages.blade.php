@extends('layout')
@section('css')

@stop
@section('content')

<!-- PAGE HERO
			============================================= -->
			<div style="background-image: linear-gradient(rgba(0, 0, 0, 0.527),#1d2330) , url({{url('/')}}/asset/HTML/images/Imagesvc.jpg)" id="download-page" class="page-hero-section division">
				<div class="page-hero-overlay division">
					<div class="container">
						<div class="row justify-content-center">
							<div class="col-lg-10 col-xl-8">
								<div class="hero-txt text-center white-color">

									<!-- Title -->
									<h3 class="h3-xl">{{$page->title}}</h3>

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


 <!--<div style="margin-top:100px;" class="container">-->
 <!--               <div class="row justify-content-center">-->
 <!--                   <div class="col-xl-8 col-lg-8">-->
 <!--                       <div class="section-title">-->
 <!--                           <h2>Our Policy</h2>-->
 <!--                           <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incint-->
 <!--                           ut labore et am, quis nostrud exercitation ullamco laboris nisi ut.</p>-->
 <!--                       </div>-->
 <!--                   </div>-->
 <!--               </div>-->
 <!--   </div>-->

<div class="col-lg-10 offset-lg-1 pb-100 pt-100">
							<div class="project-description">
								<!-- PROJECT TEXT -->
								<div class="project-txt">
									<!-- Text -->
									<p class="p-lg">{!!$page->content!!}
									</p>
								</div>	<!-- END PROJECT TEXT -->
							</div>
						</div>
@stop
