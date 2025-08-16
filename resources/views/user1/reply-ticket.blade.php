@extends('userlayout')

@section('content')
<link rel="stylesheet" href="{{url('/')}}/asset/dashboard/css/argon.css?v=1.1.0" type="text/css">
<div class="content-body">
<div class="pb-6 d-flex align-items-center">
  <!-- Mask -->
  <span class="mask bg-gradient-default opacity-1"></span>
  <!-- Header container -->
  <div class="container-fluid d-flex align-items-center">
    <div class="row">
      <div class="col-lg-12 col-7">
        <h1 class="display-2 text-dark">Customer support</h1>
      </div>
    </div>
  </div>
</div>
<div class="container-fluid mt--6">
<div class="content-wrapper">
  <div class="row">
    <div class="col-lg-12">
      <div class="card bg-white shadow">
        <div class="card-header bg-transparent">
          <h3 class="mb-0 text-primary">Log</h3>
        </div>
        <div class="card-body">
          <div class="timeline timeline-one-side" data-timeline-content="axis" data-timeline-axis-style="dashed">
            <div class="timeline-block">
                <span class="timeline-step badge-info">
                    <i class="ni ni-like-2"></i>
                </span>
                <div class="timeline-content">
                    <small class="text-dark font-weight-bold">{{date("Y/m/d h:i:A", strtotime($ticket->created_at))}}</small>
                    <h5 class="text-dark mt-3 mb-0">{{$ticket->message}}</h5>
                    <p class="text-dark text-sm mt-1 mb-0">Admin</p>
                </div>
            </div>
          @foreach($reply as $df)
            @if($df->status==1)
              <div class="timeline-block">
                <span class="timeline-step badge-info">
                  <i class="ni ni-like-2"></i>
                </span>
                <div class="timeline-content">
                  <small class="text-dark font-weight-bold">{{date("Y/m/d h:i:A", strtotime($df->created_at))}}</small>
                  <h5 class="text-dark mt-3 mb-0">{{$df->reply}}</h5>
                  <p class="text-dark text-sm mt-1 mb-0">Admin</p>
                </div>
              </div>
              @elseif($df->status==0)
                <div class="timeline-block">
                    <span class="timeline-step badge-info">
                    <i class="ni ni-like-2"></i>
                    </span>
                    <div class="timeline-content">
                    <small class="text-dark font-weight-bold">{{date("Y/m/d h:i:A", strtotime($df->created_at))}}</small>
                    <h5 class="text-dark mt-3 mb-0">{{$df->reply}}</h5>
                    <p class="text-dark text-sm mt-1 mb-0">User</p>
                    </div>
                </div>
              @endif
          @endforeach
          </div>
        </div>
        <div class="card-body">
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
  </div>
@stop