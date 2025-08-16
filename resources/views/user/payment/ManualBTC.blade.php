@extends('userlayout')
<link href="{{url('/')}}/asset/jump/css/theme.min.css" rel="stylesheet" type="text/css" media="all" />
<style>
    body{
        background: #1e124f !important;
    }
</style>
@section('content')
<div class="header pb-6">
  <div class="container-fluid">
    <div class="header-body">
      <div class="row align-items-center py-4">
        <div class="col-lg-6 col-7">
          <nav aria-label="breadcrumb" class="d-none d-md-inline-block ml-md-4">
            <ol class="breadcrumb breadcrumb-links">
              <li class="breadcrumb-item active" aria-current="page">{{$title}}</li>
            </ol>
          </nav>
        </div>
      </div>
    </div>
  </div>
</div>
<!-- Page content -->
<div class="container-fluid mt--6">
  <div class="content-wrapper">
  <div class="row">
    <div class="col-lg-12">
      <div class="card bg-white">
        <div style="    background-image: url(https://gluefunds.com/asset/jump/img/background-3.jpg);
    background-position: center center;
    background-size: cover;
    border: none!important;
    opacity: 1;
}" class="card-body">
          <div class="align-item-sm-center flex-sm-nowrap text-center">
            
                <br><br> <h1 style="color:#0fad00">Success</h1>
                <h3 class="text-white">Hello! </h3>
                <p style="font-size:20px;color:#fff;">Your Proof of payment has been submitted successfully and is currently under review .
                This process normally takes less than 24 hours</p>
                <a href="/user/dashboard" class="btn btn-success">  Home </a>
                <br><br>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  
 
  
  
@endsection