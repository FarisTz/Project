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

                                            <h4 class="card-title mb-0">All Purchase
                                                  <a href="{{ route('add.purchase') }}" class="btn btn-secondary  float-end">Add Purchase</a></h4>

                                    </div><!-- end card header -->

                                    <div class="card-body">
                                        <table id="scroll-horizontal-datatable" class="table table-striped nowrap row-border order-column w-100">
                                            <thead>
                                                <tr>
                                                    <th>Sl</th>
                                                    <th>WareHouse</th>
                                                    <th>Status</th>
                                                    <th>Grand hey Total</th>
                                                    <th>Payment</th>
                                                    <th>Created</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                    @foreach ($allData as $key=> $item)
                                                    <tr>
                                                        <td>{{ $key+1 }}</td>
                                                        <td>{{ $item['warehouse']['name'] }}</td>
                                                        <td>{{ $item->status }}</td>
                                                        <td>${{ $item->grand_total }}</td>
                                                        <td>Cash</td>
                                                        <td>{{ \Carbon\Carbon::parse($item->created_at)->format('Y-m-d') }}</td>
                                                        <td>
                                                            <a title="Details" href="{{ route('details.purchase',$item->id) }}" class="btn btn-info btn-sm"> <span class="mdi mdi-eye-circle mdi-18px"></span> </a>

                                                            <a title="PDF Invoice" href="{{ route('invoice.purchase',$item->id) }}" class="btn btn-primary btn-sm"> <span class="mdi mdi-download-circle mdi-18px"></span> </a>

                                                                <a title="Edit" href="{{ route('edit.purchase',$item->id) }}" class="btn btn-success btn-sm"> <span class="mdi mdi-book-edit mdi-18px"></span> </a>

                                                                <a title="Delete" href="{{ route('delete.purchase',$item->id) }}" class="btn btn-danger btn-sm" id="delete"><span class="mdi mdi-delete-circle  mdi-18px"></span></a>
                                                                    </td>
                                                    </tr>
                                                    @endforeach

                                            </tbody>
                                        </table>
                                    </div>

                                </div>
                            </div>
                        </div>
        </div>

    </div> <!-- container-fluid -->
</div> <!-- content -->



@endsection
