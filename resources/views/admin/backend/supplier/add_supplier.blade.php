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
                                <h4 class="card-title">Add Supplier
                                    <a href="{{ route('suppliers.index') }}" class="btn btn-primary btn-sm float-end">Back</a>
                                </h4>
                            </div>
                            <div class="card-body">
                                <form action="{{ route('suppliers.store') }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                            <div class="mb-3">
                                <label for="name" class="form-label">Supplier Name</label>
                                <input type="text" value="{{ old('name') }}" class="form-control" id="name" name="name" required>
                                <strong class="text-danger ">{{ $errors->first('name') }}</strong>
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="text" value="{{ old('email') }}" class="form-control" id="email" name="email" required>
                                <strong class="text-danger ">{{ $errors->first('email') }}</strong>
                            </div>
                            <div class="mb-3">
                                <label for="phone" class="form-label">Phone</label>
                                <input type="text" value="{{ old('phone') }}" class="form-control" id="phone" name="phone" required>
                                <strong class="text-danger ">{{ $errors->first('phone') }}</strong>
                            </div>
                            <div class="mb-3">
                                <label for="address" class="form-label">Address</label>
                                <input type="text" value="{{ old('address') }}" class="form-control" id="address" name="address" required>
                                <strong class="text-danger ">{{ $errors->first('address') }}</strong>
                            </div>
                            <button type="submit" class="btn btn-primary">Add Supplier</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
