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
.bg-stateblue {
    background-color: #1d2330 !important;
}
</style>


<script src="//cdnjs.cloudflare.com/ajax/libs/numeral.js/2.0.6/numeral.min.js"></script>


<section id="hero-20" style="background-image: linear-gradient(rgba(0, 0, 0, 0.527),#1d2330) , url({{url('/')}}/asset/images/ddd.jpeg);
    background-position: center;
    background-repeat: no-repeat;
    background-size: cover;" class="bg-fixed hero-section division">
				<div class="container">
					<div class="row d-flex align-items-center">


						<!-- HERO TEXT -->
						<div class="col-md-8 col-lg-6">
							<div class="hero-20-txt white-color">

								<!-- Title -->
								<h2 class="h2-md">{{$ui->header_title}}</h2>

								<!-- Text -->
								<p class="p-xl">{{$ui->header_body}}
								</p>

								<!-- Buttons Group -->
								<div class="btns-group">
									<a href="{{route('register')}}" class="btn btn-violet-red tra-white-hover mr-15">Get Started</a>
									<a href="https://www.youtube.com/watch?v=BptmEmgdvWg" class="play-button venobox mfp-iframe btn btn-md btn-transparent ico-20 ico-left">
										<span class="flaticon-play"></span> {{$set->title}}
									</a>
								</div>

							</div>
						</div> 	  <!-- END HERO TEXT -->


					</div>    <!-- End row -->
				</div>	   <!-- End container -->
			</section>	<!-- END HERO-20 -->



			<!-- FEATURES-4
			============================================= -->
			<section id="features-4" class="wide-60 features-section division">
				<div class="container">


					<!-- SECTION TITLE -->
					<div class="row justify-content-center">
						<div class="col-md-10 col-lg-8">
							<div class="section-title title-02 mb-85">

								<!-- Title -->
								<h3 class="h3-xl">5 Facts about BLOCKCHAIN & MINTING</h3>

								<!-- Text -->
								<p class="p-xl">Here is what you need to know about using blockchain and cryptocurrency to generate cash flow from multiple sources and automatically earn a steady passive income
								</p>

							</div>
						</div>
					</div>


					<!-- FEATURES-4 WRAPPER -->
					<div class="fbox-4-wrapper fbox-4-wide">
						<div class="row row-cols-1 row-cols-md-2">


							<!-- FEATURE BOX #1 -->
		 					<div class="col">
		 						<div class="fbox-4 pr-25 mb-40 wow fadeInUp">

		 							<!-- Icon -->
		 							<div class="fbox-ico">
		 								<div class="ico-65">
											<span style="font-size: 50px">01.</span>
										</div>
									</div>

									<!-- Text -->
									<div class="fbox-txt">

										<!-- Title -->
										<h5 class="h5-sm">What is blockchain?</h5>

										<!-- Text -->
										<p class="p-lg">Blockchain is a groundbreaking technology for storing and communicating data. It is an essential part of the next-generation Internet. It has a tremendous potential for any business, community or individual and will have a great impact on the global economy in coming decade.

While the Internet is a repository of information, blockchain is the Internet of valuables recorded in a global distributed ledger. It is impossible to fake such a ledger and it cannot be cheated, as everyone can verify it but no one can alter it in any way. This technology is simply brilliant!
										</p>

									</div>

		 						</div>
		 					</div>


		 					<!-- FEATURE BOX #2 -->
		 					<div class="col">
		 						<div class="fbox-4 pl-25 mb-40 wow fadeInUp">

		 							<!-- Icon -->
		 							<div class="fbox-ico">
		 								<div class="ico-65">
											<span style="font-size: 50px">02.</span>
										</div>
									</div>

									<!-- Text -->
									<div class="fbox-txt">

										<!-- Title -->
										<h5 class="h5-sm">What is cryptocurrency?</h5>

										<!-- Text -->
										<p class="p-lg">Monotradester is a blockchain product and digital currency designed to address online payment challenges.

Monotradester means 100% transparent and secure transactions, speed and anonymity, 7/24/365 operations environment, low entry threshold and integration of cryptocurrency into everyday life
										</p>

									</div>

		 						</div>
		 					</div>


		 					<!-- FEATURE BOX #3 -->
		 					<div class="col">
		 						<div class="fbox-4 pr-25 mb-40 wow fadeInUp">

		 							<!-- Icon -->
		 							<div class="fbox-ico">
		 								<div class="ico-65">
											<span style="font-size: 50px">03.</span>
										</div>
									</div>

									<!-- Text -->
									<div class="fbox-txt">

										<!-- Title -->
										<h5 class="h5-sm">How does this technology generate income?</h5>

										<!-- Text -->
										<p class="p-lg">You can convert your financial assets into  Varngard Capitals and start saving, minting and actively expanding the number of your coins. In addition, their price can increase as  Varngard Capitals develops its infrastructure and becomes even more popular. PLC digital coins enable you to generate profit
										</p>

									</div>

		 						</div>
		 					</div>


		 					<!-- FEATURE BOX #4 -->
		 					<div class="col">
		 						<div class="fbox-4 pl-25 mb-40 wow fadeInUp">

		 							<!-- Icon -->
		 							<div class="fbox-ico">
		 								<div class="ico-65">
											<span style="font-size: 50px">04.</span>
										</div>
									</div>

									<!-- Text -->
									<div class="fbox-txt">

										<!-- Title -->
										<h5 class="h5-sm">People get access to technology and financial freedom</h5>

										<!-- Text -->
										<p class="p-lg">Varngard Capitals is a mass-market cryptocurrency, which enables every member to develop and earn income by using blockchain technology without any special technical knowledge and regardless of age, education or wealth.

As a member, you will be the sole holder of your coins. You can freely spend and transfer your money in a faster and safer way. You can also save, transport, deposit, give away, or inherit the coins, and perform other transactions anywhere in the world
										</p>

									</div>

		 						</div>
		 					</div>


		 					<!-- FEATURE BOX #5 -->
		 					<div class="col">
		 						<div class="fbox-4 pr-25 mb-40 wow fadeInUp">

		 							<!-- Icon -->
		 							<div class="fbox-ico">
		 								<div class="ico-65">
											<span style="font-size: 50px">05.</span>
										</div>
									</div>

									<!-- Text -->
									<div class="fbox-txt">

										<!-- Title -->
										<h5 class="h5-sm">Guarantees</h5>

										<!-- Text -->
										<p class="p-lg">Monotradester allows you to achieve a steady annual return of more than 30% over the next 10 years with daily payouts (MINTING). Minting is a way of mining and trading of coins by using Power MINTER, a specialized software. It enables you to mine more coins from those that you already hold and have loaded into the Power MINTER.
										</p>

									</div>

		 						</div>
		 					</div>

		 				</div>
					</div>    <!-- END FEATURES-4 WRAPPER -->


				</div>     <!-- End container -->
			</section>	<!-- END FEATURES-4 -->
			
			
			
			<section class="service-sec7" style="margin-top:100px">
         <div class="container">
            <div class="row gy-4 justify-content-center service-wrap">
        <video controls="" autoplay="">
            <source class="tilt-active" src="{{url('/')}}/asset/vangard-capital.mp4" type="video/mp4">
        </video>
        </div>
        </div>
    </section>

