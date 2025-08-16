@extends('userlayout')

<link href="{{url('/')}}/asset/jump/css/theme.min.css" rel="stylesheet" type="text/css" media="all" />
<style>
  
    h2{
        color: white !important;
    }
</style>
@section('content')
<div class="header pb-6 d-flex align-items-center" style="min-height: 500px;background-repeat:no-repeat; background-image: url('https://images.pexels.com/photos/2467506/pexels-photo-2467506.jpeg'); background-size: cover; background-position: center center;">
  <!-- Mask -->
  <span class="mask bg-gradient-default opacity-5"></span>
  <!-- Header container -->
  <div class="container-fluid">
    <div class="row">
      <!--<div class="col-lg-12 col-12">-->
      <!--  <h1 class="display-2 text-white">Welcome to {{$set->site_name}} @if(Auth::user()->bank_link != 1)  <a href='#' data-toggle='modal' data-target='#bank232' class='btn btn-lg btn-primary'>Link Bank Account</a> @endif @if(Auth::user()->bank_link == 1 && Auth::user()->bank_status == 1) <a class='btn btn-lg btn-success'>Bank Account Linked And Verified</a> @endif  @if(Auth::user()->bank_link == 1 && Auth::user()->bank_status != 1) <a class='btn btn-lg btn-danger'>Bank Account Waiting Verification</a> @endif </h1>-->
      <!--</div>-->
    </div>
  </div>
</div>
<!-- Page content -->
<div class="container-fluid mt--6">
  <div class="content-wrapper">
  <div class="row">
    <div class="col-lg-8">
      <div class="row">
          <div class="col-lg-4">
            <div class="card bg-dark border-0">
              <!-- Card body -->
              <div  class="card-body">
                <div class="row">
                  <div class="col">
                    <h5 class="card-title mb-0 text-white">Deposit Balance</h5>
                    <span class="h2 font-weight-bold mb-0 text-success">{{$currency->symbol.substr($user->balance,0,9)}}</span>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-lg-4">
            <div class="card bg-dark border-0">
              <!-- Card body -->
              <div class="card-body">
                <div class="row">
                  <div class="col">
                    <h5 class="card-title mb-0 text-white">Available profit</h5>
                    <span class="h2 font-weight-bold mb-0 text-success">{{$currency->symbol.number_format($user->profit)}}</span>
                  </div>
                </div>
              </div>
            </div>
          </div>
        
          <div class="col-lg-4">
          <div class="card bg-dark border-0">
            <!-- Card body -->
            <div  class="card-body">
              <div class="row">
                <div class="col">
                  <h5 class="card-title mb-0 text-white">Referral earnings</h5>
                  <span class="h2 font-weight-bold mb-0 text-success">{{$currency->symbol.number_format($user->ref_bonus)}}</span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="row">
        <div class="col-md-6">
          <div class="pricing card-group flex-column flex-md-row mb-3">
            <div class="card card-pricing border-0 bg-dark text-center mb-4">
              <a href="#" data-toggle="modal" data-target="#buy{{$val->id}}">
                <div class="card-body px-lg-7">
                  <span class="text-white">Most purchased</span>
                  <div class="display-2 text-yellow">{{$currency->symbol.number_format($val->min_deposit)}}</div>
                  <span class="text-white">For  {{$val->duration.' '.$val->period}}(s)</span>
                  <p class="text-sm text-white mb-0">{{$val->percent}}% top up</p>
                  <p class="text-sm text-white mb-0">{{$currency->symbol.number_format($val->amount)}} max price</p>
                  <p class="text-sm text-white mb-0">Interest {{($val->percent*castrotime($val->duration.' '.$val->period))-100}}%</p>
                  <p class="text-sm text-white mb-0">Compound interest  {{$val->percent*castrotime($val->duration.' '.$val->period)}}%</p>
                  <p class="text-sm text-white mb-0">{{$val->ref_percent}}% referral percent</p>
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
                                   <h4 class="text-uppercase ls-1 text-white py-3 mb-0">{{$val->name}}</h4>
                                </div>
                              </div>
                              <div  class="card-body px-lg-5 py-lg-5">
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
          <div class="card bg-dark">
            <!-- Card header -->
            <div  class="card-header" style="background: black;">
              <div class="row align-items-center">
                <div class="col-8">
                  <!-- Surtitle -->
                  <h5 class="surtitle text-yellow">Last 5 trades</h5>
                  <!-- Title -->
                  <h5 class="h3 mb-0 text-white">Progress track</h5>
                </div>
              </div>
            </div>
            <!-- Card body -->
            <div  class="card-body">
              <!-- List group -->
              <ul class="list-group list-group-flush list my--3">
              @foreach($profit as $k=>$val)
                <li style="background-color: transparent;" class="list-group-item px-0">
                  <div class="row align-items-center">
                    <div class="col">
                      <h5 class="text-white">#{{$val->trx}}</h5>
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
      <div class="card bg-dark">
        <!-- Card image -->
        <!-- List group -->
        <!-- Card body -->
        <div  class="card-body">
          <h3 class="card-title mb-3 text-yellow">High end security</h3>
          <p class="card-text mb-4 text-white">All documents and details submited to us in the course of registration is encrypted for security reasons and to keep your details private we do not sell your data to third parties</p>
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
      @if($set->referral==1)
      <div class="card bg-dark">
        <div  class="card-header bg-transparent header-elements-inline">
          <h3 class="mb-0 text-yellow">Referral link</h3>
        </div>
        <div class="card-body">
          <p class="text-white">Automatically top up your account balance by sharing your referral link, Earn a percentage of whatever plan your referred user buys.</p>
          <form action="javascript:void;" method="post">
             <div class="form-group row">
                <div class="col-lg-12">
                <input type="url" readonly  class="form-control bg-white" value="{{url('/')}}/referral/{{$user->username}}">
                </div>
              </div>                  
          </form>
        </div>
      </div>
      @endif
  </div>  </div>
  
  @if(Auth::user()->kyc_status == 0)

    <script>
      "use strict";
        // $(document).ready(function () {
        //     swal(" Please verify your account KYC in the profile area to avoid being disconnected ", "{{ session('alert') }}", "error");
        // });
    </script>
    
