@extends('userlayout')

@section('content')
<!--<div class="header pb-6 d-flex align-items-center" style="min-height: 500px; background-image: url({{url('/')}}/asset/images/old-1130731_1280.jpg); background-size: cover; background-position: center top;">-->
  <!-- Mask -->
<!--  <span class="mask bg-gradient-default opacity-5"></span>-->
  <!-- Header container -->
<!--  <div class="container-fluid">-->
<!--    <div class="row">-->
<!--      <div class="col-lg-12 col-12">-->
<!--        <h1 class="display-2 text-white">Welcome to {{$set->site_name}}</h1>-->
<!--      </div>-->
<!--    </div>-->
<!--  </div>-->
<!--</div>-->
<!-- Page content -->

<!--**********************************
            Content body start
        ***********************************-->
        <div class="content-body">
            <!-- row -->
			<div class="container-fluid">
				<div class="form-head d-flex mb-0 mb-lg-4 align-items-start">
					<div class="mr-auto d-none d-lg-block">
						<h2 class="text-black font-w600">Analytics</h2>
						<p class="mb-0">Current website Stats</p>
						<span class="text-danger fs-14"># Data may vary depending on user and server response time</span>
					</div>
				</div>	
                <div class="row">
					<div class="col-xl-6 col-xxl-12">
						<div class="row">
							<div class="col-xl-12 col-xxl-6">
								<div class="card" id="user-activity">
									<div class="card-header pb-0 d-block d-sm-flex border-0">
										<h3 class="fs-20 text-black mb-0">Click Summary</h3>
										<div class="card-action card-tabs mt-3 mt-sm-0">
											<!--<ul class="nav nav-tabs" role="tablist">-->
											<!--	<li class="nav-item">-->
											<!--		<a class="nav-link active" data-toggle="tab" href="#monthly" role="tab">-->
											<!--			Monthly-->
											<!--		</a>-->
											<!--	</li>-->
											<!--	<li class="nav-item">-->
											<!--		<a class="nav-link" data-toggle="tab" href="#weekly" role="tab">-->
											<!--			Weekly-->
											<!--		</a>-->
											<!--	</li>-->
											<!--	<li class="nav-item">-->
											<!--		<a class="nav-link" data-toggle="tab" href="#today" role="tab">-->
											<!--			Today-->
											<!--		</a>-->
											<!--	</li>-->
											<!--</ul>-->
										</div>
									</div>
									<div class="card-body">
										<div class="d-sm-flex mb-4 d-block justify-content-between align-items-center">
											<div class="">
												<h1 class=" mb-1 text-black font-w600" id="clicks">867</h1>
											</div>
										</div>
										<div class="tab-content" id="myTabContent">
											<div class="tab-pane fade show active" id="user" role="tabpanel">
												<canvas id="activity" class="chartjs"></canvas>
											</div>
										</div>
									</div>
								</div>
							</div>
							<div class="col-xl-12 col-xxl-6">
								<div class="card" id="user-activity2">
									<div class="card-header pb-0 d-block d-sm-flex border-0">
										<h3 class="fs-20 text-black mb-0">Conversion Summary</h3>
										<div class="card-action card-tabs mt-3 mt-sm-0">
											<!--<ul class="nav nav-tabs" role="tablist">-->
											<!--	<li class="nav-item">-->
											<!--		<a class="nav-link active" data-toggle="tab" href="#monthly" role="tab">-->
											<!--			Monthly-->
											<!--		</a>-->
											<!--	</li>-->
											<!--	<li class="nav-item">-->
											<!--		<a class="nav-link" data-toggle="tab" href="#weekly" role="tab">-->
											<!--			Weekly-->
											<!--		</a>-->
											<!--	</li>-->
											<!--	<li class="nav-item">-->
											<!--		<a class="nav-link" data-toggle="tab" href="#today" role="tab">-->
											<!--			Today-->
											<!--		</a>-->
											<!--	</li>-->
											<!--</ul>-->
										</div>
									</div>
									<div class="card-body">
										<div class="d-sm-flex mb-4 d-block justify-content-between align-items-center">
											<div>
												<h1 class=" mb-0 text-black font-w600" id="conver">951</h1>
											
											</div>
										</div>
										<div class="tab-content" id="myTabContent2">
											<div class="tab-pane fade show active" id="user1" role="tabpanel">
												<canvas id="activity2" class="chartjs"></canvas>
											</div>
										</div>
									</div>
								</div>
							</div>
							
							
							
						</div>
					</div>
					<div class="col-xl-6 col-xxl-12">
						<div class="row">
							<div class="col-xl-12">
								<div class="card">
									<div class="card-header border-0 pb-0">
										<h3 class="fs-20 text-black mb-0">Progress</h3>
										
									</div>
									<div class="card-body">
										<div id="columnChart"></div>	
									</div>
								</div>
							</div>
							<div class="col-md-6">
								<div class="card widget-stat ">
									<div class="card-body p-4">
										<div class="media align-items-center">
											<div class="media-body">
												<p class="fs-18 mb-2 wspace-no">Deposit Balance</p>
												<h1 class="fs-36 font-w600 text-black mb-0">{{$currency->symbol.substr($user->balance,0,9)}}</h1>
											</div>
											<span class="ml-3 bg-primary text-white">
												<i class="flaticon-381-promotion"></i>
											</span>
										</div>
									</div>
								</div>
							</div>
							<div class="col-md-6">
								<div class="card widget-stat">
									<div class="card-body p-4">
										<div class="media align-items-center">
											<div class="media-body">
												<p class="fs-18 mb-2 wspace-no">Available profit</p>
												<h1 class="fs-36 font-w600 d-flex align-items-center text-black mb-0">{{$currency->symbol.number_format($profit->daily_profit)}}</h1>
											</div>
											<span class="ml-3 bg-primary text-white">
												<i class="fa fa-usd"></i>
											</span>
										</div>
									</div>
								</div>
							</div>
							<div class="col-md-6">
								<div class="card widget-stat">
									<div class="card-body p-4">
										<div class="media align-items-center">
											<div class="media-body">
												<p class="fs-18 mb-2 wspace-no">Referral earnings</p>
												<h1 class="fs-36 font-w600 text-black mb-0">{{$currency->symbol.number_format($user->ref_bonus)}}</h1>
											</div>
											<span class="ml-3 bg-primary text-white">
												<i class="flaticon-381-calendar-1"></i>
											</span>
										</div>
									</div>
								</div>
							</div>
							
						</div>
					</div>
				</div>
            </div>
            
