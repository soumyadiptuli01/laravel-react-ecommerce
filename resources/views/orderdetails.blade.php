@extends('layout')
@section('title','Order Details')
@section('main')
<section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Order Details</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="dashboard">Dashboard</a></li>
              <li class="breadcrumb-item active">Order Details</li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>
	<section class="content">
      <div class="container-fluid">
        <div class="row justify-content-center">
          <div class="col-md-12">
			
			<div class="invoice p-3 mb-3">
              <!-- title row -->
              <div class="row">
                <div class="col-12">
                  <h4>
                    <i class="fas fa-globe"></i> Order id- {{$orderdetails[0]->id}}.
                    <small class="float-right">Date: {{$orderdetails[0]->created_at->format('d M Y')}}</small>
                  </h4>
                </div>
                <!-- /.col -->
              </div>
              <!-- info row -->
              <div class="row invoice-info">
                <div class="col-sm-4 invoice-col">
                  Customer Details:
                  <address>
                    <strong>{{$orderdetails[0]->fullname}}</strong><br>
                    {{$orderdetails[0]->address}}<br>
                    {{$orderdetails[0]->city}}, {{$orderdetails[0]->zipcode}}<br>
                    Phone: {{$orderdetails[0]->phone}}<br>
                    Email: {{$orderdetails[0]->email}}
                  </address>
                </div>
                <!-- /.col -->
                <div class="col-sm-4 invoice-col">
                  <b>Order ID:</b> {{$orderdetails[0]->id}}<br>
                  <b>Date:</b> {{$orderdetails[0]->created_at->format('d M Y')}}<br>
                </div>
                <!-- /.col -->
              </div>
              <!-- /.row -->

              <!-- Table row -->
              <div class="row">
                <div class="col-12 table-responsive">
                  <table class="table table-striped">
                    <thead>
                    <tr>
                      <th>Qty</th>
                      <th>Product</th>
                      <th>Subtotal</th>
                    </tr>
                    </thead>
                    <tbody>
					@foreach($orderdetails[0]->orderitem as $item)
                    <tr>
                      <td>{{$item->quantity}}</td>
                      <td><a href="/product/edit/{{$item->product_id}}">{{$item->product}}</a></td>
                      <td>${{$item->price}}</td>
                    </tr>
					@endforeach
                    </tbody>
                  </table>
                </div>
                <!-- /.col -->
              </div>
              <!-- /.row -->

              <div class="row">
                <!-- accepted payments column -->
                <div class="col-6">
                  <p class="lead">Payment Methods:</p>

                  <p class="text-muted well well-sm shadow-none" style="margin-top: 10px;">
                    {{$orderdetails[0]->delivery}}
                  </p>
                </div>
                <!-- /.col -->
                <div class="col-6">

                  <div class="table-responsive">
                    <table class="table">
                      <tbody><tr>
                        <th style="width:50%">Subtotal:</th>
                        <td>${{$orderdetails[0]->total}}</td>
                      </tr>
                      <tr>
                        <th>Shipping:</th>
                        <td>${{$orderdetails[0]->shipping_charge}}</td>
                      </tr>
                      <tr>
                        <th>Total:</th>
                        <td>${{$orderdetails[0]->total + $orderdetails[0]->shipping_charge}}</td>
                      </tr>
                    </tbody></table>
                  </div>
                </div>
                <!-- /.col -->
              </div>
            </div>
		  </div>
		</div>
	</div>
</section>
@endsection