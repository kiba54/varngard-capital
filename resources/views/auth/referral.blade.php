@extends('loginlayout')

@section('content')
<div  style="background-image:url({{url('/')}}/asset/assets/img/banner2.jpg);
background-position: center;
background-repeat: no-repeat;
background-size: cover;" class="main-content" >
    <!-- Header -->
    <div class="header py-7 py-lg-8 pt-lg-9">
      <div class="container">
        <div class="header-body text-center mb-7">
          <div class="row justify-content-center">
            <div class="col-xl-5 col-lg-6 col-md-8 px-5">
              <h1 class="" style="color:white">{{ __('Register') }}</h1>
              <p class="text-lead" style="color:white">{{$ui['header_body']}}</p>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="container mt--8 pb-5">
      <div class="row justify-content-center">
        <div class="col-lg-5 col-md-7">
          <div class="card border-0 mb-0">
            <div class="card-header bg-transparent pb-5">
              <div class=" text-center mt-2 mb-3" style="color:white">Sign in with credentials</div>
            </div>
            <div class="card-body px-lg-5 py-lg-5">
            @if($set->registration==1)
              <form role="form" action="{{route('submitreferral')}}" method="post">
                @csrf
                <div class="form-group mb-3">
                      <div class="input-group input-group-merge input-group-alternative">
                        <div class="input-group-prepend">
                          <span class="input-group-text text-dark"><i class="ni ni-user-run"></i></span>
                        </div>
                        <input class="form-control" placeholder="Full name" type="text" name="name">

                      </div>
                    </div>
                    @if ($errors->has('name'))
                            <span class="error form-error-msg ">
                                {{ $errors->first('name') }}
                            </span>
                        @endif
                   <div class="form-group mb-3">
                      <div class="input-group input-group-merge input-group-alternative">
                        <div class="input-group-prepend">
                          <span class="input-group-text text-dark"><i class="ni ni-user-run"></i></span>
                        </div>
                        <input class="form-control" placeholder="Username" type="text" name="username">

                      </div>
                    </div>
                    @if ($errors->has('username'))
                            <span class="error form-error-msg ">
                               {{ $errors->first('username') }}
                            </span>
                        @endif
                    <div class="form-group mb-3">
                      <div class="input-group input-group-merge input-group-alternative">
                        <div class="input-group-prepend">
                          <span class="input-group-text text-dark"><i class="ni ni-email-83"></i></span>
                        </div>
                        <input class="form-control" placeholder="Email" type="email" name="email">

                      </div>
                    </div>
                    @if ($errors->has('email'))
                            <span class="error form-error-msg ">
                               {{ $errors->first('email') }}
                            </span>
                        @endif
                    <!--<div class="form-group mb-3">-->
                    <!--    <div class="input-group input-group-merge input-group-alternative">-->
                    <!--        <div class="input-group-prepend">-->
                    <!--            <span class="input-group-text text-dark"> <img src="https://cdn-icons-png.flaticon.com/512/37/37011.png" width="16px"> </span>-->
                    <!--        </div>-->
                    <!--        <input title="please enter a valid address" class="form-control" placeholder="Bitcoin Address" type="text" name="address">-->

                    <!--    </div>-->
                    <!--</div>-->
                    <!--<div class="form-group mb-3">-->
                    <!--    <div class="input-group input-group-merge input-group-alternative">-->
                    <!--        <div class="input-group-prepend">-->
                    <!--            <span class="input-group-text text-dark">  <img src="https://cdn-icons-png.flaticon.com/512/1346/1346683.png" width="16px"></span>-->
                    <!--        </div>-->
                    <!--        <input class="form-control" pattern="^0x[a-fA-F0-9]{40}$" title="please enter a valid address" placeholder="Ethereum Address" type="text" name="ether_address">-->

                    <!--    </div>-->
                    <!--</div>-->
                    <!--<div class="form-group mb-3">-->
                    <!--    <div class="input-group input-group-merge input-group-alternative">-->
                    <!--        <div class="input-group-prepend">-->
                    <!--            <span class="input-group-text text-dark"><img src="https://img.icons8.com/material-two-tone/24/000000/banknotes.png" width="16px"></span>-->
                    <!--        </div>-->
                    <!--        <input class="form-control" pattern="^U\d{5,}$" title="please enter a valid address" placeholder="Perfect Money Address" type="text" name="perfect_address">-->

                    <!--    </div>-->
                    <!--</div>-->
                    <!--<div class="form-group mb-3">-->
                    <!--    <div class="input-group input-group-merge input-group-alternative">-->
                    <!--        <div class="input-group-prepend">-->
                    <!--            <span class="input-group-text text-dark"><img src="https://cdn-icons-png.flaticon.com/512/991/991959.png" width="16px"></span>-->
                    <!--        </div>-->
                    <!--        <input class="form-control" title="please enter a valid address" placeholder="Bitcoin Cash Address" type="text" name="bcash_address">-->

                    <!--    </div>-->
                    <!--</div>-->
                    <!--@if ($errors->has('address'))-->
                    <!--    <span class="error form-error-msg ">-->
                    <!--       {{ $errors->first('address') }}-->
                    <!--    </span>-->
                    <!--@endif-->


                    <!--<div class="form-group mb-3">-->
                    <!--    <div class="input-group input-group-merge input-group-alternative">-->
                    <!--        <div class="input-group-prepend">-->
                    <!--            <span class="input-group-text text-dark"><img src="https://cdn-icons-png.flaticon.com/512/6001/6001869.png" width="16px"></span>-->
                    <!--        </div>-->
                    <!--        <input class="form-control" title="please enter a valid address" placeholder="USDT Wallet Address" type="text" name="usdt_address">-->

                    <!--    </div>-->
                    <!--</div>-->

                    <div class="form-group">
                      <div class="input-group input-group-merge input-group-alternative">
                        <div class="input-group-prepend">
                          <span class="input-group-text text-dark"><i class="ni ni-mobile-button"></i></span>
                        </div>
                        <input class="form-control" placeholder="Mobile" type="text" name="phone">

                      </div>
                    </div>
                    @if ($errors->has('phone'))
                            <span class="error form-error-msg ">
                                {{ $errors->first('phone') }}
                            </span>
                        @endif
                    <div class="form-group">
                      <div class="input-group input-group-merge input-group-alternative">
                        <div class="input-group-prepend">
                          <span class="input-group-text text-dark"><i class="ni ni-lock-circle-open"></i></span>
                        </div>
                        <input class="form-control" placeholder="Password" type="password" name="password">

                      </div>
                    </div>
                    @if ($errors->has('password'))
                            <span class="error form-error-msg ">
                                {{ $errors->first('password') }}
                            </span>
                        @endif
                    <div class="form-group">
                      <div class="input-group input-group-merge input-group-alternative">
                        <div class="input-group-prepend">
                          <span class="input-group-text text-dark"><i class="ni ni-lock-circle-open"></i></span>
                        </div>
                        <input class="form-control" placeholder="Re-type password" type="password" name="password_confirmation">
                        <input value="{{$ref}}" type="hidden" name="ref">
                      </div>
                    </div>
                    
                     <div class="form-group mb-3">
                        <label for="captcha">What is 3 + 4?</label>
                        <input class="form-control" type="text" name="captcha" required="" id="captcha">
                    </div>
                    <div style="display:none;">
                        <input type="text" name="honeypot" value="">
                    </div>
                    
                    
                <div class="text-center">
                  <button type="submit" class="btn btn-default my-4">Sign up</button>
                </div>
              </form>
            @else
            <div class=" text-center mt-2 mb-3" style="color:white"><strong>We are not currenctly accepting new users</strong></div>
            @endif
            </div>
          </div>
          <div class="row mt-3">
            <div class="col-6">
              <a href="{{route('user.password.request')}}" class="text-white"><small>Forgot password?</small></a>
            </div>
            <div class="col-6 text-right">
              <a href="{{route('register')}}" class="text-white"><small>Create new account</small></a>
            </div>
          </div>
        </div>
      </div>
    </div>
@stop