<div class="container-fluid mt--6">
  <div class="content-wrapper">
  <div class="row">
    <div class="col-lg-8">
      <div class="row">
          
         
         
      </div>
      <div class="row">
        <div class="col-md-6">
          <div class="pricing card-group flex-column flex-md-row mb-3">
            <div class="card card-pricing border-0 bg-white text-center mb-4">
              <a href="#" data-toggle="modal" data-target="#buy{{$val->id}}">
                <div class="card-body px-lg-7">
                  <span class="text-dark">Most purchased</span>
                  <div class="display-2 text-yellow">{{$currency->symbol.number_format($val->min_deposit)}}</div>
                  <span class="text-dark">For  {{$val->duration.' '.$val->period}}(s)</span>
                  <p class="text-sm text-dark mb-0">{{$val->percent}}% top up</p>
                  <p class="text-sm text-dark mb-0">{{$currency->symbol.number_format($val->amount)}} max price</p>
                  <p class="text-sm text-dark mb-0">Interest {{($val->percent*castrotime($val->duration.' '.$val->period))-100}}%</p>
                  <p class="text-sm text-dark mb-0">Compound interest  {{$val->percent*castrotime($val->duration.' '.$val->period)}}%</p>
                  <p class="text-sm text-dark mb-0">{{$val->ref_percent}}% referral percent</p>
                </div>
              </a>
            </div>
            <div class="modal fade" id="buy{{$val->id}}" tabindex="-1" role="dialog" aria-labelledby="modal-form" aria-hidden="true">
                      <div class="modal-dialog modal- modal-dialog-centered modal-sm" role="document">
                        <div class="modal-content">
                          <div class="modal-body p-0">
                            <div class="card bg-secondary border-0 mb-0">
                              <div class="card-header bg-transparent pb-5">
                                <div class="text-muted text-center mt-2 mb-3"><small>Purchase plan</small></div>
                                <div class="btn-wrapper text-center">
                                   <h4 class="text-uppercase ls-1 text-default py-3 mb-0">{{$val->name}}</h4>
                                </div>
                              </div>
                              <div class="card-body px-lg-5 py-lg-5">
                                <form role="form" action="{{url('user/buy')}}" method="post">
                                @csrf
                                  <div class="form-group mb-3">
                                    <div class="input-group input-group-merge input-group-alternative">
                                      <div class="input-group-prepend">
                                        <span class="input-group-text">{{$currency->symbol}}</span>
                                      </div>
                                      <input type="number" step="any" class="form-control" placeholder="" name="amount" required>
                                      <input type="hidden" name="plan" value="{{$val->id}}">
                                    </div>
                                  </div>
                                  <div class="text-center">
                                    <button type="submit" class="btn btn-primary my-4">Purchase</button>
                                  </div>
                                </form>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
          </div>
        </div> 
        <div class="col-md-6">
          <div class="card bg-white">
            <!-- Card header -->
            <div class="card-header">
              <div class="row align-items-center">
                <div class="col-8">
                  <!-- Surtitle -->
                  <h5 class="surtitle text-primary">Last 5 trades</h5>
                  <!-- Title -->
                  <h5 class="h3 mb-0 text-dark">Progress track</h5>
                </div>
              </div>
            </div>
            <!-- Card body -->
            <div class="card-body">
              <!-- List group -->
              <ul class="list-group list-group-flush list my--3">
              @foreach($profit as $k=>$val)
                <li class="list-group-item px-0">
                  <div class="row align-items-center">
                    <div class="col">
                      <h5 class="text-dark">#{{$val->trx}}</h5>
                      <div class="progress progress-xs mb-0">
                        <div class="progress-bar bg-success" role="progressbar" aria-valuenow="60" aria-valuemin="0" aria-valuemax="100" style="width: {{($val->profit*100)/$val->amount}}%;"></div>
                      </div>
                    </div>
                  </div>
                </li>
                @endforeach
              </ul>
            </div>
          </div>
        </div>      
      </div>
    </div>
     <div class="col-lg-4">
      @if($set->kyc==1)
      <div class="card bg-white">
        <!-- Card image -->
        <!-- List group -->
        <!-- Card body -->
        <div class="card-body">
          <h3 class="card-title mb-3 text-primary">High end security Upload KYC</h3>
          <p class="card-text mb-4 text-dark">All documents and details submited to us in the course of registration is encrypted for security reasons and to keep your details private we do not sell your data to third parties</p>
          <span class="badge badge-pill badge-primary">
           STAY SAFE
          </span>
          <!--
          <span class="badge badge-pill badge-primary">
            @if($user->kyc_status==0)
              Unverified
            @else
              Verified
            @endif
          </span>
          -->

            @if(empty($user->kyc_link))
            <div class="row align-items-center">
                <div class="col-12 text-right">
                  <a href="{{route('user.profile')}}#kyc" class="btn btn-sm btn-neutral">Upload</a>
                </div>
            </div>
            @endif
        </div>
      </div>
      @endif
  </div> 
 </div>
 </div> 
 </div>
  @if($set->referral==1)
      <div class="col-lg-12">
      <div class="card bg-white">
        <div class="card-header bg-transparent header-elements-inline">
          <h3 class="mb-0 text-primary">Referral link</h3>
        </div>
        <div class="card-body">
          <p class="text-dark">Automatically top up your account balance by sharing your referral link, Earn a percentage of whatever plan your referred user buys.</p>
          <form action="javascript:void;" method="post">
             <div class="form-group row">
                <div class="col-lg-12">
                <input type="url" readonly  class="form-control bg-white" value="{{url('/')}}/referral/{{$user->username}}">
                </div>
              </div>                  
          </form>
        </div>
      </div>
      </div>
      @endif
        </div>
        <!--**********************************
            Content body end
        ***********************************-->
        <script>
            let clicks = Math.floor(Math.random() * 300)+50;
            let conver = Math.floor(Math.random() * 100)+20;
            
            document.querySelector('#clicks').innerHTML = clicks;
            document.querySelector('#conver').innerHTML = conver;
            
            setInterval(function(){
            let clicks = Math.floor(Math.random() * 300)+50;
            let conver = Math.floor(Math.random() * 100)+20;
            
            document.querySelector('#clicks').innerHTML = clicks;
            document.querySelector('#conver').innerHTML = conver;
                
            }, 10000)
        </script>

@stop