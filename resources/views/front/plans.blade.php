@extends('layout')
@section('css')

@stop
@section('content')

<style>
    @media (min-width: 1400px){
.container, .container-lg, .container-md, .container-sm, .container-xl, .container-xxl {
    max-width: 1320px !important;
}
}
</style>
<!-- PAGE HERO
			============================================= -->
			<div style="background-image: linear-gradient(rgba(0, 0, 0, 0.527),#1d2330) , url(https://vertexbull.com/asset/HTML/images/bg3.jpg);
    background-position: center;
    background-repeat: no-repeat;
    background-size: cover;" id="download-page" class="page-hero-section division">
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
					<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 80"><path fill="#1d2330" fill-opacity="1" d="M0,32L120,42.7C240,53,480,75,720,74.7C960,75,1200,53,1320,42.7L1440,32L1440,320L1320,320C1200,320,960,320,720,320C480,320,240,320,120,320L0,320Z"></path></svg>
				</div>


			</div>	<!-- END PAGE HERO -->

	<!-- PRICING-3
			============================================= -->
			<section style="background-color: #1d2330 !important;" id="pricing-3" class="bg-whitesmoke wide-60 pricing-section division">
				<div class="container">


					<!-- SECTION TITLE -->
					<div class="row justify-content-center">
						<div class="col-md-10 col-lg-8">
							<div class="section-title title-02 mb-85">
								<h3 class="h3-xl" style="color: white">Pricing Plan</h3>
								<p style="color: white">Choose your pricing policy which is affordable</p>
							</div>
						</div>
					</div>


					<!-- PRICING TABLES -->
					<div class="pricing-3-row pc-20">
						<div class="row row-cols-1 row-cols-md-3">




                        @foreach($plan as $val)
							<!-- BASIC PLAN -->
							<div class="col">
								<div class="pricing-3-table bg-white rel mb-40 wow fadeInUp">



									<!-- Plan Price  -->
									<div class="pricing-plan">
										<h6 class="h6-md">{{$val->name}}</h6>
										<sup class="dark-color">{{$currency->symbol}}</sup>
										<span class="dark-color">{{$val->min_deposit}}</span>
										<sup class="coins dark-color">00</sup>
										<p class="p-lg">Profit topup is automated</p>
    									<p>Payouts won'tbe availabe till end of plan duration </p>
									</div>

									<!-- Plan Features  -->
									<ul class="features">
										<li><p class="p-md"><i style="color:green;" class="fa fa-check" aria-hidden="true"></i> For {{$val->duration.$val->period}}(s)</p></li>
 <p class="price-card_text"> Compound Interest
                                {{ round($val->percent * castrotime($val->duration . ' ' . $val->period) - 100) }}%</p>
                            <p class="price-card_text"> Daily Interest
                                {{ round(round($val->percent * castrotime($val->duration . ' ' . $val->period) - 100) / $val->duration, 2) }}%</p>										<li><p class="p-md"><span><i style="color:green;" class="fa fa-check" aria-hidden="true"></i> {{$currency->symbol.number_format($val->amount)}} max price</span></p></li>
										<li><p class="p-md"><span><i style="color:green;" class="fa fa-check" aria-hidden="true"></i> Order Notifications</span></p></li>
										<li><p class="p-md"><i style="color:green;" class="fa fa-check" aria-hidden="true"></i> {{$val->ref_percent}}% Referral percent</p></li>
										<li><p class="p-md"><i style="color:green;" class="fa fa-check" aria-hidden="true"></i> 24/7Support</p></li>
										<li><p class="p-md"><i style="color:green;" class="fa fa-check" aria-hidden="true"></i> Updates</p></li>
										<li><p class="p-md"><i style="color:green;" class="fa fa-check" aria-hidden="true"></i> Return of investment (ROI)</p></li>
									</ul>

									<!-- Pricing Plan Button -->
									<a href="{{route('register')}}" class="btn btn-skyblue tra-grey-hover">Choose This Plan</a>

								</div>
							</div>	<!-- END BASIC PLAN -->
                         @endforeach




						</div>
					</div>	<!-- END PRICING TABLES -->
                </div>	   <!-- End container -->
			</section>	<!-- END PRICING-3 -->



@stop
