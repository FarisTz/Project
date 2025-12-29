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
                                <h4 class="card-title">Edit Warehouse
                                    <a href="{{ route('warehouse.index') }}" class="btn btn-primary btn-sm float-end">Back</a>
                                </h4>
                            </div>
                            <div class="card-body">
                                <form action="{{ route('warehouse.update',$warehouse->id) }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    @method('put')
                            <div class="mb-3">
                                <label for="name" class="form-label">WareHouse Name</label>
                                <input type="text" value="{{ $warehouse->name, old('name') }}" class="form-control" id="name" name="name" required>
                                <strong class="text-danger ">{{ $errors->first('name') }}</strong>
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label">Warehouse Email</label>
                                <input type="text" value="{{ $warehouse->email,old('email') }}" class="form-control" id="email" name="email" required>
                                <strong class="text-danger ">{{ $errors->first('email') }}</strong>
                            </div>
                            <div class="mb-3">
                                <label for="phone" class="form-label">WareHouse Phone</label>
                                <input type="text" value="{{ $warehouse->phone,old('phone') }}" class="form-control" id="phone" name="phone" required>
                                <strong class="text-danger ">{{ $errors->first('phone') }}</strong>
                            </div>
                            <div class="mb-3">
                                <label for="address" class="form-label">WareHouse Address</label>
                                <input type="text" value="{{ $warehouse->address,old('address') }}" class="form-control" id="address" name="address" required>
                                <strong class="text-danger ">{{ $errors->first('address') }}</strong>
                            </div>
                            <div class="row">
                                <a class="btn col-md-2 my-1 mx-1 btn-secondary" href="{{ route('warehouse.index') }}"> cancel</a>
                                <button type="submit" class="btn col-md-2 mx-1 my-1 btn-primary">Update WareHouse</button>

                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
