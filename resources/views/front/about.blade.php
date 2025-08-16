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
									<h3 class="h3-xl">About Us</h3>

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



<!-- CONTENT-2
			============================================= -->
			<section id="content-2" class="content-2 wide-60 content-section division">
				<div class="container">
					<div class="row d-flex align-items-center">


						<!-- IMAGE BLOCK -->
						<div class="col-md-5 col-lg-6">
							<div class="rel img-block left-column video-preview wow fadeInRight">
								<!-- Preview Image -->
			 					<img class="img-fluid" src="{{url('/')}}/asset/HTML/images/women-with-tab.png" alt="video-preview">

							</div>
						</div>


						<!-- TEXT BLOCK -->
						<div class="col-md-7 col-lg-6">
							<div class="txt-block right-column wow fadeInLeft">

								<!-- Title -->
								<h3 class="h3-xl">About Company</h3>

								<!-- List -->
								<ul class="simple-list">

									<li class="list-item">
										<p class="p-lg">Varngard Capitals is an automatic online investment platform established by a team of professional traders. Our company has been growing fast by expanding trade industry and mining techniques. Varngard Capitals.com is helping to educate, provide service for, secure, protect and ultimately profit from this emerging industry.</p>
									</li>
								</ul>

							</div>
						</div>	<!-- END TEXT BLOCK -->


					</div>	   <!-- End row -->
				</div>	   <!-- End container -->
			</section>	<!-- END CONTENT-2 -->



<div class="col-lg-10 offset-lg-1 pb-100 pt-100">
							<div class="project-description">
								<!-- PROJECT TEXT -->
								<div class="project-txt">
									<!-- Text -->
									<p class="p-lg">{!!$about->terms!!}
									</p>
								</div>	<!-- END PROJECT TEXT -->
							</div>
						</div>

	<!-- TESTIMONIALS-1
			============================================= -->
			  @if(count($review)>0)
			<section id="reviews-1" class="bg-whitesmoke-gradient wide-100 reviews-section division">
				<div class="container">


					<!-- SECTION TITLE -->
					<div class="row justify-content-center">
						<div class="col-md-10 col-lg-8">
							<div class="section-title title-02 mb-75">
								<h3 class="h3-xl">{{$ui->s7_title}}</h3>
								<p>{{$ui->s7_body}}</p>
							</div>
						</div>
					</div>


					<!-- TESTIMONIALS CONTENT -->
					<div class="row">
						<div class="col">
							<div class="owl-carousel owl-theme reviews-1-wrapper">

						@foreach($review as $vreview)
								<!-- TESTIMONIAL #1 -->
								<div class="review-1">

									<!-- Quote Icon -->
		 							<div class="review-1-ico ico-25">
										<span class="flaticon-left-quote"></span>
									</div>

									<!-- Text -->
									<div class="review-1-txt">

										<!-- Text -->
										<p class="p-lg">{{$vreview->review}}
										</p>

										<!-- Testimonial Author -->
										<div class="author-data clearfix">

											<!-- Testimonial Avatar -->
											<div class="review-avatar">
												<img src="{{url('/')}}/asset/review/{{$vreview->image_link}}" alt="review-avatar">
											</div>

											<!-- Testimonial Author -->
											<div class="review-author">

												<h6 class="h6-xl">{{$vreview->name}}</h6>
												<p class="p-md">{{$vreview->occupation}}</p>

												<!-- Rating -->
												<div class="review-rating ico-15 yellow-color">
													<span class="flaticon-star-1"></span>
													<span class="flaticon-star-1"></span>
													<span class="flaticon-star-1"></span>
													<span class="flaticon-star-1"></span>
													<span class="flaticon-star-half-empty"></span>
												</div>

											</div>

										</div>	<!-- End Testimonial Author -->

									</div>	<!-- End Text -->

								</div>	<!-- END TESTIMONIAL #1 -->
						 @endforeach



							</div>
						</div>
					</div>	<!-- END TESTIMONIALS CONTENT -->


				</div>     <!-- End container -->
			</section>	<!-- END TESTIMONIALS-1 -->
      @endif



@stop
