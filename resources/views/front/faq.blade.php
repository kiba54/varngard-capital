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
 <!-- FAQs-2
			============================================= -->
			<section id="faqs-2" class="mt-100 faqs-section division">
				<div class="container">


					<!-- SECTION TITLE -->
					<div class="row justify-content-center">
						<div class="col-md-10 col-lg-8">
							<div class="section-title title-02 mb-75">
								<h3 class="h3-xl">Frequently Asked Questions</h3>
								<p>{{$ui->s5_body}}</p>
							</div>
						</div>
					</div>


					<!-- FAQs-2 QUESTIONS -->
					<div class="faqs-2-questions">
						<div class="row justify-content-center">


							<!-- QUESTIONS HOLDER -->
							<div class="col-6">
								<div class="questions-holder">


									<!-- QUESTION #1 -->
									@foreach($faq as $vfaq)
									<div class="question wow fadeInUp">

										<!-- Question -->
										<h5 class="h5-sm"> {{$vfaq->question}}</h5>

										<!-- Answer -->
										<p class="p-lg">{!! $vfaq->answer!!}
										   vitae
										</p>

									</div>
									 @endforeach



								</div>
							</div>	<!-- END QUESTIONS HOLDER -->

							<!-- QUESTIONS HOLDER -->
							<div class="col-6">
								<div class="questions-holder">


									<!-- QUESTION #1 -->
									@foreach($faq as $vfaq)
									<div class="question wow fadeInUp">

										<!-- Question -->
										<h5 class="h5-sm"> {{$vfaq->question}}</h5>

										<!-- Answer -->
										<p class="p-lg">{!! $vfaq->answer!!}
										   vitae
										</p>

									</div>
									 @endforeach



								</div>
							</div>	<!-- END QUESTIONS HOLDER -->




						</div>	<!-- End row -->
					</div>	<!-- END FAQs-2 QUESTIONS -->


					<!-- MORE QUESTIONS BUTTON -->
					<div class="row">
						<div class="col">
							<div class="more-questions">
								<h5 class="h5-sm">Have more questions? <a href="{{route('contact')}}">Ask your question here</a></h5>
							</div>
						</div>
					</div>


				</div>	   <!-- End container -->
			</section>	<!-- END FAQs-2 -->


@stop
