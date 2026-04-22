@extends('layout')
@section('title','Add Product')
@section('main')
<section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Add Product</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="dashboard">Dashboard</a></li>
              <li class="breadcrumb-item active">Add Product</li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>
	<section class="content">
      <div class="container-fluid">
        <div class="row justify-content-center">
          <div class="col-md-8">
		  @if(session('error'))<p class="text-danger">{{session('error')}}</p>@endif
            <div class="card card-secondary">
              <div class="card-header">
                <h3 class="card-title">Add New Product</h3>
              </div>
              <!-- /.card-header -->
              <!-- form start -->
              <form action="addproduct" method="post" enctype="multipart/form-data">
				@csrf
                <div class="card-body">
                  <div class="form-group">
                    <label for="exampleInputEmail1">Title</label>
                    <input type="text" class="form-control" name="title">
					@error('title')<p class="text-danger">{{$message}}</p> @endif
                  </div>
				  <div class="form-group">
                    <label for="exampleInputEmail1">Description</label>
                    <textarea class="form-control" name="description"></textarea>
					@error('description')<p class="text-danger">{{$message}}</p> @endif
                  </div>
				  <div class="form-group">
                    <label for="exampleInputEmail1">Price</label>
                    <input type="text" class="form-control" name="price">
					@error('price')<p class="text-danger">{{$message}}</p> @endif
                  </div>
				  <div class="form-group">
                    <label for="exampleInputEmail1">SKU</label>
                    <input type="text" class="form-control" name="sku">
					@error('sku')<p class="text-danger">{{$message}}</p> @endif
                  </div>
				  <div class="form-group">
                  <label for="exampleSelectRounded0">Category</label>
                  <select class="custom-select rounded-0" name="category">
                    <option>Select Category</option>
					@foreach($cats as $cat)
						<option value={{$cat->id}}>{{$cat->title}}</option>
					@endforeach
                  </select>
				  @error('category')<p class="text-danger">{{$message}}</p> @endif
                </div>
				  <div class="form-group">
                    <label for="exampleInputFile">Uoload Image</label>
                    <div class="input-group">
                        <input type="file" class="custom-file-input" name="image">
                        <label class="custom-file-label" for="exampleInputFile">Choose file</label>
                    </div>
					@error('image')<p class="text-danger">{{$message}}</p> @endif
                  </div>
                </div>
                <div class="card-footer">
                  <button type="submit" class="btn btn-primary">Submit</button>
                </div>
              </form>
            </div>
          </div>
		</div>
		</div>
	</section>
@endsection