@extends('admin.admin_master')

@section('content')

     <div class="content-page">
        <div class="content">
            <!-- Start Content-->
            <div style="padding: 20px;" class="container-xxl">
                <!-- Fixed Columns Datatable -->
                <div class="row">
                    <div class="col-12">
                        <div class="card">

                            <div class="card-header">
                                <h4 class="card-title">Add Category
                                    <a href="{{ route('categories.index') }}" class="btn btn-primary btn-sm float-end">Back</a>
                                </h4>
                            </div>
                            <div class="card-body">
                                <form action="{{ route('categories.update' ,$category->id) }}" method="POST" >
                                    @csrf
                                    @method('put')
                            <div class="mb-3">
                                <label for="name" class="form-label">Category Name</label>
                                <input type="text" value="{{$category->category_name, old('category_name') }}" class="form-control" id="category_name" name="category_name" required>
                                <strong class="text-danger ">{{ $errors->first('category_name') }}</strong>
                            </div>
                            

                            <button type="submit" class="btn btn-primary">Save Category</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
