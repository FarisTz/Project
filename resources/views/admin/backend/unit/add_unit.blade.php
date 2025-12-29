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
                                <h4 class="card-title">Add Unit
                                    <a href="{{ route('units.index') }}" class="btn btn-primary btn-sm float-end">Back</a>
                                </h4>
                            </div>
                            <div class="card-body">
                                <form action="{{ route('units.store') }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                            <div class="mb-3">
                                <label for="name" class="form-label">Unit Name</label>
                                <input type="text" value="{{ old('name') }}" class="form-control" id="name" name="name" required>
                                <strong class="text-danger ">{{ $errors->first('name') }}</strong>
                            </div>
                            <div class="mb-3">
                                <label for="short_code" class="form-label">Short Code</label>
                                <input type="text" value="{{ old('short_code') }}" class="form-control" id="short_code" name="short_code" required>
                                <strong class="text-danger ">{{ $errors->first('short_code') }}</strong>
                            </div>
                            <div class="mb-3">
                                <label for="description" class="form-label">Description</label>
                                <textarea class="form-control" id="description" name="description">{{ old('description') }}</textarea>
                                <strong class="text-danger ">{{ $errors->first('description') }}</strong>
                            </div>

                            <button type="submit" class="btn btn-primary">Add Unit</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
