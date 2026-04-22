@extends('layout')
@section('title','All Products')
@section('main')
<section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Products</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="dashboard">Dashboard</a></li>
              <li class="breadcrumb-item active">Products</li>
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
                <h3 class="card-title">All Products</h3>
				<h6 class="text-right"><a href="addproduct" class="text-success text-bold">Add New <i class="fa-solid fa-arrow-right"></i></a></h6>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <table class="table table-bordered">
                  <thead>
                    <tr>
                      <th></th>
                      <th>Title</th>
                      <th>Category</th>
                      <th>Price</th>
                      <th>SKU</th>
                      <th>Action</th>
                    </tr>
                  </thead>
                  <tbody>
					@foreach($products as $product)
                    <tr>
                      <td><img src="{{ url('storage/productimage/'.$product->image) }}" width="52"></td>
                      <td>{{$product->title}}</td>
                      <td>{{$product->category->title}}</td>
                      <td>${{$product->price}}</td>
                      <td>{{$product->sku}}</td>
                      <td>
                        <a href="" onclick="return confirm('Are you sure you want to delete this Category?');"><i class="fa-solid fa-rectangle-xmark text-danger"></i></a> | <a href="/product/edit/{{$product->id}}"><i class="fa-solid fa-pen-to-square text-success"></i></a>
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