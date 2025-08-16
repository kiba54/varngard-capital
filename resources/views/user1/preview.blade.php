@extends('userlayout')

@section('content')
<link rel="stylesheet" href="{{url('/')}}/asset/dashboard/css/argon.css?v=1.1.0" type="text/css">
<div class="content-body">
<div class="pb-6 d-flex align-items-center">
  <!-- Mask -->
  <span class="mask bg-gradient-default opacity-1"></span>
  <!-- Header container -->
  <div class="container-fluid">
    <div class="row">
      <div class="col-lg-6 col-7">
        <h1 class="display-2 text-white">{{$gate->gateway['name']}}</h1>
      </div>
      <div class="col-lg-6 col-12 text-right">
          <a href="{{url('/')}}/user/fund#other" class="btn btn-sm btn-neutral">Deposit logs</a>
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
        <div class="card-body">
          <div class="d-sm-flex align-item-sm-center flex-sm-nowrap">
            <ul class="list list-unstyled mb-0 text-dark">
              <li>Amount: <span class="font-weight-semibold">{{number_format($gate->amount).$currency->name}}</span></li>
              <li>Charge: <span class="font-weight-semibold">{{$gate->charge.$currency->name}}</span></li>
              <li>Gateway: <span class="font-weight-semibold">{{$gate->gateway['name']}}</span></li>
              <li>Total: <span class="font-weight-semibold">{{$gate->amount+$gate->charge}}{{$currency->name}}</span></li>
            </ul>
          </div>
        </div>

        <div class="card-footer bg-transparent">
          <span>
            <span class="badge badge-mark border-danger mr-2"></span>
          </span>
            <ul class="list-inline list-inline-condensed mb-0 mt-2 mt-sm-0">
                <li class="list-inline-item" style="width: 100%;">
                   
                <form action="{{route('deposit.confirm')}}" method="post" enctype="multipart/form-data">
                @csrf
                
                @if($gate->gateway['id']  != 102)
                <!-- Page content -->
                <br>
                <br>
                <br>
                    <div class="container-fluid mt--6">
                      <div class="content-wrapper">
                      <div class="row">
                        <div class="col-lg-12">
                          <div class="card bg-white">
                            <div class="card-body">
                              <div class=" flex-sm-nowrap text-center">
                                <div class="">
                                  <h4 class="mb-0 text-primary">
                                    PLEASE SEND EXACTLY <span class="text-dark"> {{ $gate->amount+$gate->charge}}{{$currency->name }} Worth Of </span> {{$gate->gateway['name']}}
                                  </h4>              
                                  <h4 class="mb-0 text-primary">
                                    TO <span class="text-dark"> {{$gate->gateway['val1']  }}</span>
                                  </h4>
                                  <br><br>
                                  <h3> Upload Proof Of Payment </h3>
                                 
                                 
                                    <div class="file btn btn-lg btn-primary" style="width: 100%;">
                        				Upload
                        			    <input accept="image/*" id="proof" type="file" name="image"/>
                        	       </div>
                        	       <br>
                        	       <br>
                                
                                
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                      <button id="confirmBtn" type="submit" class="btn btn-neutral">Pay now</button>
                      @endif
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                @if($gate->gateway['id']  == 102)
                  <button  type="submit" class="btn btn-neutral">Pay now</button>
                  @endif
                </form>
               
              </div>
              </li>
            </ul>
        </div>
      </div>
    </div>
  </div>
  </div>
  
  <script>
  
  let proof = document.getElementById("proof");
   document.getElementById("confirmBtn").style.display = "none"
  
  proof.addEventListener("change", toggleConfirm);
  
  function toggleConfirm(){
  
    if( proof.files.length == 0 ){
        document.getElementById("confirmBtn").style.display = "none"
    } else{
     document.getElementById("confirmBtn").style.display = "block"   
    }
    
  }

  </script>
  
  
@stop