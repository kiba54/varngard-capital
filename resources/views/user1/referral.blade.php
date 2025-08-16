@extends('userlayout')

@section('content')
<link rel="stylesheet" href="{{url('/')}}/asset/dashboard/css/argon.css?v=1.1.0" type="text/css">
<style>
    table.dataTable thead th {
    font-size: 10px !important;
}
</style>
<div class="content-body">
<div class="pb-6 d-flex align-items-center">
  <!-- Mask -->
  <span class="mask bg-gradient-default opacity-4"></span>
  <!-- Header container -->
  <div class="container-fluid d-flex align-items-center">
    <div class="row">
      <div class="col-lg-12 col-7">
        <h1 class="display-2 text-white">Referral system</h1>
      </div>
    </div>
  </div>
</div>
<div class="container-fluid mt--6">
<div class="content-wrapper">
  <div class="row">
    <div class="col-lg-12">
      <div class="card shadow">
        <div class="card-header bg-transparent">
          <h3 class="mb-0">Referrals</h3>
        </div>
        <div class="table-responsive py-4">
        <table class="table table-flush" id="datatable-buttons">
          <thead class="thead-light">
            <tr>
              <th>S/N</th>
              <th>Name</th>
              <th>Username</th>
              <th>Created</th>
              <th>Updated</th>
            </tr>
          </thead>
          <tbody>  
            @foreach($referral as $k=>$val)
              <tr>
                <td>{{++$k}}.</td>
                <td>{{$val->user->name}}</td>
                <td>{{$val->user->username}}</td>
                <td>{{date("Y/m/d h:i:A", strtotime($val->created_at))}}</td>
                <td>{{date("Y/m/d h:i:A", strtotime($val->updated_at))}}</td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>
      </div>
    </div>   
    <div class="col-lg-12">
      <div class="card shadow">
        <div class="card-header bg-transparent">
          <h3 class="mb-0">Earnings</h3>
        </div>
        <div class="table-responsive py-4">
        <table class="table table-flush" id="datatable-buttons">
          <thead class="thead-light">
            <tr>
              <th>S/N</th>
              <th>Amount</th>
              <th>Name</th>
              <th>Username</th>
              <th>Created</th>
              <th>Updated</th>
            </tr>
          </thead>
          <tbody>  
            @foreach($earning as $k=>$val)
              <tr>
                <td>{{++$k}}.</td>
                <td>{{substr($val->amount,0,9).$currency->name}}</td>
                <td>{{$val->user->name}}</td>
                <td>{{$val->user->username}}</td>
                <td>{{date("Y/m/d h:i:A", strtotime($val->created_at))}}</td>
                <td>{{date("Y/m/d h:i:A", strtotime($val->updated_at))}}</td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>
      </div>
    </div>
  </div>
  </div>
@stop