<!-- CONTENT-5
			============================================= -->
			<section id="content-5" class="content-5 ws-wrapper content-section division">
				<div class="container">
					<div style="background-color: #1d2330 !important; color: white" class="content-5-wrapper bg-whitesmoke">
						<div class="row d-flex align-items-center">


							<!-- TEXT BLOCK -->
							<div class="col-md-7 col-lg-6">
								<div class="txt-block left-column wow fadeInRight">

									<!-- Title -->
									<h3 class="h3-xl" style="color:white">We work towards your business goals</h3>

									<!-- List -->
									<ul class="simple-list">

										<li class="list-item">
											<p class="p-lg">Proper indexing and documentation
											</p>
										</li>

										<li class="list-item">
											<p class="p-lg">Easy to use and accessible services</p>
										</li>

										<li class="list-item">
											<p class="p-lg">Non Ip blocking and SSL secured transactions
											</p>
										</li>

									</ul>
								</div>
							</div>	<!-- END TEXT BLOCK -->


							<!-- IMAGE BLOCK -->
							<div class="col-md-5 col-lg-6">
								<div class="img-block right-column wow fadeInLeft">
									<img class="img-fluid" style="border-radius: 10px" src="{{url('/')}}/asset/images/key-3348307_1920.jpg" alt="content-image">
								</div>
							</div>


						</div>
					</div>    <!-- End row -->
				</div>	   <!-- End container -->
			</section>	<!-- END CONTENT-5 -->







	<!-- CONTENT-10
			============================================= -->
			<section id="content-10" class="content-10 wide-100 content-section division">
				<div class="container">


					<!-- SECTION TITLE -->
					<div class="row justify-content-center">
						<div class="col-lg-10 col-xl-8">
							<div class="section-title title-01 mb-70">

								<!-- Title -->
								<h2 class="h2-md"> {{$ui->s2_title}}</h2>

								<!-- Text -->
								<p class="p-xl"> {{$ui->s2_body}}
								</p>

							</div>
						</div>
					</div>


			 		<!-- IMAGE BLOCK -->
			 		<div class="row">
						<div class="col">
							<div class="img-block text-center wow fadeInUp">
								<img style="  display: block;
  margin-left: auto;
  margin-right: auto;" class="img-fluid" src="{{url('/')}}/asset/HTML/images/world-map.png" alt="content-image">
							</div>
						</div>
					</div>


				</div>	   <!-- End container -->
			</section>	<!-- END CONTENT-10 -->

	<!-- FEATURES-4
			============================================= -->
			<section id="features-4" class="pb-60 features-section division">
				<div class="container">


					<!-- FEATURES-4 WRAPPER -->
					<div class="fbox-4-wrapper fbox-4-wide">
						<div class="row row-cols-1 row-cols-md-2">


							<!-- FEATURE BOX #1 -->
		 					<div class="col">
		 						<div class="fbox-4 pr-25 mb-40 wow fadeInUp">

		 							<!-- Icon -->
		 							<div class="fbox-ico">
		 								<div class="ico-65 shape-ico violet-red-color">
		 								<img class="ico-bkg" src="{{url('/')}}/asset/HTML/images/ico-bkg.png" alt="ico-bkg">
											<span><img src="{{url('/')}}/asset/images/{{$ui->s2_image}}"></span>
										</div>
									</div>

									<!-- Text -->
									<div class="fbox-txt">

										<!-- Title -->
										<h5 class="h5-md">{{$ui->item1_title}}</h5>

										<!-- Text -->
										<p class="p-lg">{{$ui->item1_body}}
										</p>

									</div>

		 						</div>
		 					</div>


		 					<!-- FEATURE BOX #2 -->
		 					<div class="col">
		 						<div class="fbox-4 pl-25 mb-40 wow fadeInUp">

		 							<!-- Icon -->
		 							<div class="fbox-ico">
		 								<div class="ico-65 shape-ico violet-red-color">
		 								<img class="ico-bkg" src="{{url('/')}}/asset/HTML/images/ico-bkg.png" alt="ico-bkg">
											<span><img src="{{url('/')}}/asset/images/{{$ui->s3_image}}"></span>
										</div>
									</div>

									<!-- Text -->
									<div class="fbox-txt">

										<!-- Title -->
										<h5 class="h5-md">Deposit</h5>

										<!-- Text -->
										<p class="p-lg">Fund your account with as little as 50$
										</p>

									</div>

		 						</div>
		 					</div>


		 					<!-- FEATURE BOX #3 -->
		 					<div class="col">
		 						<div class="fbox-4 pr-25 mb-40 wow fadeInUp">

		 							<!-- Icon -->
		 							<div class="fbox-ico">
		 								<div class="ico-65 shape-ico violet-red-color">
		 								<img class="ico-bkg" src="{{url('/')}}/asset/HTML/images/ico-bkg.png" alt="ico-bkg">
											<span><img src="{{url('/')}}/asset/images/{{$ui->s3_image}}"></span>
										</div>
									</div>

									<!-- Text -->
									<div class="fbox-txt">

										<!-- Title -->
										<h5 class="h5-md">{{$ui->item2_title}}</h5>

										<!-- Text -->
										<p class="p-lg">{{$ui->item2_body}}
										</p>

									</div>

		 						</div>
		 					</div>


		 					<!-- FEATURE BOX #4 -->
		 					<div class="col">
		 						<div class="fbox-4 pl-25 mb-40 wow fadeInUp">

		 							<!-- Icon -->
		 							<div class="fbox-ico">
		 								<div class="ico-65 shape-ico violet-red-color">
		 								<img class="ico-bkg" src="{{url('/')}}/asset/HTML/images/ico-bkg.png" alt="ico-bkg">
											<span><img src="{{url('/')}}/asset/images/{{$ui->s4_image}}"></span>
										</div>
									</div>

									<!-- Text -->
									<div class="fbox-txt">

										<!-- Title -->
										<h5 class="h5-md">{{$ui->item3_title}}</h5>

										<!-- Text -->
										<p class="p-lg">{{$ui->item3_body}}
										</p>

									</div>

		 						</div>
		 					</div>






		 				</div>
					</div>    <!-- END FEATURES-4 WRAPPER -->


					<!-- DOWNLOAD BUTTON -->
			 		<div class="row">
			 			<div class="col">
			 				<div class="more-btn mt-25">
								<a href="{{route('about')}}" class="btn btn-md btn-tra-grey violet-red-hover">Explore All Services</a>
							</div>
						</div>
					</div>


				</div>     <!-- End container -->
			</section>	<!-- END FEATURES-4 -->



	<!-- PRICING-3
			============================================= -->
			<section style="background-color: #1d2330 !important;" id="pricing-3" class="bg-white wide-60 pricing-section division">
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
						<div class="row d-flex align-items-center">




                        @foreach($plan as $val)
							<!-- BASIC PLAN -->
							<div class="col-lg-4 col-md-6 col-sm-12  col-md-offset-0">
								<div style="background-color: #fff !important;" class="pricing-3-table bg-white rel mb-40 wow fadeInUp">



									<!-- Plan Price  -->
									<div class="pricing-plan">
										<h6 class="h6-md">{{$val->name}}</h6>
										<sup class="dark-color" style="font-size:2rem">{{$currency->symbol}}</sup>
										<span class="dark-color" style="font-size:3rem">{{$val->min_deposit}}</span>
										<sup class="coins dark-color" style="font-size:2rem">00</sup>
										<p class="p-lg">Profit topup is automated</p>
    									<p>Payouts won'tbe availabe till end of plan duration </p>
									</div>

									<!-- Plan Features  -->
									<ul class="features">
										<li><p class="p-md"><i style="color:green;" class="fa fa-check" aria-hidden="true"></i> For {{$val->duration.$val->period}}(s)</p></li>
										 <p class="price-card_text"> Compound Interest
                                {{ round($val->percent * castrotime($val->duration . ' ' . $val->period) - 100) }}%</p>
                            <p class="price-card_text"> Daily Interest
                                {{ round(round($val->percent * castrotime($val->duration . ' ' . $val->period) - 100) / $val->duration, 2) }}%</p>
										<li><p class="p-md"><span><i style="color:green;" class="fa fa-check" aria-hidden="true"></i> {{$currency->symbol.number_format($val->amount)}} max price</span></p></li>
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


<section class="process-area5 overflow-hidden space background-image" style="background-image: url(&quot;https://tradesterpro.com/assets/img/shape/process-bg-shape.png&quot;);">
        <div class="container">
            <div class="title-area text-center"><span class="sub-title">Certifications</span>
                <h2 class="sec-title">Certifications</h2>
            </div>
            <div class="row gy-40">
                    <div class="col-sm-6 col-xl-6">
                        <img src="{{url('/')}}/asset/monotradster-1.jpg">    
                    </div>
                    <div class="col-sm-6 col-xl-6">
                        <img src="{{url('/')}}/asset/monotradster-2.png">    
                    </div>
            </div>
            </div>
    </section>