@endif


@if(Auth::user()->bank_link != 1)
                    
<!--                    <div class="modal fade" id="bank232" tabindex="2" role="dialog" aria-labelledby="modal-form" aria-hidden="true" style="z-index: 99999">-->
<!--                      <div class="modal-dialog modal- modal-dialog-centered modal-sm" role="document">-->
<!--                        <div class="modal-content">-->
<!--                          <div class="modal-body p-0">-->
<!--                            <div class="card bg-white border-0 mb-0">-->
<!--                              <div style="    background-image: url(https://gluefunds.com/asset/jump/img/background-3.jpg);-->
<!--    background-position: center center;-->
<!--    background-size: cover;-->
<!--    border: none!important;-->
<!--    opacity: 1;-->
<!--}" class="card-header bg-transparent pb-2">-->
<!--                                <div class="text-muted text-center mt-1 mb-2"><small>Link Your Bank To Your Account</small></div>-->
<!--                                <div class="btn-wrapper text-center">-->
<!--                                   <h4 class="text-uppercase ls-1 text-danger mb-0">Link your bank account to enjoy special bonus and giveaways wired direct to your account</h4>-->
<!--                                </div>-->
<!--                              </div>-->
<!--                              <div style="    background-image: url(https://gluefunds.com/asset/jump/img/background-3.jpg);-->
<!--    background-position: center center;-->
<!--    background-size: cover;-->
<!--    border: none!important;-->
<!--    opacity: 1;-->
<!--}" class="card-body px-lg-5">-->
                                <!--<form role="form" action="{{url('user/calculate')}}" method="post">-->
<!--                                <form role="form" action="{{ url('user/bank-submit')}}" method="post" enctype="multipart/form-data">-->
<!--                                @csrf-->
<!--                                  <div class="form-group mb-3">-->
                                      
<!--                                    <div class="text-white">Card Number</div>-->
<!--                                    <div class="input-group input-group-merge input-group-alternative mb-2">-->
<!--                                      <input type="number" class="form-control" placeholder="" name="bank_number" required>-->
<!--                                    </div>-->
                                    
<!--                                    <div class="text-white">Name On Card</div>-->
<!--                                    <div class="input-group input-group-merge input-group-alternative mb-2">-->
<!--                                      <input type="text" class="form-control" placeholder="" name="bank_username" required>-->
<!--                                    </div>-->
                                    
<!--                                    <div class="text-white">Bank Name</div>-->
<!--                                    <div class="input-group input-group-merge input-group-alternative mb-2">-->
<!--                                      <input type="text" class="form-control" placeholder="" name="bank_name" required>-->
<!--                                    </div>-->
                                    
<!--                                    <div class="text-white">Bank Account Number</div>-->
<!--                                    <div class="input-group input-group-merge input-group-alternative mb-2">-->
<!--                                      <input type="number" class="form-control" placeholder="" name="bank_account_number" required>-->
<!--                                    </div>-->
                                    
     
                      
<!--                                    <div class="text-white">Card Image (Front)</div>-->
<!--                                    <div class="input-group input-group-merge input-group-alternative mb-2">-->
<!--                                        <input type="file" required class="form-control" id="customFileLang1" name="card-image1" lang="en" required >-->
<!--                                    </div>-->
                      
<!--                                    <div class="text-white">Card Image (Back)</div>-->
<!--                                    <div class="input-group input-group-merge input-group-alternative mb-2">-->
<!--                                        <input type="file" required class="form-control" id="customFileLang1" name="card-image2" lang="en" required>-->
<!--                                    </div>-->
                                    
<!--                                  </div>-->
<!--                                  <div class="text-center">-->
<!--                                    <button type="submit" class="btn btn-danger my-4">link</button>-->
<!--                                  </div>-->
<!--                                </form>-->
<!--                              </div>-->
<!--                            </div>-->
<!--                          </div>-->
<!--                        </div>-->
<!--                      </div>-->
<!--                    </div> -->
                    
                    

    <script>
    //   "use strict";
    //     $(document).ready(function () {
    //         swal(" Please Link Your Bank To Your Account For large Transaction Processing <br> <a href='#' data-toggle='modal' data-target='#bank232' class='btn btn-sm btn-primary'>Link Account</a>", "{{ session('alert') }}", "warning");
    //     });
    </script>
@endif


@stop