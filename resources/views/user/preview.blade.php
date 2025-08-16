@extends('userlayout')
<link href="{{url('/')}}/asset/jump/css/theme.min.css" rel="stylesheet" type="text/css" media="all" />
@section('content')
<div class="header pb-6 d-flex align-items-center" style="min-height: 500px; background-image: url({{url('/')}}/asset/jump/img/heros/hero-3.jpg); background-size: cover; background-position: center top;">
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
<div style="background: #1e124f !important;" class="container-fluid mt--6">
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
          <div class="d-sm-flex align-item-sm-center flex-sm-nowrap">
            <ul class="list list-unstyled mb-0 text-white">
              <li>Amount: <span class="font-weight-semibold">{{number_format($gate->amount).$currency->name}}</span></li>
              <li>Charge: <span class="font-weight-semibold">{{$gate->charge.$currency->name}}</span></li>
              <li>Gateway: <span class="font-weight-semibold">{{$gate->gateway['name']}}</span></li>
              <li>Total: <span class="font-weight-semibold">{{$gate->amount+$gate->charge}}{{$currency->name}}</span></li>
              <!--<li>Worth In {{$gate->gateway['name']}}: <span class="text-dark  text-primary font-weight-bold"> {{ round( $gate->amount/$gate->gateway['rate'], 4 ) }} </span></li>-->
            </ul>
          </div>
        </div>

        <div style="    background-image: url(https://gluefunds.com/asset/jump/img/background-3.jpg);
    background-position: center center;
    background-size: cover;
    border: none!important;
    opacity: 1;
}" class="card-footer bg-transparent d-sm-flex justify-content-sm-between align-items-sm-center">
          <span>
            <span class="badge badge-mark border-danger mr-2"></span>
          </span>
            <ul class="list-inline list-inline-condensed mb-0 mt-2 mt-sm-0">
                <li class="list-inline-item" style="display: inline !important;">
                   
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
                        <div class="col-lg-12 ">
                          <div class="card bg-white">
                            <div style="    background-image: url(https://gluefunds.com/asset/jump/img/background-3.jpg);
    background-position: center center;
    background-size: cover;
    border: none!important;
    opacity: 1;
}" class="card-body">
                              <div class="align-item-sm-center flex-sm-nowrap text-center">
                                <div class="col-sm-12" >
                                  <h4 class="mb-0 text-white">
                                    PLEASE SEND EXACTLY <span class="text-white"> {{$gate->amount+$gate->charge}}{{$currency->name}} Worth Of </span> {{$gate->gateway['name']}}
                                  </h4>
                                  
                                  
                                  @if($gate->gateway['id'] == 506)
                                  <!--<img src="https://www.bitcoinqrcodemaker.com/api/?style=bitcoin&amp;color=1&amp;address={{ $gate->gateway['val1'] }}" height="300" width="300" alt="Bitcoin QR Code" />-->
                                  @endif
                                  
                                  <div id="qrcode" style="margin: 10px auto; display: flex; justify-content: center"></div>
                                  
                                  <h4 class="mb-0 text-white">
                                      <h5 class="text-white"> Scan the QR Code or copy the wallet address and send </h5>
                                    <h4 class="text-primary"> TO </h4> <span class="text-white"> {{$gate->gateway['val1']  }}</span>
                                  </h4>
                                  <br><br>
                                  <h3 class="text-white"> Upload Proof Of Payment </h3>
                                 
                                 
                                    <div class="file btn btn-lg btn-primary" style="max-width: 100%">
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
  
  
<script type="text/javascript">
new QRCode(document.getElementById("qrcode"), "{{ $gate->gateway['val1'] }}");
</script>
  
  
@stop