<!-- CONTENT-10
			============================================= -->
			<section id="content-10" class="content-10 wide-100 content-section division">
				<div class="container">


					<!-- SECTION TITLE -->
					<div class="row justify-content-center">
						<div class="col-md-10 col-lg-8">
							<div class="section-title title-02 mb-60">

								<!-- Title -->
								<h3 class="h3-xl">{{$ui->s8_title}}</h3>

								<!-- Text -->
								<p class="p-xl">{{$ui->s8_body}}
								</p>

							</div>
						</div>
					</div>


			 		<!-- IMAGE BLOCK -->
			 		<div class="row">
						<div class="col">
							<div class="img-block text-center wow fadeInUp">
								<img class="img-fluid" src="{{url('/')}}/asset/HTML/images/startup.png" alt="content-image">
							</div>
						</div>
					</div>


					<!-- ACTION BUTTON -->
			 		<div class="row">
			 			<div class="col">
			 				<div class="content-10-btn">

			 					<!-- Button -->
								<a href="https://www.youtube.com/watch?v=BptmEmgdvWg" class="play-button venobox mfp-iframe btn btn-md btn-skyblue tra-grey-hover ico-15 ico-left"><span class="flaticon-play"></span> Get Assured Profits</a>



							</div>
						</div>
					</div>


				</div>	   <!-- End container -->
			</section>	<!-- END CONTENT-10 -->


	<!-- FEATURES-3
			============================================= -->
			<section id="features-3" class="pb-60 features-section division" style="background-color: #1d2330 !important; color: white; padding-top: 8px">
				<div class="container">


					<!-- SECTION TITLE -->
					<div class="row justify-content-center">
						<div class="col-lg-10 col-xl-8">
							<div class="section-title title-01 mb-80">

								<!-- Title -->
								<h2 class="h2-md" style="color: white">OUR FEATURES AND PHILOSOPHY</h2>

								<!-- Text -->
								<p class="p-xl">The philosophy of Varngard Capitals.com is based on mutual benefits and long lasting relationships with all our clients with the aim to provide secure investment environment to all its users. The use of most advanced technology with high level of professionalism as well use of intelligent monitoring technology allow us to conduct successful cryptocurrency and forex trading operations and satisfy all the needs of customers. Our aim is to provide stability and guaranteed high returns on your investments
								</p>

							</div>
						</div>
					</div>


					<!-- FEATURES-3 WRAPPER -->
					<div class="fbox-3-wrapper text-center">
						<div class="row row-cols-1 row-cols-md-2 row-cols-lg-3">


							<!-- FEATURE BOX #1 -->
		 					<div class="col">
		 						<div class="fbox-3 pc-15 mb-40 wow fadeInUp">

		 							<!-- Icon -->
									<div class="fbox-ico-center ico-rounded-lg ico-45 bg-tra-purple purple-color">
										<span class="flaticon-copy"></span>
									</div>

									<!-- Text -->
									<div class="fbox-txt-center">

										<!-- Title -->
										<h5 class="h5-md" style="color: white">We're Certified</h5>

										<!-- Text -->
										<p class="p-lg">Monotradester is certified worldwide
										</p>

									</div>

		 						</div>
		 					</div>


		 					<!-- FEATURE BOX #2 -->
		 					<div class="col">
		 						<div class="fbox-3 pc-15 mb-40 wow fadeInUp">

		 							<!-- Icon -->
									<div class="fbox-ico-center ico-rounded-lg ico-45 bg-tra-red red-color">
										<span class="flaticon-rotation-lock"></span>
									</div>

									<!-- Text -->
									<div class="fbox-txt-center">

										<!-- Title -->
										<h5 class="h5-md" style="color: white">We're Secure</h5>

										<!-- Text -->
										<p class="p-lg">Comodo SSL Encryption on all incoming and outgoing transactions DDOS GUARD PROTECTION, SITELOCK WEB SECURITY
										</p>

									</div>

		 						</div>
		 					</div>


		 					<!-- FEATURE BOX #3 -->
		 					<div class="col">
		 						<div class="fbox-3 pc-15 mb-40 wow fadeInUp">

		 							<!-- Icon -->
									<div class="fbox-ico-center ico-rounded-lg ico-45 bg-tra-skyblue skyblue-color">
										<span class="flaticon-analytics"></span>
									</div>

									<!-- Text -->
									<div class="fbox-txt-center">

										<!-- Title -->
										<h5 class="h5-md" style="color: white">We're Profitable</h5>

										<!-- Text -->
										<p class="p-lg">Monotradester.com offers simple, amazing and affordable opportunities to provide stable return on your investment.
										</p>

									</div>

		 						</div>
		 					</div>


		 					<!-- FEATURE BOX #4 -->
		 					<div class="col">
		 						<div class="fbox-3 pc-15 mb-40 wow fadeInUp">

		 							<!-- Icon -->
									<div class="fbox-ico-center ico-rounded-lg ico-45 bg-tra-orange orange-color">
										<span class="flaticon-dollar"></span>
									</div>

									<!-- Text -->
									<div class="fbox-txt-center">

										<!-- Title -->
										<h5 class="h5-md" style="color: white">We Accept Crypto</h5>

										<!-- Text -->
										<p class="p-lg">We accept BTC, BTC Cash, Perfect Money and Ethereum as payment methods
										</p>

									</div>

		 						</div>
		 					</div>


		 					<!-- FEATURE BOX #5 -->
		 					<div class="col">
		 						<div class="fbox-3 pc-15 mb-40 wow fadeInUp">

		 							<!-- Icon -->
									<div class="fbox-ico-center ico-rounded-lg ico-45 bg-tra-yellow yellow-color">
										<span class="flaticon-user"></span>
									</div>

									<!-- Text -->
									<div class="fbox-txt-center">

										<!-- Title -->
										<h5 class="h5-md" style="color: white">Best Support</h5>

										<!-- Text -->
										<p class="p-lg">We are available 24/7, you can reach via live chat or send an email
										</p>

									</div>

		 						</div>
		 					</div>


		 					<!-- FEATURE BOX #6 -->
		 					<div class="col">
		 						<div class="fbox-3 pc-15 mb-40 wow fadeInUp">

		 							<div class="fbox-ico-center ico-rounded-lg ico-45 bg-tra-green green-color">
										<span class="flaticon-internet"></span>
									</div>

									<!-- Text -->
									<div class="fbox-txt-center">

										<!-- Title -->
										<h5 class="h5-md" style="color: white">We're Global</h5>

										<!-- Text -->
										<p class="p-lg">We are available in over 100+ countries worldwide
										</p>

									</div>

		 						</div>
		 					</div>


		 				</div>
					</div>    <!-- END FEATURES-3 WRAPPER -->


				</div>     <!-- End container -->
			</section>	<!-- END FEATURES-3 -->


			<section id="content-3" class="content-3 wide-60 content-section division" >
				<div class="container">


					<!-- TOP ROW -->
					<div class="top-row pb-50">
						<div class="row d-flex align-items-center">


							<!-- IMAGE BLOCK -->
							<div class="col-md-5 col-lg-6">
								<div class="img-block left-column wow fadeInRight">
									<img class="img-fluid" src="{{url('/')}}/asset/HTML/images/women-with-tab.png" alt="content-image">
								</div>
							</div>


							<!-- TEXT BLOCK -->
							<div class="col-md-7 col-lg-6">
								<div class="txt-block right-column wow fadeInLeft">

									<!-- Title -->
									<h3 class="h3-xl">Committed to top quality and results</h3>

									<!-- Text -->
									<p class="p-lg"> Varngard Capitals is an automated online investing platform created by a group of expert traders who specialize in forex and cryptocurrency trading on a variety of exchanges and markets. Adding value to a group of like-minded business people who are experts in Bitcoin mining. Our business has grown rapidly due to the expansion of the trading industry and mining processes, as well as the addition of new, top traders and miners.
									</p>

								</div>
							</div>	<!-- END TEXT BLOCK -->


						</div>
					</div>	<!-- END TOP ROW -->


					<!-- BOTTOM ROW -->
					<div class="bottom-row" style="background-color: #1d2330 !important; padding-top: 18px; border-radius: 10px">
						<div class="row d-flex align-items-center">

							<!-- CB WRAPPER -->
							<div class="col-lg-6 order-first order-lg-2">
								<div class="cb-wrapper">

									<!-- CB HOLDER -->
									<div class="cb-holder wow fadeInLeft">

										<!-- CB BOX #1 -->
										<div class="cb-single-box">
											<p class="p-lg cb-header">Total Number Of Investors</p>
											<h2 class="h2-title-xs statistic-number"><sup>+</sup><span class="" id="Total-Investor">784</span></h2>
											<p class="p-md mt-5 ico-10">
											</p>
										</div>

										<hr class="divider">

										<!-- CB BOX #2 -->
										<div class="cb-single-box">
											<ul class="simple-list">
												<li class="list-item">
													<p class="p-md">Total Number of active investors</p>
												</li>

												<li class="list-item">
													<p class="p-md">Join the number by registering and investing as low as 50$</p>
												</li>
											</ul>
										</div>

										<!-- CB BOX #3 -->
										<div class="cb-single-box cb-box-rounded bg-stateblue white-color mt-25">
											<h4 class="h4-lg" id="totalDays">878</h4>
											<p class="p-lg">Total Running Days</p>
										</div>

									</div>	<!-- END CB HOLDER -->

									<!-- CB SHAPE -->
									<div class="cb-shape-1">
										<img class="img-fluid" src="{{url('/')}}/asset/HTML/images/bg-shape-1.png" alt="content-image">
									</div>

									<!-- CB SHAPE -->
									<div class="cb-shape-2">
										<img class="img-fluid" src="{{url('/')}}/asset/HTML/images/bg-shape-2.png" alt="content-image">
									</div>

								</div>
							</div>	<!-- END CB WRAPPER -->
							<div class="col-lg-6 order-first order-lg-2">
								<div class="cb-wrapper">

									<!-- CB HOLDER -->
									<div class="cb-holder wow fadeInLeft">

										<!-- CB BOX #1 -->
										<div class="cb-single-box">
											<p class="p-lg cb-header">Total Deposited </p>
											<h2 class="h2-title-xs statistic-number"><sup>+</sup><span class="" id="Total-Deposited">7884</span></h2>

										</div>

										<hr class="divider">

										<!-- CB BOX #2 -->
										<div class="cb-single-box">
											<ul class="simple-list">
												<li class="list-item">
													<p class="p-md">Total Funds Deposited Since Start Day</p>
												</li>

												<li class="list-item">
													<p class="p-md">All Funds Are Well Accounted For And Transactions Properly Documented</p>
												</li>
											</ul>
										</div>

										<!-- CB BOX #3 -->
										<div class="cb-single-box cb-box-rounded bg-stateblue white-color mt-25">
											<h4 class="h4-lg">81%</h4>
											<p class="p-lg">Customer convertion rate</p>
										</div>

									</div>	<!-- END CB HOLDER -->

									<!-- CB SHAPE -->
									<div class="cb-shape-1">
										<img class="img-fluid" src="{{url('/')}}/asset/HTML/images/bg-shape-1.png" alt="content-image">
									</div>

									<!-- CB SHAPE -->
									<div class="cb-shape-2">
										<img class="img-fluid" src="{{url('/')}}/asset/HTML/images/bg-shape-2.png" alt="content-image">
									</div>

								</div>
							</div>	<!-- END CB WRAPPER -->
							<div class="col-lg-6 order-first order-lg-2">
								<div class="cb-wrapper">

									<!-- CB HOLDER -->
									<div class="cb-holder wow fadeInLeft">

										<!-- CB BOX #1 -->
										<div class="cb-single-box">
											<p class="p-lg cb-header">Total Withrawal </p>
											<h2 class="h2-title-xs statistic-number"><sup>+</sup><span class="" id="Total-With">7884</span></h2>

										</div>

										<hr class="divider">

										<!-- CB BOX #2 -->
										<div class="cb-single-box">
											<ul class="simple-list">
												<li class="list-item">
													<p class="p-md">Total Profits Gained By Active Members</p>
												</li>

												<li class="list-item">
													<p class="p-md">Latest Joined Memeber Updated Periodically </p>
												</li>
											</ul>
										</div>

										<!-- CB BOX #3 -->
										<div class="cb-single-box cb-box-rounded bg-stateblue white-color mt-25">
											<h4 class="h4-lg">Latest Member</h4>
											<p class="p-lg" > <span id="newUser"> </span> From <span id="newCount"></span> </p>
										</div>

									</div>	<!-- END CB HOLDER -->

									<!-- CB SHAPE -->
									<div class="cb-shape-1">
										<img class="img-fluid" src="{{url('/')}}/asset/HTML/images/bg-shape-1.png" alt="content-image">
									</div>

									<!-- CB SHAPE -->
									<div class="cb-shape-2">
										<img class="img-fluid" src="{{url('/')}}/asset/HTML/images/bg-shape-2.png" alt="content-image">
									</div>

								</div>
							</div>	<!-- END CB WRAPPER -->
							<div class="col-lg-6 order-first order-lg-2">
								<div class="cb-wrapper">

									<!-- CB HOLDER -->
									<div class="cb-holder wow fadeInLeft">

										<!-- CB BOX #1 -->
										<div class="cb-single-box">
											<p class="p-lg cb-header">Visitors Online | Logged In </p>
											<h2 class="h2-title-xs statistic-number"><sup></sup><span class="" id="loggedin">7884</span></h2>

										</div>

										<hr class="divider">

										<!-- CB BOX #3 -->
										<div class="cb-single-box cb-box-rounded bg-stateblue white-color mt-25">
											<h4 class="h4-lg"><span id="visitors"></span> Guests</h4>
											<p class="p-lg" >   </p>
										</div>

									</div>	<!-- END CB HOLDER -->

									<!-- CB SHAPE -->
									<div class="cb-shape-1">
										<img class="img-fluid" src="{{url('/')}}/asset/HTML/images/bg-shape-1.png" alt="content-image">
									</div>

									<!-- CB SHAPE -->
									<div class="cb-shape-2">
										<img class="img-fluid" src="{{url('/')}}/asset/HTML/images/bg-shape-2.png" alt="content-image">
									</div>

								</div>
							</div>	<!-- END CB WRAPPER -->


						</div>
					</div>	<!-- END BOTTOM ROW -->


				</div>	   <!-- End container -->
			</section>	<!-- END CONTENT-3 -->

			        <!-- Cert
			============================================= -->
			<section id="faqs-2" class="pb-60 faqs-section division">
				<div class="container">
				    <h3 class="h3-xl my-5" style="text-align:center;">Certificate Of Incorporation</h3>
				    <div class="row justify-content-center">
						<div class="col-md-10 col-lg-8">
						  <img class="img-fluid" src="{{url('/')}}/asset/images/Monotradester.jpg" alt="content-image">
						 </div>
					</div>
			    </div>
		    </section>

        <!-- FAQs-2
			============================================= -->
			<section id="faqs-2" class="pb-60 faqs-section division">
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


  <!-- CONTENT-6
			============================================= -->
			{{-- <section style="background-image:linear-gradient(rgba(0, 0, 0, 0.527),#1d2330) , url({{url('/')}}/asset/HTML/images/aboutz.jpg);" id="content-6" class="content-6 bg-03 wide-60 content-section division">
			 	<div class="container">
			 		<div class="row d-flex align-items-center">


			 			<!-- TEXT BLOCK -->
			 			<div class="col-md-6 col-lg-5">
			 				<div class="txt-block left-column white-color wow fadeInRight">

			 					<!-- Title -->
								<h3 class="h3-xl">One brilliant idea for every client</h3>



								<!-- Button -->
								<a href="#pricing-3" class="btn btn-skyblue tra-white-hover">Let's Get Started</a>

					 		</div>
					 	</div>


			 			<!-- IMAGE BLOCK -->
						<div class="col-md-6 col-lg-7">
							<div class="img-block right-column wow fadeInLeft">
								<img class="img-fluid" src="{{url('/')}}/asset/HTML/images/banner-img3.png" alt="content-image">
							</div>
						</div>


					</div>     <!-- End row -->
			 	</div>      <!-- End container -->
			</section> --}}
            	 <!-- END CONTENT-6 -->




	<!-- STATISTIC-3
			============================================= -->
			<section style="background-image:linear-gradient(rgba(0, 0, 0, 0.527),#1d2330) , url({{url('/')}}/asset/HTML/images/Imagesvc.jpg)" id="statistic-3" class="bg-01 statistic-section division">
				<div class="container white-color">
					<div class="statistic-3-wrapper text-center pc-20">
						<div class="row row-cols-1 row-cols-sm-2 row-cols-md-4">


							<!-- STATISTIC BLOCK #1 -->
							<div class="col">
								<div class="statistic-block mb-40 wow fadeInUp">

									<!-- Icon  -->
									<div class="statistic-ico ico-60">
										<span class="flaticon-click-1"></span>
									</div>

									<!-- Text -->
									<h3 class="h3-md statistic-number">{{$ui->total_assets}}<span class=""></span></h3>
									<p class="p-md">Total Assets</p>

								</div>
							</div>


							<!-- STATISTIC BLOCK #2 -->
							<div class="col">
								<div class="statistic-block mb-40 wow fadeInUp">

									<!-- Icon  -->
									<div class="statistic-ico ico-60">
										<span class="flaticon-user"></span>
									</div>

									<!-- Text -->
									<h3 class="h3-md statistic-number">{{$ui->experience}}<span class=""></span></h3>
									<p class="p-md txt-400">Years of experience</p>

								</div>
							</div>


							<!-- STATISTIC BLOCK #3 -->
							<div class="col">
								<div class="statistic-block mb-40 wow fadeInUp">

									<!-- Icon  -->
									<div class="statistic-ico ico-60">
										<span class="flaticon-shuttle"></span>
									</div>

									<!-- Text -->
									<h3 class="h3-md statistic-number">{{$ui->traders}}<span class=""></span></h3>
									<p class="p-md txt-400">Qualified Traders</p>

								</div>
							</div>


							<!-- STATISTIC BLOCK #4 -->
							<div class="col">
								<div class="statistic-block mb-40 wow fadeInUp">

									<!-- Icon  -->
									<div class="statistic-ico ico-60">
										<span class="flaticon-internet"></span>
									</div>

									<!-- Text -->
									<h3 class="h3-md statistic-number"><span class="count-element">{{$ui->countries}}</span></h3>
									<p class="p-md txt-400">Countries supported</p>

								</div>
							</div>


						</div>    <!-- End row -->
					</div>    <!-- End statistic-3-wrapper -->
				</div>	   <!-- End container -->
			</section>	<!-- END STATISTIC-3 -->



        <div class="transaction">
            <div class="container">
                <div class="row justify-content-center">
						<div class="col-lg-10 col-xl-8">
							<div class="section-title title-01 mb-70">

								<!-- Title -->
								<h2 class="h2-xs">Latest Transactions</h2>


							</div>
						</div>
					</div>
                <div class="row">
                    <div class="col-xl-6 col-lg-6">
                        <div class="single-transaction">
                            <div class="table-title" style="background: black;padding: 10px;">
                                <h3 style="text-align:center; color:white">Latest Deposits</h3>
                            </div>
                            <div class="parent-table">
                                <table class="table">
                                    <tr>
                                        <th>User</th>
                                        <th>Amount</th>
                                        <th>Gateway</th>
                                    </tr>
                                    <tbody id="dep-table">
                                    </tbody>
                                    <tbody>

                                        @foreach($deposits as $item)
                                            <tr>
                                                <td>{{ App\Models\User::find($item->user_id)->username }}</td>
                                                <td>${{$item->amount}}</td>
                                                <td>{{ App\Models\Gateway::find($item->gateway_id)->name }} </td>
                                            </tr>
                                            @if($loop->index < 3)
                                                @break
                                            @endif
                                        @endforeach

                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-6 col-lg-6">
                        <div class="single-transaction">
                            <div class="table-title" style="background: black;padding: 10px;">
                                <h3 style="text-align:center; color:white">Latest Withdrawals</h3>
                            </div>
                            <div class="parent-table">
                                <table class="table">
                                    <tr>
                                        <th>User</th>
                                        <th>Amount</th>
                                        <th>Gateway</th>
                                    </tr>
                                    <tbody id="with-table">
                                    </tbody>
                                    <tbody>
                                        @foreach($withdraw as $item)
                                            <tr>
                                                <td>{{ App\Models\User::find($item->user_id)->username }}</td>
                                                <td>${{$item->amount}}</td>
                                                <td>{{ App\Models\Withdrawm::find($item->coin_id)->method }} </td>
                                            </tr>
                                            @if($loop->index < 3)
                                                @break
                                            @endif
                                        @endforeach

                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>


                </div>
            </div>
        </div>


	<!-- FEATURES-1
			============================================= -->
			{{-- <section style="background-color: #1d2330 !important;" id="features-1" class="bg-snow pt-60 pb-60 features-section division">
				<div class="container">


					<!-- SECTION TITLE -->
					<div class="row justify-content-center">
						<div class="col-lg-10 col-xl-8">
							<div class="section-title title-01 mb-70">

								<!-- Title -->
								<h2 class="h2-xs">The most trusted cryptocurrency platform</h2>

								<!-- Text -->
								<p class="p-xl">Here are a few reasons why you should choose us
								</p>

							</div>
						</div>
					</div>


					<!-- FEATURES-1 WRAPPER -->
					<div class="fbox-1-wrapper text-center">
						<div class="row row-cols-1 row-cols-md-2 row-cols-lg-4">



                    @foreach($service as $services)
		 					<!-- FEATURE BOX #2 -->
		 					<div class="col">
		 						<div class="fbox-1 mb-40 wow fadeInUp">

		 							<!-- Icon -->
									<div class="fbox-ico-center ico-65">
										<span style="font-size: 92px" class="fa fa-{{$services->icon}}"></span>
									</div>

									<!-- Text -->
									<div class="fbox-txt-center">

										<!-- Title -->
										<h5 class="h5-sm">{{$services->title}}</h5>

										<!-- Text -->
										<p class="p-lg">{{$services->details}}</p>

									</div>

		 						</div>
		 					</div>
                    @endforeach




		 				</div>
					</div>    <!-- END FEATURES-1 WRAPPER -->


				</div>     <!-- End container -->
			</section>	 --}}
            <!-- END FEATURES-1 -->


