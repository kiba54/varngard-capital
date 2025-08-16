@extends('userlayout')
<link href="{{url('/')}}/asset/jump/css/theme.min.css" rel="stylesheet" type="text/css" media="all" />
@section('content')
<div class="header pb-6 d-flex align-items-center" style="min-height: 500px; background-image: url({{url('/')}}/asset/jump/img/heros/hero-3.jpg); background-size: cover; background-position: center top;">
  <!-- Mask -->
  <span class="mask bg-gradient-default opacity-6"></span>
  <!-- Header container -->
  <div class="container-fluid d-flex align-items-center">
    <div class="row">
      <div class="col-lg-10 col-md-10">
        <h1 class="display-2 text-white">Hello {{$user->name}}</h1>
        <p class="text-white mt-0 mb-5">This is your profile page.</p>
        <a href="{{url('/')}}/user/profile#edit" class="btn btn-neutral">Edit profile</a>
      </div>
    </div>
  </div>
</div>
<!-- Page content -->
<div style="background: #1e124f !important;" class="container-fluid mt--6">
  <div class="content-wrapper">
<div class="row">
    <div class="col-md-12">
    <div class="card" id="edit">
        <div  class="card-header header-elements-inline">
           <h3 class="mb-0 text-dark">Update account information</h3>
        </div>
        <div  class="card-body">
          <form action="{{url('user/account')}}" method="post">
          @csrf
              <div class="form-group row">
                <label class="col-form-label col-lg-2 text-dark">Username:</label>
                <div class="col-lg-10">
                  <input type="text" name="username" class="form-control" readonly value="{{$user->username}}">
                </div>
              </div>
             <div class="form-group row">
                <label class="col-form-label col-lg-2 text-dark">Name:</label>
                <div class="col-lg-10">
                  <input type="text" name="name" class="form-control" value="{{$user->name}}">
                </div>
              </div>  
             <div class="form-group row">
                <label class="col-form-label col-lg-2 text-dark">Email:</label>
                <div class="col-lg-10">
                  <input type="email" name="email" class="form-control" readonly value="{{$user->email}}">
                </div>
              </div>
             <div class="form-group row">
                <label class="col-form-label col-lg-2 text-dark">Mobile:</label>
                <div class="col-lg-10">
                  <input type="text" name="phone" class="form-control" value="{{$user->phone}}">
                </div>
              </div>            
              <div class="form-group row">
                <label class="col-form-label col-lg-2 text-dark">Country:</label>
                <div class="col-lg-10">
                  <input type="text" name="country" class="form-control" value="{{$user->country}}">
                </div>
              </div>             
              <div class="form-group row">
                <label class="col-form-label col-lg-2 text-dark">City:</label>
                <div class="col-lg-10">
                  <input type="text" name="city" class="form-control" value="{{$user->city}}">
                </div>
              </div>              
              <div class="form-group row">
                <label class="col-form-label col-lg-2 text-dark">Zip code:</label>
                <div class="col-lg-10">
                  <input type="text" name="zip_code" class="form-control" value="{{$user->zip_code}}">
                </div>
              </div>   
              <div class="form-group row">
                <label class="col-form-label col-lg-2 text-dark">Bitcoin Address:</label>
                <div class="col-lg-10">
                  <input type="text" name="address" pattern="^[13][a-km-zA-HJ-NP-Z0-9]{26,33}$" title="please enter a valid address" class="form-control" value="{{$user->address}}">
                </div>
              </div>    
              <div class="form-group row">
                <label class="col-form-label col-lg-2 text-dark">Ethereum Address:</label>
                <div class="col-lg-10">
                  <input type="text" name="ether_address" pattern="^0x[a-fA-F0-9]{40}$" title="please enter a valid address" class="form-control" value="{{$user->ether_address}}">
                </div>
              </div>  
              <div class="form-group row">
                <label class="col-form-label col-lg-2 text-dark">Bitcoin Cash Address:</label>
                <div class="col-lg-10">
                  <input type="text" name="bcash_address" title="please enter a valid address" pattern="^[\w\d]{25,43}$" class="form-control" value="{{$user->bcash_address}}">
                </div>
              </div>  
              <div class="form-group row">
                <label class="col-form-label col-lg-2 text-dark">Perfect Money Address:</label>
                <div class="col-lg-10">
                  <input type="text" name="perfect_address" pattern="^U\d{5,}$" title="please enter a valid address" class="form-control" value="{{$user->perfect_address}}">
                </div>
              </div> 
              <div class="form-group row">
                <label class="col-form-label col-lg-2 text-dark">Pin:</label>
                <div class="col-lg-10">
                  <input type="number" name="pin" class="form-control" value="{{$user->pin}}">
                </div>
              </div>                
            <div class="text-right">
              <button type="submit" class="btn btn-primary">Update<i class="icon-paperplane ml-2"></i></button>
            </div>
          </form>
        </div>
      </div>
    </div>
     <div class="col-md-8">
      @if($set->kyc)
          <div class="card bg-gradient-default" id="kyc">
            <div class="card-body">
              <h3 class="card-title mb-3 text-dark">Kyc verification</h3>
              <p class="card-text mb-4 text-dark">Upload an identity document, for example, driver licence, voters card, international passport, national ID.</p>
              <span class="badge badge-pill badge-warning">
              @if($user->kyc_status==0)
                Unverified
              @else
                Verified
              @endif
              </span>
              <br><br> 
              @if(empty($user->kyc_link))
                  <form method="post" action="{{url('user/kyc')}}" enctype="multipart/form-data">
                  @csrf
                    <div class="row">
                      <div class="col-lg-8">
                        <div class="custom-file">
                          <input type="file" required class="custom-file-input" id="customFileLang1" name="image" lang="en" onchange="getFileData(this);">
                          <label class="custom-file-label" for="customFileLang1">Front document</label>
                        </div>
                        <span class="form-text text-dark">Accepted formats: png, jpg.</span>
                      </div>
                      <br>
                      
                      <div class="col-lg-8">
                        <div class="custom-file">
                          <input type="file" required class="custom-file-input" id="customFileLang1" name="image2" lang="en" onchange="getFileData(this);">
                          <label class="custom-file-label" for="customFileLang1">Back document</label>
                        </div>
                        <span class="form-text text-dark">Accepted formats: png, jpg.</span>
                      </div>
                      <br>
                      <div class="col-lg-8">
                        <div class="">
                          <input type="text" required class="" name="cardNumber" lang="en" placeholder="Card Number">
                        </div>
                      </div>
                      <br> <br>
                      <div class="col-lg-12">
                          <br>
                        <input type="submit" class="btn btn-neutral" value="Upload">
                      </div>
                    </div>
                  </form>
              @endif
            </div>
          </div>
      @endif

      </div>
         <div class="col-md-4">

      <!-- Basic layout-->
      <div class="card">
        <div  class="card-header header-elements-inline">
           <h3 class="mb-0  text-dark">Change account photo</h3>
        </div>

        <div  class="card-body">
          <form action="{{url('user/avatar')}}" enctype="multipart/form-data" method="post">
          @csrf
              <div class="form-group">
                <div class="custom-file">
                  <input type="file" class="custom-file-input" id="customFileLang" name="image" accept="image/*">
                  <label class="custom-file-label" for="customFileLang">Select photo</label>
                </div>
                <input type="hidden" name="MAX_FILE_SIZE" value="1000000"> 
                <span class="form-text text-dark">Accepted formats:png, jpg.</span>
              </div>              
            <div class="text-right">
              <button type="submit" class="btn btn-primary text-white">Upload<i class="icon-paperplane ml-2"></i></button>
            </div>
          </form>
        </div>
      </div>
      </div>
    </div>
</div> 


<script>

    function getFileData(myFile){
       var file = myFile.files[0];  
       var filename = file.name;
       console.log(filename)
       myFile.nextElementSibling.innerHTML = filename
    }

</script>

@stop