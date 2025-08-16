@extends('master')

@section('content')

<style>
    

.order-card {
    color: #fff;
}

.bg-c-blue {
    background: linear-gradient(45deg,#4099ff,#73b4ff);
}

.bg-c-green {
    background: linear-gradient(45deg,#2ed8b6,#59e0c5);
}

.bg-c-yellow {
    background: linear-gradient(45deg,#FFB64D,#ffcb80);
}

.bg-c-pink {
    background: linear-gradient(45deg,#FF5370,#ff869a);
}

.bg-c-purple {
    background: linear-gradient(45deg,#660033,#990000);
}
.bg-c-brown {
    background: linear-gradient(45deg,#fcb045,#7715b9);
}
.bg-c-pink {
    background: linear-gradient(45deg,#FF5370,#ff869a);
}

.card {
    border-radius: 5px;
    -webkit-box-shadow: 0 1px 2.94px 0.06px rgba(4,26,55,0.16);
    box-shadow: 0 1px 2.94px 0.06px rgba(4,26,55,0.16);
    border: none;
    margin-bottom: 30px;
    -webkit-transition: all 0.3s ease-in-out;
    transition: all 0.3s ease-in-out;
}

.card .card-block {
    padding: 25px;
}

.order-card i {
    font-size: 26px;
}

.f-left {
    float: left;
}

.f-right {
    float: right;
}                                   

</style>

<div class="content">
<!--    
<div class="row">
  <div class="col-md-4">
    <div class="card border-left-3 border-left-violet rounded-left-0">
      <div class="card-body">
        <div class="d-sm-flex align-item-sm-center flex-sm-nowrap">
          <div>
            <h6 class="font-weight-semibold">Users</h6>
            <ul class="list list-unstyled mb-0">
              <li>Active users: <span class="font-weight-semibold text-default">#{{$activeusers}}</span></li>
              <li>Blocked users: <span class="font-weight-semibold text-default">#{{$blockedusers}}</span></li>
            </ul>
          </div>

          <div class="text-sm-right mb-0 mt-3 mt-sm-0 ml-auto">
            <h3 class="font-weight-semibold">#{{$totalusers}}</h3>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card border-left-3 border-left-violet rounded-left-0">
      <div class="card-body">
        <div class="d-sm-flex align-item-sm-center flex-sm-nowrap">
          <div>
            <h6 class="font-weight-semibold">Support Ticket</h6>
            <ul class="list list-unstyled mb-0">
              <li>Open tickets: <span class="font-weight-semibold text-default">
                #{{$openticket}}</span></li>
              <li>Closed tickets: <span class="font-weight-semibold text-default">
                #{{$closedticket}}</span>
              </li>
            </ul>
          </div>
          <div class="text-sm-right mb-0 mt-3 mt-sm-0 ml-auto">
            <h3 class="font-weight-semibold">#{{$totalticket}}</h3>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card border-left-3 border-left-violet rounded-left-0">
      <div class="card-body">
        <div class="d-sm-flex align-item-sm-center flex-sm-nowrap">
          <div>
            <h6 class="font-weight-semibold">Platform Reviews</h6>
            <ul class="list list-unstyled mb-0">
              <li>Published reviews: <span class="font-weight-semibold text-default">
                #{{$pubreview}}</span></li>
              <li>Pending reviews: <span class="font-weight-semibold text-default">
                #{{$unpubreview}}</span>
              </li>
            </ul>
          </div>
          <div class="text-sm-right mb-0 mt-3 mt-sm-0 ml-auto">
            <h3 class="font-weight-semibold">#{{$totalreview}}</h3>
          </div>
        </div>
      </div>
    </div>
  </div>  
  <div class="col-md-4">
    <div class="card border-left-3 border-left-violet rounded-left-0">
      <div class="card-body">
        <div class="d-sm-flex align-item-sm-center flex-sm-nowrap">
          <div>
            <h6 class="font-weight-semibold">Other Deposits</h6>
            <ul class="list list-unstyled mb-0">
              <li>Pending: <span class="font-weight-semibold text-default">
                #{{$pendingdep}}</span></li>
              <li>Approved: <span class="font-weight-semibold text-default">
                #{{$approveddep}}</span>
              </li>              
              <li>Declined: <span class="font-weight-semibold text-default">
                #{{$declineddep}}</span>
              </li>
            </ul>
          </div>
          <div class="text-sm-right mb-0 mt-3 mt-sm-0 ml-auto">
            <h3 class="font-weight-semibold">#{{$totaldeposit}}</h3>
          </div>
        </div>
      </div>
    </div>
  </div>  
  <div class="col-md-4">
    <div class="card border-left-3 border-left-violet rounded-left-0">
      <div class="card-body">
        <div class="d-sm-flex align-item-sm-center flex-sm-nowrap">
          <div>
            <h6 class="font-weight-semibold">Withdrawal</h6>
            <ul class="list list-unstyled mb-0">
              <li>Pending: <span class="font-weight-semibold text-default">
                #{{$pendingwd}}</span></li>
              <li>Approved: <span class="font-weight-semibold text-default">
                #{{$approvedwd}}</span>
              </li>              
              <li>Declined: <span class="font-weight-semibold text-default">
                #{{$declinedwd}}</span>
              </li>
            </ul>
          </div>
          <div class="text-sm-right mb-0 mt-3 mt-sm-0 ml-auto">
            <h3 class="font-weight-semibold">#{{$totalwd}}</h3>
          </div>
        </div>
      </div>
    </div>
  </div>   
  <div class="col-md-4">
    <div class="card border-left-3 border-left-violet rounded-left-0">
      <div class="card-body">
        <div class="d-sm-flex align-item-sm-center flex-sm-nowrap">
          <div>
            <h6 class="font-weight-semibold">Investment plans</h6>
            <ul class="list list-unstyled mb-0">
              <li>Active: <span class="font-weight-semibold text-default">
                #{{$appplan}}</span></li>
              <li>Disabled: <span class="font-weight-semibold text-default">
                #{{$penplan}}</span>
              </li>              
            </ul>
          </div>
          <div class="text-sm-right mb-0 mt-3 mt-sm-0 ml-auto">
            <h3 class="font-weight-semibold">#{{$totalplan}}</h3>
          </div>
        </div>
      </div>
    </div>
  </div>  
  <div class="col-md-4">
    <div class="card border-left-3 border-left-violet rounded-left-0">
      <div class="card-body">
        <div class="d-sm-flex align-item-sm-center flex-sm-nowrap">
          <div>
            <h6 class="font-weight-semibold">Investment</h6>
            <ul class="list list-unstyled mb-0">
              <li>Active: <span class="font-weight-semibold text-default">
                #{{$appprofit}}</span></li>
              <li>Completed: <span class="font-weight-semibold text-default">
                #{{$penprofit}}</span>
              </li>              
            </ul>
          </div>
          <div class="text-sm-right mb-0 mt-3 mt-sm-0 ml-auto">
            <h3 class="font-weight-semibold">#{{$totalprofit}}</h3>
          </div>
        </div>
      </div>
    </div>
    

  </div>
  </div>
  -->
  
  <link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.3.0/css/font-awesome.min.css" rel="stylesheet">

    <div class="row">
        <div class="col-md-4 ">
            <div class="card bg-c-blue order-card">
                <div class="card-block">
                    <h5 class="m-b-20 font-weight-bold">Registered Users</h5>
                    <h2 class="text-right"><i class="fa fa-cart-plus f-left"></i><span>{{$totalusers}}</span></h2>
                    <p class="m-b-0">Active Userss<span class="f-right">{{$activeusers}}</span></p>
                    <p class="m-b-0">Blocked Users<span class="f-right">{{$blockedusers}}</span></p>
                </div>
            </div>
        </div>
        
        <div class="col-md-4 ">
            <div class="card bg-c-green order-card">
                <div class="card-block">
                    <h5 class="m-b-20 font-weight-bold">Support Ticket</h5>
                    <h2 class="text-right"><i class="fa fa-rocket f-left"></i><span>{{$totalticket}}</span></h2>
                    <p class="m-b-0">Open Tickets<span class="f-right">{{$openticket}}</span></p>
                    <p class="m-b-0">Closed Tickets<span class="f-right">{{$closedticket}}</span></p>
                </div>
            </div>
        </div>
        
        <div class="col-md-4 ">
            <div class="card bg-c-yellow order-card">
                <div class="card-block">
                    <h5 class="m-b-20 font-weight-bold">Platform Reviews</h5>
                    <h2 class="text-right"><i class="fa fa-refresh f-left"></i><span>{{$totalreview}}</span></h2>
                    <p class="m-b-0">Published Reviews<span class="f-right">{{$pubreview}}</span></p>
                    <p class="m-b-0">Pending Reviews<span class="f-right">{{$unpubreview}}</span></p>
                </div>
            </div>
        </div>
        
        <div class="col-md-4 ">
            <div class="card bg-c-pink order-card">
                <div class="card-block">
                    <h5 class="m-b-20 font-weight-bold">All Deposits</h5>
                    <h2 class="text-right"><i class="fa fa-credit-card f-left"></i><span>{{$totaldeposit}}</span></h2>
                    <p class="m-b-0">Pending Deposits<span class="f-right">{{$pendingdep}}</span></p>
                    <p class="m-b-0">Approved Deposits<span class="f-right">{{$approveddep}}</span></p>
                    <p class="m-b-0">Declined Deposits<span class="f-right">{{$declineddep}}</span></p>
                </div>
            </div>
        </div>
        
        <div class="col-md-4 ">
            <div class="card bg-c-brown order-card">
                <div class="card-block">
                    <h5 class="m-b-20 font-weight-bold">All Withdrawals</h5>
                    <h2 class="text-right"><i class="fa fa-credit-card f-left"></i><span>{{$totalwd}}</span></h2>
                    <p class="m-b-0">Pending Withdrawals<span class="f-right">{{$pendingwd}}</span></p>
                    <p class="m-b-0">Approved Withdrawals<span class="f-right">{{$approvedwd}}</span></p>
                    <p class="m-b-0">Declined Withdrawals<span class="f-right">{{$declinedwd}}</span></p>
                </div>
            </div>
        </div>
        
        <div class="col-md-4 ">
            <div class="card bg-c-purple order-card">
                <div class="card-block">
                    <h5 class="m-b-20 font-weight-bold">All Investments</h5>
                    <h2 class="text-right"><i class="fa fa-credit-card f-left"></i><span>{{$totalprofit}}</span></h2>
                    <p class="m-b-0">Investment Plans<span class="f-right">{{$appplan}}</span></p>
                    <p class="m-b-0">Running Investments<span class="f-right">{{$appplan}}</span></p>
                    <p class="m-b-0">Investment Profits<span class="f-right">{{$penprofit}}</span></p>
                </div>
            </div>
        </div>
        
	</div>
	
	
	<div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header header-elements-inline">
                        <h6 class="card-title font-weight-semibold">User Activities</h6>
                    </div>
                    <div class="">
                        <table class="table datatable-show-all">
                            <thead>
                                <tr>
                                    <th>User Name</th>
                                    <th>Email</th>
                                    <th>IP Address</th>                                                                       
                                    <th>Last Login</th>  
                                </tr>
                            </thead>
                            <tbody>
                            @foreach($allUsers as $k=>$val)
                                <tr>
                                    <td>{{ $val->username }}</td>
                                    <td>{{ $val->email }}</td>  
                                    <td>{{ $val->ip_address }}</td>
                                    <td>{{ $val->last_login }}</td>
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