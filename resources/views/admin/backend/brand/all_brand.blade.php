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
                                <h4 class="card-title mb-0">All Brands  <a href="{{ route('brands.create') }}" class="btn btn-primary btn-sm float-end">Add Brand</a></h4>
                            </div>

                            <div class="card-body">
                                <table id="scroll-horizontal-datatable" class="table table-striped nowrap row-border order-column w-100">
                                    <thead>
                                        <tr>
                                            <th>SN</th>
                                            <th>Name</th>
                                            <th>Image</th>
                                            <th>Action</th>

                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($brands as $key => $brand)
                                            <tr>
                                                <td>{{ $key + 1 }}</td>
                                                <td>{{ $brand->name }}</td>
                                                <td>
                                                    <img src="{{ asset('Storage/' . $brand->image) }}" alt="{{ $brand->name }}" style="width: 50px; height: 50px;">
                                                </td>
                                                <td>
                                                    <a href="{{ route('brands.edit', $brand->id) }}" class="btn btn-info btn-sm">Edit</a>
                                                    <a href="{{ route('brands.delete', $brand->id) }}" id="delete" class="btn btn-danger btn-sm">Delete</a>

                                                </td>
                                                @endforeach
                                            </tr>



                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
