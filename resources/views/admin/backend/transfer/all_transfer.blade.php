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
                                <h4 class="card-title mb-0">All Tranfer  <a href="{{ route('add.transfer') }}" class="btn btn-secondary btn-sm float-end">Add Transfer</a></h4>
                            </div>

<div class="card-body">
    <table id="scroll-horizontal-datatable" class="table table-striped nowrap row-border order-column w-100">
        <thead>
        <tr>
            <th>Sl</th>
            <th>Date</th>
            <th>From WareHouse</th>
            <th>To WareHouse</th>
            <th>Product</th>
            <th>Stock Transfer</th>
            <th>Action</th>
        </tr>
        </thead>
        <tbody>
    @foreach ($allData as $key=> $item)
    <tr>
        <td>{{ $key+1 }}</td>
        <td>{{ \Carbon\Carbon::parse($item->date)->format('Y-m-d') }}</td>
        <td>{{ $item['fromWarehouse']['name'] }}</td>
        <td>{{ $item['toWarehouse']['name'] }}</td>
        <td> @foreach ($item->transferItems as $transferItem)
            {{ $transferItem->product->name ?? 'N/A' }} <br>
        @endforeach </td>

        <td> @foreach ($item->transferItems as $transferItem)
            <h4> <span class="badge text-bg-info">{{ $transferItem->quantity }}</span></h4>
             <br>
        @endforeach </td>

        <td>
   <a title="Details" href="{{ route('details.transfer',$item->id) }}" class="btn btn-info btn-sm"> <span class="mdi mdi-eye-circle mdi-18px"></span> </a>

    <a title="Edit" href="{{ route('edit.transfer',$item->id) }}" class="btn btn-success btn-sm"> <span class="mdi mdi-book-edit mdi-18px"></span> </a>

    <a title="Delete" href="{{ route('delete.transfer',$item->id) }}" class="btn btn-danger btn-sm" id="delete"><span class="mdi mdi-delete-circle  mdi-18px"></span></a>
        </td>
    </tr>
    @endforeach

        </tbody>
    </table>
</div>

                </div>
            </div>
        </div>




    </div> <!-- container-fluid -->

</div> <!-- content -->



@endsection
