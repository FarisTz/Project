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
                                <h4 class="card-title mb-0">All Units  <a href="{{ route('units.create') }}" class="btn btn-primary btn-sm float-end">Add Unit</a></h4>
                            </div>

                            <div class="card-body">
                                <table id="scroll-horizontal-datatable" class="table table-striped nowrap row-border order-column w-100">
                                    <thead>
                                        <tr>
                                            <th>SN</th>
                                            <th>Name</th>
                                            <th>Abbreviation</th>
                                            <th>Description</th>
                                            <th>Action</th>

                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($units as $key => $unit)
                                            <tr>
                                                <td>{{ $key + 1 }}</td>
                                                <td>{{ $unit->name }}</td>
                                                <td>{{ $unit->short_code }}</td>
                                                <td>{{ $unit->description }}</td>
                                                <td>
                                                    <a href="{{ route('units.edit', $unit->id) }}" class="btn btn-info btn-sm"> Edit</a>
                                                    <a href="{{ route('units.delete', $unit->id) }}" id="delete" class="btn btn-danger btn-sm"> Delete</a>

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
