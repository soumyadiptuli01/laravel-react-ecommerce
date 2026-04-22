@extends('layout')
@section('title','All Orders')
@section('main')
<section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Orders</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="dashboard">Dashboard</a></li>
              <li class="breadcrumb-item active">Orders</li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>
	<section class="content">
      <div class="container-fluid">
        <div class="row justify-content-center">
          <div class="col-md-12">
		  @if(session('success'))<p class="text-success">{{session('success')}}</p>@endif
            <div class="card">
              <div class="card-header">
                <h3 class="card-title">All Orders</h3>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <table class="table table-bordered">
                  <thead>
                    <tr>
                      <th>Order id</th>
                      <th>Subtotal</th>
                      <th>Shipping Charge</th>
                      <th>Name</th>
                      <th>Email</th>
                      <th>Order Date</th>
                      <th>View</th>
                    </tr>
                  </thead>
                  <tbody>
					@foreach($orders as $order)
                    <tr>
                      <td>{{$order->id}}</td>
                      <td>${{$order->total}}</td>
                      <td>${{$order->shipping_charge}}</td>
                      <td>{{$order->fullname}}</td>
                      <td>{{$order->email}}</td>
                      <td>{{$order->created_at->format('d M Y')}}</td>
                      <td>
                        <a href="/orderdetails/{{$order->id}}" class="text-success"><i class="fa-solid fa-arrow-right-to-bracket"></i></a>
                      </td>
                    </tr>
					@endforeach
                  </tbody>
                </table>
              </div>
            </div>
          </div>
		</div>
		</div>
	</section>
@endsection
