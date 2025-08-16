@extends('userlayout')
<link href="{{url('/')}}/asset/jump/css/theme.min.css" rel="stylesheet" type="text/css" media="all" />
@section('content')
<div class="header pb-6 d-flex align-items-center" style="min-height: 500px; background-repeat:no-repeat; background-image: url('https://images.pexels.com/photos/164527/pexels-photo-164527.jpeg'); background-size: cover; background-position: center center;">
  <!-- Mask -->
  <span class="mask bg-gradient-default opacity-4"></span>
  <!-- Header container -->
  <div class="container-fluid">
    <div class="row">
      <div class="col-lg-6 col-7">
        <h1 class="display-2 text-white">Invest today, save tomorrow</h1>
      </div>
      <div class="col-lg-6 col-12 text-right">
        <a href="{{url('/')}}/user/plans#earnings" class="btn btn-sm btn-neutral">Track earnings</a>
      </div>
    </div>
  </div>
</div>
    <!-- Page content -->
    <div class="container-fluid mt--6">
    <div class="content-wrapper">
      <div class="row">
      @foreach($plan as $val)
        <div class="col-md-4">
          <div class="pricing card-group flex-column flex-md-row mb-3">
            <div class="card card-pricing border-0 bg-dark text-center mb-4">
              <div  class="card-header bg-transparent">
                <div class="row align-items-center">
                  <div class="col-lg-8 col-7">
                    <!-- Title -->
                    <h4 class="text-uppercase ls-1 text-white py-3 mb-0 text-left">{{$val->name}}</h4>
                  </div>
                  <div class="col-lg-4 col-12 text-right">
                    <a href="#" data-toggle="modal" data-target="#calculate{{$val->id}}" class="btn btn-sm btn-primary">Calculate</a>
                    <div class="modal fade" id="calculate{{$val->id}}" tabindex="-1" role="dialog" aria-labelledby="modal-form" aria-hidden="true">
                      <div class="modal-dialog modal- modal-dialog-centered modal-sm" role="document">
                        <div class="modal-content">
                          <div class="modal-body p-0">
                            <div class="card bg-dark border-0 mb-0">
                              <div  class="card-header bg-transparent pb-5">
                                <div class="text-white text-center mt-2 mb-3"><small>Calculate profit</small></div>
                                <div class="btn-wrapper text-center">
                                   <h4 class="text-uppercase ls-1 text-danger py-3 mb-0">{{$val->name}}</h4>
                                </div>
                              </div>
                              <div class="card-body px-lg-5 py-lg-5">
                                <form role="form" action="{{url('user/calculate')}}" method="post">
                                @csrf
                                  <div class="form-group mb-3">
                                    <div class="input-group input-group-merge input-group-alternative">
                                      <div class="input-group-prepend">
                                        <span class="input-group-text">{{$currency->name}}</span>
                                      </div>
                                      <input type="number" step="any" class="form-control" placeholder="" name="amount" required>
                                      <input type="hidden" name="plan_id" value="{{$val->id}}"> 
                                    </div>
                                  </div>
                                  <div class="text-center">
                                    <button type="submit" class="btn btn-danger my-4">Calculate</button>
                                  </div>
                                </form>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div> 
                  </div>
                    <div class="modal fade" id="buy{{$val->id}}" tabindex="-1" role="dialog" aria-labelledby="modal-form" aria-hidden="true">
                      <div class="modal-dialog modal- modal-dialog-centered modal-sm" role="document">
                        <div class="modal-content">
                          <div class="modal-body p-0">
                            <div class="card bg-dark border-0 mb-0">
                              <div class="card-header bg-transparent pb-5">
                                <div class="text-muted text-center mt-2 mb-3"><small>Purchase plan</small></div>
                                <div class="btn-wrapper text-center">
                                   <h4 class="text-uppercase ls-1 text-white py-3 mb-0">{{$val->name}}</h4>
                                   <h4 class="text-uppercase text-white text-center mt-2 mb-3"> If you do not have sufficient balance in your deposit account, the required fee will be deducted from your profit balance. </h4>
                                </div>
                              </div>
                              <div  class="card-body px-lg-5 py-lg-5">
                                <form role="form" action="{{url('user/buy')}}" method="post">
                                @csrf
                                  <div class="form-group mb-3">
                                    <div class="input-group input-group-merge input-group-alternative">
                                      <div class="input-group-prepend">
                                        <span class="input-group-text">{{$currency->name}}</span>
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
              <div class="card-body px-lg-7">
                <div class="display-2 text-white" style="font-size: 1.3rem;">Min: {{$val->min_deposit}} - Max: {{$val->amount.$currency->name}}</div>
                <!--<p class="text-sm text-dark mb-0">{{$val->percent}}% monthly top up</p>-->
                <p class="text-sm text-white mb-0"> {{$val->duration}} {{$val->period }}(s) Plan</p>
                <!--<p class="text-sm text-dark mb-0">Interest {{round( ($val->percent*castrotime($val->duration.' '.$val->period))-100 )}}%</p>-->
                <!--<p class="text-sm text-dark mb-0">Compound interest  {{round( $val->percent*castrotime($val->duration.' '.$val->period) )}}%</p>-->
                <p class="text-sm text-white mb-0">Daily Interest {{round(round( ($val->percent*castrotime($val->duration.' '.$val->period))-100 )/$val->duration) }}%</p>
                <p class="text-sm text-white mb-0">Compound interest  {{round( $val->percent*castrotime($val->duration.' '.$val->period)-100 )}}%</p>
                
                <br>
                <a href="#" data-toggle="modal" data-target="#buy{{$val->id}}"  class="btn btn-sm btn-success">Purchase plan</a>
                <p class="text-sm mt-3 text-white">* This plan will run for {{$val->duration}} {{$val->period }}(s) and you will get {{round(round( ($val->percent*castrotime($val->duration.' '.$val->period))-100 )/$val->duration) }}% daily making it a total of {{round( $val->percent*castrotime($val->duration.' '.$val->period)-100 )}}% </p>
              </div>
            </div>
          </div>
        </div>
       @endforeach
      </div>
      <div class="row" id="earnings">
        @foreach($profit as $k=>$val)
          <div class="col-md-4">
            <div class="card bg-white">
              <!-- Card body -->
              <div class="card-body">
                <div class="row align-items-center">
                  <div class="col-auto">
                  </div>
                  <div class="col ml--2">
                    <h4 class="mb-0">
                      <a href="JAVASCRIPT:VOID;" class="text-primary">{{$val->plan->name}} <span class="badge badge-pill badge-danger">Ref: #{{$val->trx}}</span></a>
                    </h4>
                    <p class="text-sm text-dark mb-0">Started: {{date("Y/m/d h:i:A", strtotime($val->date))}}</p>
                    <p class="text-sm text-dark mb-0">Deposit: {{number_format($val->amount).$currency->name}}</p>
                    <!--<p class="text-sm text-dark mb-0">Percent: {{$val->plan->percent}}%</p>-->
                    <span class="badge badge-pill badge-info">Expected Profit: ${{$val->amount*($val->plan->percent/100)*castrotime($val->plan->duration.' '.$val->plan->period)}}</span>
                    @if ($datetime<$val->end_date)
                      <span class="badge badge-success">Running</span>
                      <div class="badge badge-primary"> *Wait till end of plan to collect profit </div>
                    @else
                      <span class="badge badge-primary">Ended</span>
                      <div class="badge badge-success"> *Profit has been added to your wallet </div>
                    @endif  
                  </div>
                </div>
              </div>
            </div>
          </div> 
        @endforeach
    </div>
@stop