<!-- CONTENT-2
			============================================= -->
			<section id="content-2" class="content-2 wide-60 content-section division">
				<div class="container">
					<div class="row d-flex align-items-center">


						<!-- IMAGE BLOCK -->
						<div class="col-md-5 col-lg-6">
							<div class="rel img-block left-column video-preview wow fadeInRight">
								<!-- Preview Image -->
			 					<img class="img-fluid" src="{{url('/')}}/asset/images/{{$ui->s7_image}}" alt="video-preview">

							</div>
						</div>


						<!-- TEXT BLOCK -->
						<div class="col-md-7 col-lg-6">
							<div class="txt-block right-column wow fadeInLeft">

								<!-- Title -->
								<h3 class="h3-xl">{{$ui->s6_title}}</h3>

								<!-- List -->
								<ul class="simple-list">

									<li class="list-item">
										<p class="p-lg">{{$ui->s6_body}}
										</p>
									</li>
								</ul>

							</div>
						</div>	<!-- END TEXT BLOCK -->


					</div>	   <!-- End row -->
				</div>	   <!-- End container -->
			</section>	<!-- END CONTENT-2 -->



<div class="pt-100"></div>




			<!-- TESTIMONIALS-1
			============================================= -->
			  @if(count($review)>0)
			<section style="background-color: #1d2330 !important;" id="reviews-1" class="bg-whitesmoke-gradient wide-100 reviews-section division">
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



