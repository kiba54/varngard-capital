@extends('userlayout')
<link href="{{url('/')}}/asset/jump/css/theme.min.css" rel="stylesheet" type="text/css" media="all" />
<style>
    body{
        background: #1e124f !important;
        
    }
</style>
@section('content')
<div class="header pb-6 d-flex align-items-center" style="min-height: 500px; background-image: url('https://images.pexels.com/photos/259200/pexels-photo-259200.jpeg'); background-size: cover; background-position: center top;">
  <!-- Mask -->
  <span class="mask bg-gradient-default opacity-1"></span>
  <!-- Header container -->
  <div class="container-fluid d-flex align-items-center">
    <div class="row">
      <div class="col-lg-12 col-7">
        <h1 class="display-2 text-white">You can send cash out request.</h1>
        <p class="text-white mt-0 mb-5">Service charge is {{$set->withdraw_charge}}%.</p>
        <a data-toggle="modal" data-target="#modal-formx" href="" class="btn btn-neutral"><i class="fa fa-arrow-right"></i> Create request</a>
      </div>
    </div>
  </div>
</div>
<!-- Page content -->
<div style="background: #1e124f !important;" class="container-fluid mt--6">
  <div class="content-wrapper">
    <div class="row">
      <div class="col-md-12">
        <div class="modal fade" id="modal-formx" tabindex="-1" role="dialog" aria-labelledby="modal-form" aria-hidden="true">
          <div class="modal-dialog modal- modal-dialog-centered modal-lg" role="document">
            <div class="modal-content">
              <div class="modal-body p-0">
                <div class="card bg-dark border-0 mb-0">
                  <div class="card-body px-lg-5 py-lg-5">
                    <form action="{{route('withdraw.submit')}}" method="post">
                      @csrf
                      <div class="form-group row">
                        <label class="col-form-label col-lg-2 text-white">Amount:</label>
                        <div class="col-lg-10">
                          <div class="input-group input-group-merge">
                            <div class="input-group-prepend">
                              <span class="input-group-text">{{$currency->name}}</span>
                            </div>
                            <input type="number" step="any" name="amount" maxlength="10" class="form-control" required="">
                          </div>
                        </div>
                      </div> 
                      <div class="form-group row">
                        <label class="col-form-label col-lg-2 text-white">Type:</label>
                        <div class="col-lg-10">
                          <select class="form-control select" name="type" required>
                            <option value="1">Trading profit</option>
                            <option value="2">Account balance</option>
                            <option value="3">Referral earnings</option>
                          </select>
                        </div>
                      </div> 
                      <div class="form-group row">
                        <label class="col-form-label col-lg-2 text-white">Method:</label>
                        <div class="col-lg-10">
                          <select class="form-control select" name="coin" data-dropdown-css-class="bg-primary" data-fouc required>
                          @foreach($method as $val)
                            <option value='{{$val->id}}'>{{$val->method}}</option>
                          @endforeach
                          </select>
                        </div>
                      </div> 
                      <div class="form-group row">
                        <label class="col-form-label col-lg-2 text-white">Wallet ID:</label>
                        <div class="col-lg-10">
                        <input type="text" name="details"  class="form-control" required="">
                        </div>
                      </div>                
                      <div class="text-right">
                        <button type="submit" class="btn btn-primary">Submit</button>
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
  
    <div class="row">
      @foreach($withdraw as $k=>$val)
        <div class="col-md-4">
          <div class="card bg-dark">
            <!-- Card body -->
            <div  class="card-body">
              <div class="row align-items-center">
                <div class="col-8">
                  <!-- Title -->
                  <h4 class="mb-0">
                    <a href="JAVASCRIPT:VOID;" class="text-white">#{{$val->reference}}</a>
                  </h4>
                </div>
                <div class="col-4 text-right">
                  @if($val->status==0)
                    <a data-toggle="modal" data-target="#modal-forma{{$val->id}}" href="" class="btn btn-sm btn-danger">Details</a>
                  @endif
                </div>
                <div class="col ml--2">
                  <p class="text-sm text-white mb-0">Amount: {{number_format($val->amount)}}{{$currency->name}}</p>
                  <p class="text-sm text-white mb-0">Method: {{$val->wallet->method}}</p>
                  <p class="text-sm text-white mb-0">Created: {{date("Y/m/d h:i:A", strtotime($val->created_at))}}</p>
                  <span class="badge badge-pill badge-info">Fee: {{number_format($val->amount*$set->withdraw_charge/100).$currency->name}}</span>
                  @if($val->status==1)
                    <span class="badge badge-success">Approved</span>
                  @else
                    <span class="badge badge-danger">Pending</span>
                  @endif
                  @if($val->type==1)
                    <span class="badge badge-info">Trading profit</span>
                  @elseif($val->type==2)
                    <span class="badge badge-info">Account balance</span>                  
                  @elseif($val->type==3)
                    <span class="badge badge-info">Referral bonus</span>
                  @endif
                </div>
              </div>
            </div>
          </div>
        </div> 
        <div class="modal fade" id="modal-forma{{$val->id}}" tabindex="-1" role="dialog" aria-labelledby="modal-form" aria-hidden="true">
          <div class="modal-dialog modal- modal-dialog-centered modal-lg" role="document">
            <div class="modal-content">
              <div class="modal-body p-0">
                <div class="card bg-white border-0 mb-0">
                  <div class="card-body px-lg-5 py-lg-5">
                    <form action="{{url('user/withdraw-update')}}" method="post">
                      @csrf
                      <div class="form-group row">
                        <label class="col-form-label col-lg-2">Method:</label>
                        <div class="col-lg-10">
                          <select class="form-control select" name="coin" data-fouc>
                          @foreach($method as $valx)
                            <option value='{{$valx->id}}'
                              @if($valx->id==$val->wallet->id)
                              selected
                              @endif
                              >{{$valx->method}}</option>
                          @endforeach
                          </select>
                        </div>
                      </div> 
                      <div class="form-group row">
                        <label class="col-form-label col-lg-2">Wallet ID:</label>
                        <div class="col-lg-10">
                          <textarea name="details" class="form-control" rows="4">{{$val->details}}</textarea>
                          <input name="withdraw_id" type="hidden" value="{{$val->id}}">
                        </div>
                      </div>                
                      <div class="text-right">
                        <button type="submit" class="btn btn-primary">Update</button>
                      </div>
                    </form>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div> 
      @endforeach
    </div>
@stop