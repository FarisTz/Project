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
                                <h4 class="card-title mb-0">All Category  <a href="{{ route('categories.create') }}" class="btn btn-primary btn-sm float-end">Add Category</a></h4>
                            </div>

                            <div class="card-body">
                                <table id="scroll-horizontal-datatable" class="table table-striped nowrap row-border order-column w-100">
                                    <thead>
                                        <tr>
                                            <th>SN</th>
                                            <th>Name</th>
                                            <th>Slug</th>
                                            <th>Action</th>

                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($categories as $key => $unit)
                                            <tr>
                                                <td>{{ $key + 1 }}</td>
                                                <td>{{ $unit->category_name }}</td>
                                                <td>{{ $unit->category_slug }}</td>
                                                <td>
                                                    <a href="{{ route('categories.edit', $unit->id) }}" class="btn btn-info btn-sm"> Edit</a>

                                                    <a href="{{ route('categories.delete', $unit->id) }}" id="delete" class="btn btn-danger btn-sm"> Delete</a>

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