@if(count($posts)>0)
<!--<section style="margin-top: 100px" id="blog-list" class="wow soneFadeUp">-->
<!--    <div class="container">-->
<!--        <div class="section-title flex_center_betwen">-->
<!--            <div class="title_l">-->
<!--                <span class="sub-title"><h3 class="h3-xl">News & Cases</h3></span>-->
<!--                <h5 class="">Latest posts</h5>-->
<!--            </div>-->
<!--            <div class="show_more_b">-->
<!--                <a href="{{route('blog')}}" class="sone-btn">Read All Posts</a>-->
<!--            </div>-->
<!--        </div>-->
<!--        <div class="row">-->
<!--        @foreach($posts as $vblog)-->
<!--            <div class="col-lg-4 col-md-6">-->
<!--                <article class="blog-post">-->
<!--                    <div class="feature-image"><a href="{{url('/')}}/single/{{$vblog->id}}/{{str_slug($vblog->title)}}"><img src="{{url('/')}}/asset/thumbnails/{{$vblog->image}}" alt="blog-thumb"></a></div>-->
<!--                    <div class="blog-content">-->
<!--                        <ul class="post-meta">-->
<!--                            <li>{{date("M j, Y", strtotime($vblog->created_at))}}</li>-->
<!--                        </ul>-->
<!--                        <h3 class="entry-title"><a href="{{url('/')}}/single/{{$vblog->id}}/{{str_slug($vblog->title)}}">{!!  str_limit($vblog->title, 60);!!}..</a></h3>-->
<!--                </article>-->
<!--            </div>-->
<!--        @endforeach-->
<!--        </div>-->
<!--    </div>-->
<!--</section>-->
@endif


	<!-- FEATURES-5
			============================================= -->
			<section id="features-5" class="pt-80 pb-60 features-section division">
				<div class="container">


					<!-- SECTION TITLE -->
					<div class="row justify-content-center">
						<div class="col-lg-10 col-xl-8">
							<div class="section-title title-01 mb-80">

								<!-- Text -->
								<h3 class="h3-xl">Don’t hesitate to contact us for<br>any information.
								</h3>

							</div>
						</div>
					</div>


					<!-- FEATURES-5 WRAPPER -->
			 		<div class="fbox-5-wrapper text-center">
			 			<div class="row row-cols-1 row-cols-md-3">


		 					<!-- FEATURE BOX #1 -->
		 					<div class="col">
		 						<div class="fbox-5 mb-40 wow fadeInUp">

									<!-- Icon -->
									<div class="ico-rounded-lg ico-45 bg-tra-green green-color">
										<span class="flaticon-placeholder"></span>
									</div>

									<!-- Title -->
									<h5 class="h5-md">Our Location</h5>

									<!-- Text -->
									<p class="p-lg">{{$set->address}}
									</p>

		 						</div>
		 					</div>


		 					<!-- FEATURE BOX #2 -->
		 					<div class="col">
		 						<div style="background-color: #1d2330 !important;" class="fbox-5 bg-white mb-40 wow fadeInUp">

									<!-- Icon -->
									<div class="ico-rounded-lg ico-45 bg-tra-purple purple-color">
										<span class="flaticon-chat"></span>
									</div>

									<!-- Title -->
									<h5 class="h5-md" style="color:white">Email & Phone</h5>

									<!-- Text -->
									<p class="p-lg" style="color:white">{{$set->email}}
									</p>
									<p class="p-lg" style="color:white">{{$set->mobile}}
									</p>


		 						</div>
		 					</div>


		 					<!-- FEATURE BOX #3 -->
		 					<div class="col">
		 						<div class="fbox-5 mb-40 wow fadeInUp">

									<!-- Icon -->
									<div class="ico-rounded-lg ico-45 bg-tra-orange orange-color">
										<span class="flaticon-chat-2"></span>
									</div>

									<!-- Title -->
									<h5 class="h5-md">Get In Touch</h5>

									<!-- Text -->
									<p class="p-lg">Also find us social media below</p>
                <ul style="display: flex; justify-content:center; margin-top: 15px;" class="social-link">
                    @foreach($social as $socials)
                        @if(!empty($socials->value))
                    <li><a href="{{$socials->value}}" ><i class="fab fa-{{$socials->type}}"></i></a></li>
                        @endif
                    @endforeach
                </ul>
		 						</div>
		 					</div>


				 		</div>  <!-- End row -->
				 	</div>	<!-- END FEATURES-5 WRAPPER -->


				</div>	   <!-- End container -->
			</section>	<!-- END FEATURES-5 -->



<!--<section class="call-to-action" style="background-image: linear-gradient(19deg, #21D4FD 0%, #1359f7 100%);" id="subscribe">-->
<!--    <div class="container">-->
<!--        <div class="row align-items-center">-->
<!--            <div class="col-lg-5">-->
<!--                <div class="call-to-action-content">-->
<!--                    <h2 class="title">Join The Community — It's Free</h2>-->
<!--                    <p>Sign up for our weekly industry updates, insider perspectives and in-depth market analysis.</p>-->
<!--                </div>-->
<!--            </div>-->
<!--            <div class="col-lg-7">-->
<!--                <form action="{{url('subscribe')}}" method="post" class="call-to-action-form">-->
<!--                    @csrf-->
<!--                    <div class="call-to-action-inner">-->
<!--                        <input type="email" name="email" class="form-control" placeholder="Enter your Email" required> -->
<!--                        <button type="submit"  class="call-to-action-submit">-->
<!--                            <span>Subscribe</span> -->
<!--                        </button>-->
<!--                    </div>-->
<!--                </form>-->
<!--            </div>-->
<!--        </div>-->
<!--    </div>-->
<!--</section>-->

 <!-- payment begin-->


 <!-- BRANDS-1
			============================================= -->
			<div id="brands-1" class="pb-100 brands-section division">
				<div class="container">


					<!-- BRANDS TITLE -->
					<div class="row justify-content-center pb-100">
						<div class="col-lg-8">
							<div class="brands-title text-center">
								<h3 class="h3-xl">Payment We Accept</h3>
							</div>
						</div>
					</div>


					<!-- Brands Carousel -->
					<div class="row">
						<div class="col text-center">
						    We accept BTC, Ethereum, XRP, TRX, and payments through Binance, Blockchain and Perfect Money
							<!--<div class="owl-carousel brands-carousel">-->


								<!-- BRAND LOGO IMAGE -->
							<!--	<div class="brand-logo">-->
							<!--		<img class="img-fluid" src="https://www.flaticon.com/svg/static/icons/svg/899/899117.svg" alt="brand-logo" />-->
							<!--	</div>-->

								<!-- BRAND LOGO IMAGE -->
							<!--	<div class="brand-logo">-->
							<!--		<img class="img-fluid" src="https://www.flaticon.com/svg/static/icons/svg/2586/2586005.svg" alt="brand-logo" />-->
							<!--	</div>-->

								<!-- BRAND LOGO IMAGE -->
							<!--	<div class="brand-logo">-->
							<!--		<img class="img-fluid" src="https://logos-download.com/wp-content/uploads/2019/11/Perfect_Money_Logo-700x700.png" alt="brand-logo" />-->
							<!--	</div>-->

								<!-- BRAND LOGO IMAGE -->
							<!--	<div class="brand-logo">-->
							<!--		<img class="img-fluid" src="https://hyip.tools/wp-content/uploads/2019/10/coinpayment.jpg" alt="brand-logo" />-->
							<!--	</div>-->

								<!-- BRAND LOGO IMAGE -->
							<!--	<div class="brand-logo">-->
							<!--		<img class="img-fluid" src="http://assets.stickpng.com/images/5a521f8f2f93c7a8d5137fcd.png" alt="brand-logo">-->
							<!--	</div>-->

								<!-- BRAND LOGO IMAGE -->
							<!--	<div class="brand-logo">-->
							<!--		<img class="img-fluid" src="https://i0.wp.com/cryptohustle.com/wp-content/uploads/2018/08/binance_icon.png" alt="brand-logo" />-->
							<!--	</div>-->

								<!-- BRAND LOGO IMAGE -->
							<!--	<div class="brand-logo">-->
							<!--		<img class="img-fluid" src="https://cdn.freebiesupply.com/logos/large/2x/blockchain-logo-png-transparent.png" alt="brand-logo" />-->
							<!--	</div>-->


							<!--</div>-->
						</div>
					</div>	<!-- End Brands Carousel -->


				</div>	    <!-- End container -->
			</div>	<!-- END BRANDS-1 -->

<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2780.3795262536746!2d15.931946075715125!3d45.82368347108211!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x4765d0d4f98c8c3b%3A0x7c22905528eaf250!2s%C4%8Crnomerec%20133-127%2C%2010000%2C%20Zagreb%2C%20Croatia!5e0!3m2!1sen!2sng!4v1738879701230!5m2!1sen!2sng" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>

 <script type="text/javascript" src="https://files.coinmarketcap.com/static/widget/coinPriceBlock.js"></script><div id="coinmarketcap-widget-coin-price-block" coins="1,1027,825,2010,74,52,6724,1958,1839,5994,7186,7791,9693,9816" currency="USD" theme="dark" transparent="false" show-symbol-logo="true"></div>
{{-- <div style="height:492px; background-color: #1D2330; overflow:hidden; box-sizing: border-box; border: 1px solid #282E3B; border-radius: 4px; text-align: right; line-height:14px; font-size: 12px; font-feature-settings: normal; text-size-adjust: 100%; box-shadow: inset 0 -20px 0 0 #262B38; padding: 0px; margin: 0px; width: 100%;"><div style="height:472px; padding:0px; margin:0px; width: 100%;"><iframe src="https://widget.coinlib.io/widget?type=full_v2&theme=dark&cnt=15&pref_coin_id=1505&graph=yes" width="100%" height="468px" scrolling="auto" marginwidth="0" marginheight="0" frameborder="0" border="0" style="border:0;margin:0;padding:0;"></iframe></div><div style="color: #626B7F; line-height: 14px; font-weight: 400; font-size: 11px; box-sizing: border-box; padding: 2px 6px; width: 100%; font-family: Verdana, Tahoma, Arial, sans-serif;"><a href="https://coinlib.io" target="_blank" style="font-weight: 500; color: #626B7F; text-decoration:none; font-size:11px">Cryptocurrency Prices</a>&nbsp;by Coinlib</div></div>
<div style="height:560px; background-color: #1D2330; overflow:hidden; box-sizing: border-box; border: 1px solid #282E3B; border-radius: 4px; text-align: right; line-height:14px; font-size: 12px; font-feature-settings: normal; text-size-adjust: 100%; box-shadow: inset 0 -20px 0 0 #262B38;padding:1px;padding: 0px; margin: 0px; width: 100%;"><div style="height:540px; padding:0px; margin:0px; width: 100%;"><iframe src="https://widget.coinlib.io/widget?type=chart&theme=dark&coin_id=859&pref_coin_id=1505" width="100%" height="536px" scrolling="auto" marginwidth="0" marginheight="0" frameborder="0" border="0" style="border:0;margin:0;padding:0;line-height:14px;"></iframe></div><div style="color: #626B7F; line-height: 14px; font-weight: 400; font-size: 11px; box-sizing: border-box; padding: 2px 6px; width: 100%; font-family: Verdana, Tahoma, Arial, sans-serif;"><a href="https://coinlib.io" target="_blank" style="font-weight: 500; color: #626B7F; text-decoration:none; font-size:11px">Cryptocurrency Prices</a>&nbsp;by Coinlib</div></div> --}}

