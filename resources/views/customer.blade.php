@extends('layout')
@section('title','All Customers')
@section('main')
<section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>All Customers</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="/">Dashboard</a></li>
              <li class="breadcrumb-item active">All Customers</li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>
	<section class="content">
      <div class="container-fluid">
        <div class="row">
			<div class="col-md-12">
				<div class="card">
              <div class="card-header">
                <h3 class="card-title">Customer List</h3>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <table class="table table-bordered">
                  <thead>
                    <tr>
                      <th>#</th>
                      <th>Name</th>
                      <th>Email</th>
                      <th>Phone</th>
                      <th>Address</th>
                    </tr>
                  </thead>
                  <tbody>
					@foreach($results as $result)
						<tr>
						  <td>{{$result->id}}</td>
						  <td>{{$result->name}}</td>
						  <td>{{$result->email}}</td>
						  <td>{{$result->customerdetail!='' ? $result->customerdetail->phone : ""}}</td>
						  <td>{{$result->customerdetail!='' ? $result->customerdetail->address : ""}}, {{$result->customerdetail!='' ? $result->customerdetail->city : ""}}, {{$result->customerdetail!='' ? $result->customerdetail->state : ""}}, {{$result->customerdetail!='' ? $result->customerdetail->zip : ""}}</td>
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