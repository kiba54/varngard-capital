@extends('userlayout')

@section('content')
<div class="header pb-6 d-flex align-items-center" style="min-height: 500px; background-image: url({{url('/')}}/asset/jump/img/jo.jpg); background-size: cover; background-position: center top;">
  <!-- Mask -->
  <span class="mask bg-gradient-default opacity-1"></span>
  <!-- Header container -->
  <div class="container-fluid d-flex align-items-center">
    <div class="row">
      <div class="col-lg-12 col-7">
        <h1 class="display-2 text-white">Customer support</h1>
      </div>
    </div>
  </div>
</div>
<div style="background: #1e124f !important;" class="container-fluid mt--6">
<div class="content-wrapper">
  <div class="row">
    <div class="col-lg-12">
      <div class="card bg-white shadow">
        <div style="    background-image: url(https://gluefunds.com/asset/jump/img/background-3.jpg);
    background-position: center center;
    background-size: cover;
    border: none!important;
    opacity: 1;
}" class="card-header bg-transparent">
          <h3 class="mb-0 text-white">Log</h3>
        </div>
        <div style="    background-image: url(https://gluefunds.com/asset/jump/img/background-3.jpg);
    background-position: center center;
    background-size: cover;
    border: none!important;
    opacity: 1;
}" class="card-body">
          <div class="timeline timeline-one-side" data-timeline-content="axis" data-timeline-axis-style="dashed">
            <div class="timeline-block">
                <span class="timeline-step badge-info">
                    <i class="ni ni-like-2"></i>
                </span>
                <div class="timeline-content">
                    <small class="text-white font-weight-bold">{{date("Y/m/d h:i:A", strtotime($ticket->created_at))}}</small>
                    <h5 class="text-white mt-3 mb-0">{{$ticket->message}}</h5>
                    <p class="text-white text-sm mt-1 mb-0">Admin</p>
                </div>
            </div>
          @foreach($reply as $df)
            @if($df->status==1)
              <div class="timeline-block">
                <span class="timeline-step badge-info">
                  <i class="ni ni-like-2"></i>
                </span>
                <div class="timeline-content">
                  <small class="text-white font-weight-bold">{{date("Y/m/d h:i:A", strtotime($df->created_at))}}</small>
                  <h5 class="text-white mt-3 mb-0">{{$df->reply}}</h5>
                  <p class="text-white text-sm mt-1 mb-0">Admin</p>
                </div>
              </div>
              @elseif($df->status==0)
                <div class="timeline-block">
                    <span class="timeline-step badge-info">
                    <i class="ni ni-like-2"></i>
                    </span>
                    <div class="timeline-content">
                    <small class="text-white font-weight-bold">{{date("Y/m/d h:i:A", strtotime($df->created_at))}}</small>
                    <h5 class="text-white mt-3 mb-0">{{$df->reply}}</h5>
                    <p class="text-white text-sm mt-1 mb-0">User</p>
                    </div>
                </div>
              @endif
          @endforeach
          </div>
        </div>
        <div style="    background-image: url(https://gluefunds.com/asset/jump/img/background-3.jpg);
    background-position: center center;
    background-size: cover;
    border: none!important;
    opacity: 1;
}" class="card-body">
          <form action="{{url('user/reply-ticket')}}" method="post">
          @csrf
            <div class="form-group row">
                <div class="col-lg-12">
                <textarea name="details" class="form-control no-border" rows="4" required></textarea>
                <input name="id" value="{{$ticket->ticket_id}}" type="hidden">
                </div>
            </div>               
            <div class="text-right">
              <button type="submit" class="btn btn-primary">Send<i class="icon-paperplane ml-2"></i></button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
@stop