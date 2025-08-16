@extends('loginlayout')

@section('content')



 <div style="background-image:url({{url('/')}}/asset/assets/img/banner2.jpg);
    background-position: center;
    background-repeat: no-repeat;
    background-size: cover;" class="authincation h-100">
      <!-- Header -->
    <div class="header py-7" >
      <div class="container">
        <div class="header-body text-center mb-7">
          <div class="row justify-content-center">
            <div class="col-xl-5 col-lg-6 col-md-8 px-5">
              <h1 class="" style="color:white">{{ __('Login') }}</h1>
            </div>
          </div>
        </div>
      </div>
    </div>
        <div class="container h-100">
            <div class="row justify-content-center h-100 align-items-center">
                <div class="col-md-6">
                    <div class="authincation-content">
                        <div class="row no-gutters">
                            <div class="col-xl-12">
                                <div class="card border-0 mb-0">
            <div class="card-header bg-transparent pb-5">
              <div class="text-dark text-center mt-2 mb-3">Sign in with credentials</div>
            </div>
            <div class="card-body px-lg-5 py-lg-5">
              <form role="form" action="{{route('submitlogin')}}" method="post">
                @csrf
                <div class="form-group mb-3">
                  <div class="input-group input-group-merge input-group-alternative">
                    <div class="input-group-prepend">
                      <span class="input-group-text text-dark"><i class="ni ni-email-83"></i></span>
                    </div>
                    <input class="form-control" placeholder="Email" type="email" name="email">
                    @if ($errors->has('username'))
                        <span class="error form-error-msg ">
                                <strong>{{ $errors->first('username') }}</strong>
                            </span>
                    @endif
                  </div>
                </div>
                <div class="form-group">
                  <div class="input-group input-group-merge input-group-alternative">
                    <div class="input-group-prepend">
                      <span class="input-group-text text-dark"><i class="ni ni-lock-circle-open"></i></span>
                    </div>
                    <input class="form-control" placeholder="Password" type="password" name="password">
                  </div>
                </div>
                <div class="text-center">
                  <button type="submit" class="btn btn-default my-4">LOGIN</button>
                </div>
              </form>
            </div>
          </div>
           <div class="row mt-3">
            <div class="col-6">
              <a href="{{route('user.password.request')}}" class="" style="color:white"><small>Forgot password?</small></a>
            </div>
            <div class="col-6 text-right">
              <a href="{{route('register')}}" class="" style="color:white"><small>Create new account</small></a>
            </div>
          </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>








@stop
