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
									<h3 class="h3-xl">Contact Us</h3>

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

<section style="margin-top:100px;" id="contact" class="wow soneFadeUp" data-wow-delay="0.3s">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="contact-froms">
                    <form action="{{route('contact-submit')}}" method="post" class="contact-form" data-saasone="contact-froms">
                    @csrf
                        <div class="row">
                            <div class="col-md-12">
                            <input type="text" name="name" placeholder="Name" required>
                            <input type="text" name="mobile" placeholder="Mobile" required>
                            </div>
                        </div>
                        <input type="email" name="email" placeholder="Email" required>
                        <textarea name="message" placeholder="Your Comment" required></textarea>

                        <button type="submit" class="sone-btn submit-btn">Send Your Message</button>

                        <div class="form-result alert">
                            <div class="content"></div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="services address-contact" style="padding-top:60px !important;">
    <div class="container">
        <div class="section-title text-center">
            <h2 class="title">Don’t hesitate to contact us for<br>any information.</h2>
        </div>

        <div class="row gap-y">

            <div class="col-md-4">
              <div class="services-box-wrapper text-center">
                <div class="my-3 services-box-icon"><i class="fas fa-map-marker-alt"></i></div>
                <h5 class="mb-5 fw-500">Our Location</h5>
                <p>{{$set->address}}</p>
              </div>
            </div>

            <div class="col-md-4">
              <div class="services-box-wrapper text-center">
                <div class="my-3 services-box-icon"><i class="fas fa-envelope-open"></i></div>
                <h5 class="mb-5 fw-500 color-2">Email & Phone</h5>
                <p>
                <a href="">{{$set->email}}</a>
                <br>
                <!--<a href="">{{$set->mobile}}</a>-->
                </p>
              </div>
            </div>

            <div class="col-md-4">
              <div class="services-box-wrapper text-center">
                <div class="my-3 services-box-icon"><i class="fas fa-border-all"></i></div>
                <h5 class="mb-5 fw-500">Get In Touch</h5>
                <p>Also find us social media below</p>
                 <ul class="social-link">
                    @foreach($social as $socials)
                        @if(!empty($socials->value))
                    <li><a href="{{$socials->value}}" ><i class="fab fa-{{$socials->type}}"></i></a></li>
                        @endif
                    @endforeach
                </ul>
              </div>
            </div>

        </div>
    </div>
</section>
@stop