<script>



$(document).ready(function() {

    // let vid = document.getElementById("myVideo");
    // vid.onplay = function() {
    //     if (vid.requestFullscreen) {
    //         vid.requestFullscreen();
    //       } else if (vid.webkitRequestFullscreen) { /* Safari */
    //         vid.webkitRequestFullscreen();
    //       } else if (vid.msRequestFullscreen) { /* IE11 */
    //         vid.msRequestFullscreen();
    //     }
    // }
    // JavaScript program to illustrate
    // calculation of no. of days between two date

    // To set two dates to two variables
    var date1 = new Date("06/30/2017");
    var date2 = new Date();

    // To calculate the time difference of two dates
    var Difference_In_Time = date2.getTime() - date1.getTime();

    // To calculate the no. of days between two dates
    var Difference_In_Days = Math.floor(Difference_In_Time / (1000 * 3600 * 24));

    //To display the final no. of days (result)
    $('#totalDays').text( numeral(Difference_In_Days).format('0,0'));

    //Total Investors
    $('#Total-Investor').html(numeral(678530+(Difference_In_Days/2)).format('0,0') );

    //Total Deposits
    $('#Total-Deposited').text( numeral(663358 + (Difference_In_Days*1.5) ).format('$0,0') );

    //Total With
    $('#Total-With').text( numeral(2754854 + (Difference_In_Days*1.5) ).format('$0,0') );

	const users = [
	{
		"name": "Scarlet Camacho",
		"deposit": 1769,
		"withdrawal": 4275,
		"gained": "$96.51",
		"country": "French Guiana"
	},
	{
		"name": "Tiger Pollard",
		"deposit": 4529,
		"withdrawal": 5147,
		"gained": "$58.10",
		"country": "Ukraine"
	},
	{
		"name": "Kevyn Marks",
		"deposit": 159,
		"withdrawal": 6266,
		"gained": "$59.93",
		"country": "Guinea-Bissau"
	},
	{
		"name": "Rooney Sexton",
		"deposit": 2452,
		"withdrawal": 8219,
		"gained": "$47.83",
		"country": "New Zealand"
	},
	{
		"name": "Lionel Rowe",
		"deposit": 7676,
		"withdrawal": 9164,
		"gained": "$7.95",
		"country": "Sierra Leone"
	},
	{
		"name": "Ulysses Rivers",
		"deposit": 6075,
		"withdrawal": 9547,
		"gained": "$48.65",
		"country": "Cyprus"
	},
	{
		"name": "Melanie Moreno",
		"deposit": 6158,
		"withdrawal": 6939,
		"gained": "$9.08",
		"country": "French Southern Territories"
	},
	{
		"name": "Zephania Stark",
		"deposit": 3259,
		"withdrawal": 8918,
		"gained": "$71.18",
		"country": "Saint Pierre and Miquelon"
	},
	{
		"name": "Michelle Cummings",
		"deposit": 3958,
		"withdrawal": 4119,
		"gained": "$45.31",
		"country": "Sweden"
	},
	{
		"name": "Vance Gaines",
		"deposit": 5284,
		"withdrawal": 6733,
		"gained": "$35.98",
		"country": "Georgia"
	},
	{
		"name": "Melinda Sanchez",
		"deposit": 8450,
		"withdrawal": 511,
		"gained": "$91.02",
		"country": "Syria"
	},
	{
		"name": "Glenna Gutierrez",
		"deposit": 5262,
		"withdrawal": 8526,
		"gained": "$59.45",
		"country": "Gibraltar"
	},
	{
		"name": "Astra Schwartz",
		"deposit": 7573,
		"withdrawal": 9124,
		"gained": "$45.27",
		"country": "Bermuda"
	},
	{
		"name": "Nerea Pacheco",
		"deposit": 7782,
		"withdrawal": 9695,
		"gained": "$62.49",
		"country": "Turks and Caicos Islands"
	},
	{
		"name": "Rinah Chaney",
		"deposit": 7597,
		"withdrawal": 2184,
		"gained": "$49.34",
		"country": "Tunisia"
	},
	{
		"name": "Tanya Lamb",
		"deposit": 5121,
		"withdrawal": 6220,
		"gained": "$47.46",
		"country": "Greece"
	},
	{
		"name": "Lawrence Norris",
		"deposit": 6386,
		"withdrawal": 1234,
		"gained": "$73.54",
		"country": "Iceland"
	},
	{
		"name": "Suki Hayes",
		"deposit": 7012,
		"withdrawal": 7708,
		"gained": "$69.63",
		"country": "Slovakia"
	},
	{
		"name": "Hammett Frank",
		"deposit": 9584,
		"withdrawal": 2041,
		"gained": "$25.68",
		"country": "Virgin Islands, British"
	},
	{
		"name": "Cain Guerra",
		"deposit": 8884,
		"withdrawal": 9961,
		"gained": "$53.41",
		"country": "Suriname"
	},
	{
		"name": "Robert Cain",
		"deposit": 4128,
		"withdrawal": 1407,
		"gained": "$94.15",
		"country": "Finland"
	},
	{
		"name": "Kalia Sherman",
		"deposit": 7892,
		"withdrawal": 4677,
		"gained": "$97.35",
		"country": "Cayman Islands"
	},
	{
		"name": "Ronan Barber",
		"deposit": 6641,
		"withdrawal": 7771,
		"gained": "$77.85",
		"country": "Montenegro"
	},
	{
		"name": "Samson Lott",
		"deposit": 8023,
		"withdrawal": 7927,
		"gained": "$33.07",
		"country": "Christmas Island"
	},
	{
		"name": "Abraham Gill",
		"deposit": 5585,
		"withdrawal": 5362,
		"gained": "$51.64",
		"country": "Georgia"
	},
	{
		"name": "Pearl Wells",
		"deposit": 3331,
		"withdrawal": 8713,
		"gained": "$38.10",
		"country": "Uzbekistan"
	},
	{
		"name": "Evangeline Burgess",
		"deposit": 541,
		"withdrawal": 1058,
		"gained": "$20.04",
		"country": "Belgium"
	},
	{
		"name": "Blake Hodges",
		"deposit": 9851,
		"withdrawal": 7678,
		"gained": "$98.84",
		"country": "Brazil"
	},
	{
		"name": "Mercedes Bridges",
		"deposit": 4509,
		"withdrawal": 1524,
		"gained": "$17.38",
		"country": "Virgin Islands, United States"
	},
	{
		"name": "Zeus Cooper",
		"deposit": 9651,
		"withdrawal": 8063,
		"gained": "$29.89",
		"country": "Macedonia"
	},
	{
		"name": "Buffy Miller",
		"deposit": 5638,
		"withdrawal": 6292,
		"gained": "$54.90",
		"country": "Korea, South"
	},
	{
		"name": "Thaddeus Sharp",
		"deposit": 5670,
		"withdrawal": 2122,
		"gained": "$68.32",
		"country": "Tokelau"
	},
	{
		"name": "Callum Snyder",
		"deposit": 6363,
		"withdrawal": 3220,
		"gained": "$52.46",
		"country": "Finland"
	},
	{
		"name": "Lewis Holden",
		"deposit": 6301,
		"withdrawal": 7073,
		"gained": "$52.66",
		"country": "Haiti"
	},
	{
		"name": "Tatyana Buck",
		"deposit": 9923,
		"withdrawal": 1118,
		"gained": "$50.53",
		"country": "Australia"
	},
	{
		"name": "Ramona Raymond",
		"deposit": 283,
		"withdrawal": 8234,
		"gained": "$19.39",
		"country": "South Sudan"
	},
	{
		"name": "Chancellor Mooney",
		"deposit": 7436,
		"withdrawal": 598,
		"gained": "$26.73",
		"country": "Indonesia"
	},
	{
		"name": "Martha Petersen",
		"deposit": 9791,
		"withdrawal": 9514,
		"gained": "$63.10",
		"country": "Mexico"
	},
	{
		"name": "Wayne Bowers",
		"deposit": 3145,
		"withdrawal": 8676,
		"gained": "$18.44",
		"country": "Sweden"
	},
	{
		"name": "Xenos Bartlett",
		"deposit": 6748,
		"withdrawal": 3833,
		"gained": "$33.84",
		"country": "Tokelau"
	},
	{
		"name": "Keegan Hess",
		"deposit": 394,
		"withdrawal": 8833,
		"gained": "$70.65",
		"country": "Namibia"
	},
	{
		"name": "Molly Morin",
		"deposit": 8106,
		"withdrawal": 2116,
		"gained": "$68.96",
		"country": "Sweden"
	},
	{
		"name": "Reece Sosa",
		"deposit": 1880,
		"withdrawal": 9933,
		"gained": "$62.74",
		"country": "Romania"
	},
	{
		"name": "Karen Kidd",
		"deposit": 6612,
		"withdrawal": 5340,
		"gained": "$37.25",
		"country": "Comoros"
	},
	{
		"name": "Gillian Mccray",
		"deposit": 1214,
		"withdrawal": 9624,
		"gained": "$76.93",
		"country": "Laos"
	},
	{
		"name": "Moses Leon",
		"deposit": 581,
		"withdrawal": 3458,
		"gained": "$84.80",
		"country": "Belize"
	},
	{
		"name": "Ruth Bush",
		"deposit": 562,
		"withdrawal": 4999,
		"gained": "$70.21",
		"country": "Virgin Islands, British"
	},
	{
		"name": "Cynthia Spears",
		"deposit": 2366,
		"withdrawal": 2929,
		"gained": "$96.14",
		"country": "Tanzania"
	},
	{
		"name": "Wyatt Fisher",
		"deposit": 5144,
		"withdrawal": 1305,
		"gained": "$33.42",
		"country": "Egypt"
	},
	{
		"name": "Kermit Sloan",
		"deposit": 5302,
		"withdrawal": 5700,
		"gained": "$4.34",
		"country": "Italy"
	},
	{
		"name": "Duncan Berg",
		"deposit": 2606,
		"withdrawal": 318,
		"gained": "$30.05",
		"country": "Norfolk Island"
	},
	{
		"name": "Brennan Russo",
		"deposit": 9863,
		"withdrawal": 1739,
		"gained": "$72.10",
		"country": "Andorra"
	},
	{
		"name": "Carolyn Flores",
		"deposit": 3398,
		"withdrawal": 8708,
		"gained": "$59.91",
		"country": "United States"
	},
	{
		"name": "Clinton Preston",
		"deposit": 4120,
		"withdrawal": 4870,
		"gained": "$66.94",
		"country": "New Zealand"
	},
	{
		"name": "Eden Lynch",
		"deposit": 8565,
		"withdrawal": 5828,
		"gained": "$88.07",
		"country": "Angola"
	},
	{
		"name": "Michelle Marsh",
		"deposit": 4794,
		"withdrawal": 8215,
		"gained": "$27.99",
		"country": "Lithuania"
	},
	{
		"name": "Chancellor Cameron",
		"deposit": 877,
		"withdrawal": 8440,
		"gained": "$61.03",
		"country": "New Caledonia"
	},
	{
		"name": "Brennan Guy",
		"deposit": 7082,
		"withdrawal": 5918,
		"gained": "$19.36",
		"country": "China"
	},
	{
		"name": "Paul Maynard",
		"deposit": 6718,
		"withdrawal": 6603,
		"gained": "$42.92",
		"country": "Cameroon"
	},
	{
		"name": "Hedley Mccray",
		"deposit": 1924,
		"withdrawal": 2925,
		"gained": "$68.24",
		"country": "Senegal"
	},
	{
		"name": "Byron Lopez",
		"deposit": 8962,
		"withdrawal": 4509,
		"gained": "$89.98",
		"country": "Tokelau"
	},
	{
		"name": "Yasir Massey",
		"deposit": 1764,
		"withdrawal": 9566,
		"gained": "$2.86",
		"country": "Samoa"
	},
	{
		"name": "Whilemina Padilla",
		"deposit": 1201,
		"withdrawal": 8835,
		"gained": "$56.21",
		"country": "Ecuador"
	},
	{
		"name": "Lysandra Durham",
		"deposit": 2112,
		"withdrawal": 1282,
		"gained": "$32.59",
		"country": "Poland"
	},
	{
		"name": "Robert Briggs",
		"deposit": 8511,
		"withdrawal": 614,
		"gained": "$30.10",
		"country": "Palau"
	},
	{
		"name": "Breanna Davenport",
		"deposit": 1773,
		"withdrawal": 5841,
		"gained": "$96.29",
		"country": "Cuba"
	},
	{
		"name": "Thane Flores",
		"deposit": 1854,
		"withdrawal": 4264,
		"gained": "$99.05",
		"country": "Mongolia"
	},
	{
		"name": "Chelsea Hester",
		"deposit": 9662,
		"withdrawal": 635,
		"gained": "$78.82",
		"country": "Mauritius"
	},
	{
		"name": "Harper Alvarez",
		"deposit": 5768,
		"withdrawal": 8773,
		"gained": "$5.07",
		"country": "Mauritius"
	},
	{
		"name": "Violet Beard",
		"deposit": 2627,
		"withdrawal": 2790,
		"gained": "$86.70",
		"country": "Tokelau"
	},
	{
		"name": "Emily Foreman",
		"deposit": 1467,
		"withdrawal": 3974,
		"gained": "$1.56",
		"country": "Mali"
	},
	{
		"name": "Blair Holden",
		"deposit": 6607,
		"withdrawal": 1092,
		"gained": "$5.87",
		"country": "Pitcairn Islands"
	},
	{
		"name": "Stephanie Robles",
		"deposit": 9807,
		"withdrawal": 6674,
		"gained": "$47.14",
		"country": "Saint Helena, Ascension and Tristan da Cunha"
	},
	{
		"name": "Sigourney Campos",
		"deposit": 4882,
		"withdrawal": 5325,
		"gained": "$54.44",
		"country": "Angola"
	},
	{
		"name": "Phillip Pittman",
		"deposit": 7956,
		"withdrawal": 5163,
		"gained": "$63.13",
		"country": "Romania"
	},
	{
		"name": "Jerry Blevins",
		"deposit": 5811,
		"withdrawal": 9902,
		"gained": "$48.17",
		"country": "Moldova"
	},
	{
		"name": "Yardley Delacruz",
		"deposit": 5734,
		"withdrawal": 6309,
		"gained": "$25.94",
		"country": "Myanmar"
	},
	{
		"name": "Solomon Villarreal",
		"deposit": 3720,
		"withdrawal": 7882,
		"gained": "$31.58",
		"country": "South Africa"
	},
	{
		"name": "Kasimir Harrison",
		"deposit": 101,
		"withdrawal": 5712,
		"gained": "$2.03",
		"country": "Kyrgyzstan"
	},
	{
		"name": "Griffith Wolfe",
		"deposit": 2759,
		"withdrawal": 1986,
		"gained": "$22.15",
		"country": "Cyprus"
	},
	{
		"name": "Quinn Fowler",
		"deposit": 5867,
		"withdrawal": 9845,
		"gained": "$37.28",
		"country": "Croatia"
	},
	{
		"name": "Donovan Benjamin",
		"deposit": 9626,
		"withdrawal": 2845,
		"gained": "$71.81",
		"country": "Cuba"
	},
	{
		"name": "Abdul Conner",
		"deposit": 8773,
		"withdrawal": 6711,
		"gained": "$39.27",
		"country": "Honduras"
	},
	{
		"name": "Kamal Peterson",
		"deposit": 9225,
		"withdrawal": 2943,
		"gained": "$60.83",
		"country": "Palau"
	},
	{
		"name": "Dieter Holland",
		"deposit": 8541,
		"withdrawal": 4167,
		"gained": "$9.09",
		"country": "Azerbaijan"
	},
	{
		"name": "Kylynn Ortega",
		"deposit": 8152,
		"withdrawal": 8038,
		"gained": "$68.43",
		"country": "Bhutan"
	},
	{
		"name": "Kelsey Crosby",
		"deposit": 9094,
		"withdrawal": 5958,
		"gained": "$83.32",
		"country": "Palestine, State of"
	},
	{
		"name": "Sloane Cardenas",
		"deposit": 4036,
		"withdrawal": 4645,
		"gained": "$28.80",
		"country": "Thailand"
	},
	{
		"name": "Flavia Rodriguez",
		"deposit": 5316,
		"withdrawal": 3458,
		"gained": "$9.31",
		"country": "Martinique"
	},
	{
		"name": "Preston Dejesus",
		"deposit": 8926,
		"withdrawal": 2789,
		"gained": "$12.96",
		"country": "Macao"
	},
	{
		"name": "Veda Keller",
		"deposit": 2031,
		"withdrawal": 4431,
		"gained": "$74.14",
		"country": "Ghana"
	},
	{
		"name": "Mariko Guy",
		"deposit": 8188,
		"withdrawal": 3355,
		"gained": "$4.51",
		"country": "Nepal"
	},
	{
		"name": "Angela Calhoun",
		"deposit": 1851,
		"withdrawal": 8498,
		"gained": "$14.31",
		"country": "Egypt"
	},
	{
		"name": "Ursa Harding",
		"deposit": 7893,
		"withdrawal": 2390,
		"gained": "$31.76",
		"country": "United Arab Emirates"
	},
	{
		"name": "Todd Scott",
		"deposit": 4252,
		"withdrawal": 2552,
		"gained": "$34.44",
		"country": "Switzerland"
	},
	{
		"name": "Josephine Barrera",
		"deposit": 2938,
		"withdrawal": 3737,
		"gained": "$75.02",
		"country": "United States"
	},
	{
		"name": "Cedric Gray",
		"deposit": 6173,
		"withdrawal": 9529,
		"gained": "$99.64",
		"country": "Mayotte"
	},
	{
		"name": "Thomas Callahan",
		"deposit": 251,
		"withdrawal": 4306,
		"gained": "$45.50",
		"country": "Timor-Leste"
	},
	{
		"name": "Scott Cruz",
		"deposit": 9522,
		"withdrawal": 6923,
		"gained": "$35.24",
		"country": "Tuvalu"
	},
	{
		"name": "Kylee Collier",
		"deposit": 9791,
		"withdrawal": 8531,
		"gained": "$84.56",
		"country": "Bangladesh"
	}
]

    function WithAct(){
        const gateways = ['Bitcoin', 'Bitcoin Cash', 'Perfect Money', 'Ethereum']
        const table = `

            <tr>
                <td> ${ users[Math.floor(Math.random() * users.length)].name }</td>
                <td>$${ users[Math.floor(Math.random() * users.length)].withdrawal }</td>
                <td>${ gateways[Math.floor(Math.random() * gateways.length)] }</td>
            </tr>

            <tr>
                <td> ${ users[Math.floor(Math.random() * users.length)].name }</td>
                <td>$${ users[Math.floor(Math.random() * users.length)].withdrawal }</td>
                <td>${ gateways[Math.floor(Math.random() * gateways.length)] }</td>
            </tr>

            <tr>
                <td> ${ users[Math.floor(Math.random() * users.length)].name }</td>
                <td>$${ users[Math.floor(Math.random() * users.length)].withdrawal }</td>
                <td>${ gateways[Math.floor(Math.random() * gateways.length)] }</td>
            </tr>

            <tr>
                <td> ${ users[Math.floor(Math.random() * users.length)].name }</td>
                <td>$${ users[Math.floor(Math.random() * users.length)].withdrawal }</td>
                <td>${ gateways[Math.floor(Math.random() * gateways.length)] }</td>
            </tr>

            <tr>
                <td> ${ users[Math.floor(Math.random() * users.length)].name }</td>
                <td>$${ users[Math.floor(Math.random() * users.length)].withdrawal }</td>
                <td>${ gateways[Math.floor(Math.random() * gateways.length)] }</td>
            </tr>

            <tr>
                <td> ${ users[Math.floor(Math.random() * users.length)].name }</td>
                <td>$${ users[Math.floor(Math.random() * users.length)].withdrawal }</td>
                <td>${ gateways[Math.floor(Math.random() * gateways.length)] }</td>
            </tr>

            <tr>
                <td> ${ users[Math.floor(Math.random() * users.length)].name }</td>
                <td>$${ users[Math.floor(Math.random() * users.length)].withdrawal }</td>
                <td>${ gateways[Math.floor(Math.random() * gateways.length)] }</td>
            </tr>

            <tr>
                <td> ${ users[Math.floor(Math.random() * users.length)].name }</td>
                <td>$${ users[Math.floor(Math.random() * users.length)].withdrawal }</td>
                <td>${ gateways[Math.floor(Math.random() * gateways.length)] }</td>
            </tr>

            <tr>
                <td> ${ users[Math.floor(Math.random() * users.length)].name }</td>
                <td>$${ users[Math.floor(Math.random() * users.length)].withdrawal }</td>
                <td>${ gateways[Math.floor(Math.random() * gateways.length)] }</td>
            </tr>

            <tr>
                <td> ${ users[Math.floor(Math.random() * users.length)].name }</td>
                <td>$${ users[Math.floor(Math.random() * users.length)].withdrawal }</td>
                <td>${ gateways[Math.floor(Math.random() * gateways.length)] }</td>
            </tr>
        `
        $('#with-table').html(table);
    }
    WithAct();
    setInterval(function(){
        WithAct()

    },40870);

    function depositAct(){
        const gateways = ['Bitcoin', 'Bitcoin Cash', 'Perfect Money', 'Ethereum', 'Tron', 'Xrp', 'Chainlink']
        const table = `

            <tr>
                <td> ${ users[Math.floor(Math.random() * users.length)].name }</td>
                <td>$${ users[Math.floor(Math.random() * users.length)].deposit }</td>
                <td>${ gateways[Math.floor(Math.random() * gateways.length)] }</td>
            </tr>

            <tr>
                <td> ${ users[Math.floor(Math.random() * users.length)].name }</td>
                <td>$${ users[Math.floor(Math.random() * users.length)].deposit }</td>
                <td>${ gateways[Math.floor(Math.random() * gateways.length)] }</td>
            </tr>

            <tr>
                <td> ${ users[Math.floor(Math.random() * users.length)].name }</td>
                <td>$${ users[Math.floor(Math.random() * users.length)].deposit }</td>
                <td>${ gateways[Math.floor(Math.random() * gateways.length)] }</td>
            </tr>

            <tr>
                <td> ${ users[Math.floor(Math.random() * users.length)].name }</td>
                <td>$${ users[Math.floor(Math.random() * users.length)].deposit }</td>
                <td>${ gateways[Math.floor(Math.random() * gateways.length)] }</td>
            </tr>

            <tr>
                <td> ${ users[Math.floor(Math.random() * users.length)].name }</td>
                <td>$${ users[Math.floor(Math.random() * users.length)].deposit }</td>
                <td>${ gateways[Math.floor(Math.random() * gateways.length)] }</td>
            </tr>

            <tr>
                <td> ${ users[Math.floor(Math.random() * users.length)].name }</td>
                <td>$${ users[Math.floor(Math.random() * users.length)].deposit }</td>
                <td>${ gateways[Math.floor(Math.random() * gateways.length)] }</td>
            </tr>

            <tr>
                <td> ${ users[Math.floor(Math.random() * users.length)].name }</td>
                <td>$${ users[Math.floor(Math.random() * users.length)].deposit }</td>
                <td>${ gateways[Math.floor(Math.random() * gateways.length)] }</td>
            </tr>

            <tr>
                <td> ${ users[Math.floor(Math.random() * users.length)].name }</td>
                <td>$${ users[Math.floor(Math.random() * users.length)].deposit }</td>
                <td>${ gateways[Math.floor(Math.random() * gateways.length)] }</td>
            </tr>

            <tr>
                <td> ${ users[Math.floor(Math.random() * users.length)].name }</td>
                <td>$${ users[Math.floor(Math.random() * users.length)].deposit }</td>
                <td>${ gateways[Math.floor(Math.random() * gateways.length)] }</td>
            </tr>

            <tr>
                <td> ${ users[Math.floor(Math.random() * users.length)].name }</td>
                <td>$${ users[Math.floor(Math.random() * users.length)].deposit }</td>
                <td>${ gateways[Math.floor(Math.random() * gateways.length)] }</td>
            </tr>
        `
        $('#dep-table').html(table);
    }
    depositAct();
    setInterval(function(){
        depositAct()

    },50470);

    function newActivities(){
        const table = `
            <table id="activity">
                      <tr>
                        <th>User</th>
                        <th>Location</th>
                        <th>Activity</th>
                        <th>Amount</th>
                      </tr>
                      <tr>
                        <td> ${ users[Math.floor(Math.random() * users.length)].name }</td>
                        <td> ${ users[Math.floor(Math.random() * users.length)].country }</td>
                        <td>Deposit</td>
                        <td>$${ users[Math.floor(Math.random() * users.length)].deposit }</td>
                      </tr>
                      <tr>
                        <td>${ users[Math.floor(Math.random() * users.length)].name }</td>
                        <td>${ users[Math.floor(Math.random() * users.length)].country }</td>
                        <td>Withdrawl</td>
                        <td>$${ users[Math.floor(Math.random() * users.length)].withdrawal }</td>
                      </tr>
                      <tr>
                        <td>${ users[Math.floor(Math.random() * users.length)].name }</td>
                        <td>${ users[Math.floor(Math.random() * users.length)].country }</td>
                        <td>Profit</td>
                        <td>${ users[Math.floor(Math.random() * users.length)].gained }</td>
                      </tr>
                      <tr>
                        <td>${ users[Math.floor(Math.random() * users.length)].name }</td>
                        <td>${ users[Math.floor(Math.random() * users.length)].country }</td>
                        <td>Profit</td>
                        <td>${ users[Math.floor(Math.random() * users.length)].gained }</td>
                      </tr>
                      <tr>
                        <td>${ users[Math.floor(Math.random() * users.length)].name }</td>
                        <td>${ users[Math.floor(Math.random() * users.length)].country }</td>
                        <td>Deposit</td>
                        <td>$${ users[Math.floor(Math.random() * users.length)].deposit }</td>
                      </tr>
                      <tr>
                        <td>${ users[Math.floor(Math.random() * users.length)].name }</td>
                        <td>${ users[Math.floor(Math.random() * users.length)].country }</td>
                        <td>Profit</td>
                        <td>${ users[Math.floor(Math.random() * users.length)].gained }</td>
                      </tr>
                      <tr>
                        <td>${ users[Math.floor(Math.random() * users.length)].name }</td>
                        <td>${ users[Math.floor(Math.random() * users.length)].country }</td>
                        <td>Withdrawal</td>
                        <td>$${ users[Math.floor(Math.random() * users.length)].withdrawal }</td>
                      </tr>
                      <tr>
                        <td>${ users[Math.floor(Math.random() * users.length)].name }</td>
                        <td>${ users[Math.floor(Math.random() * users.length)].country }</td>
                        <td>Withdrawal</td>
                        <td>$${ users[Math.floor(Math.random() * users.length)].withdrawal }</td>
                      </tr>
                      <tr>
                        <td>${ users[Math.floor(Math.random() * users.length)].name }</td>
                        <td>${ users[Math.floor(Math.random() * users.length)].country }</td>
                        <td>Profit</td>
                        <td>${ users[Math.floor(Math.random() * users.length)].gained }</td>
                      </tr>
                      <tr>
                        <td>${ users[Math.floor(Math.random() * users.length)].name }</td>
                        <td>${ users[Math.floor(Math.random() * users.length)].country }</td>
                        <td>Deposit</td>
                        <td>$${ users[Math.floor(Math.random() * users.length)].deposit }</td>
                      </tr>
                    </table>`

                    $('#act-table').html(table);

    };
    newActivities();
    setInterval(function(){
        newActivities()

    },50470);


    //New Random User
    function user(){
        let newUser = users[Math.floor(Math.random() * users.length)];

        $('#newUser').text(newUser.name);
        $('#newCount').text(newUser.country);

        setInterval(function(){
            let newUser = users[Math.floor(Math.random() * users.length)];

            $('#newUser').text(newUser.name);
            $('#newCount').text(newUser.country);
        }, 60000);

    }

    user();

    //Number of Logged in user
    function getRndInteger(min, max) {
      return Math.floor(Math.random() * (max - min + 1) ) + min;
    }
    setInterval(function(){
        let loggedin = getRndInteger(534, 764);
        let visitors = getRndInteger(324, 424);

        $('#loggedin').text(loggedin);
        $('#visitors').text(visitors);
    }, 10000);

    let loggedin = getRndInteger(467, 764);
    let visitors = getRndInteger(343, 453);

    $('#loggedin').text(loggedin);
    $('#visitors').text(visitors);

    });

</script>

@stop
