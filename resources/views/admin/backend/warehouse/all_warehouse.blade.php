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
                                <h4 class="card-title mb-0">All Warehouse  <a href="{{ route('warehouse.create') }}" class="btn btn-primary btn-sm float-end">Add Warehouse</a></h4>
                            </div>

                            <div class="card-body">
                                <table id="scroll-horizontal-datatable" class="table table-striped nowrap row-border order-column w-100">
                                    <thead>
                                        <tr>
                                            <th>SN</th>
                                            <th>WareHouse Name</th>
                                            <th>WareHouse Email</th>
                                            <th>WareHouse Phone</th>
                                            <th>WareHouse Address</th>
                                            <th>Action</th>

                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($warehouses as $key => $warehouse)
                                            <tr>
                                                <td>{{ $key + 1 }}</td>
                                                <td>{{ $warehouse->name }}</td>
                                                <td>{{ $warehouse->email }}</td>
                                                <td>{{ $warehouse->phone }}</td>
                                                <td>{{ $warehouse->address }}</td>
                                                <td>
                                                    <a href="{{ route('warehouse.edit', $warehouse->id) }}" class="btn btn-info btn-sm">Edit</a>
                                                    <a href="{{ route('warehouse.delete', $warehouse->id) }}" id="delete" class="btn btn-danger btn-sm">Delete</a>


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
