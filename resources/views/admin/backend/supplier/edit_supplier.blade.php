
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
                                <h4 class="card-title">Edit Supplier
                                    <a href="{{ route('suppliers.index') }}" class="btn btn-primary btn-sm float-end">All Suppliers</a>
                                </h4>
                            </div>
                            <div class="card-body">
                                <form action="{{ route('suppliers.update', $supplier->id) }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    @method('PUT')
                            <div class="mb-3">
                                <label for="name" class="form-label">Supplier Name</label>
                                <input type="text" class="form-control" id="name" name="name" value="{{ $supplier->name }}" required>
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="text" class="form-control" id="email" name="email" value="{{ $supplier->email }}" required>
                            </div>
                            <div class="mb-3">
                                <label for="phone" class="form-label">Phone</label>
                                <input type="text" class="form-control" id="phone" name="phone" value="{{ $supplier->phone }}" required>
                            </div>
                            <div class="mb-3">
                                <label for="address" class="form-label">AAddress</label>
                                <input type="text" class="form-control" id="address" name="address" value="{{ $supplier->address }}" required>
                            </div>
                            <button type="submit" class="btn btn-primary">Update Supplier</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
