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
                                <h4 class="card-title mb-0">All Product  <a href="{{ route('product.create') }}" class="btn btn-primary btn-sm float-end">Add Product</a></h4>
                            </div>

                            <div class="card-body">
                                <table id="scroll-horizontal-datatable"  class="table table-striped nowrap row-border order-column w-100">
                                    <thead>
                                        <tr>

                                        <th>Sl</th>
                                        <th>Name</th>
                                        <th>Warehouse</th>
                                        <th>Image</th>
                                        <th>Price</th>
                                        <th>In Stock</th>
                                        <th>Action</th>


                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($products as $key => $product)
                                            <tr>
                                                <td>{{ $key + 1 }}</td>
                                                <td class="prod-name">{{ $product->name }}</td>
                                                <td>{{ $product->warehouses->name }}</td>
                                                <td>
                                                      {{-- show only first image --}}
                                                        @if($product->images->isNotEmpty())
                                                            <img src="{{ asset('storage/' . $product->images->first()->image) }}"
                                                               width="50" alt="Product Image" class="rounded">

                                                        @else
                                                            <img alt="No Image" class="rounded" src="{{ asset('storage/User/no_image.jpg') }}" width="50" alt="">
                                                        @endif


                                                         {{-- hidden data for modal --}}
                                                        <div class="d-none" id="product-data-{{ $product->id }}">
                                                            <span class="prod-name">{{ $product->name }}</span>
                                                            <span class="prod-desc">{{ $product->description }}</span>
                                                            <span class="prod-price">{{ $product->price }}</span>
                                                            <div class="prod-images">
                                                                @foreach($product->images as $img)
                                                                    <img src="{{ asset('storage/' . $img->image) }}" data-id="{{ $img->id }}">
                                                                @endforeach
                                                            </div>
                                                        </div>

                                                </td>
                                                <td>{{ $product->price }}</td>
                                                <td>

                                                     @if ($product->product_qty <= 3)
                                                     <h4> <span class="badge text-bg-danger">{{$product->product_qty }}</span></h4>

                                                    @else
                                                        <h4> <span class="badge text-bg-secondary">{{$product->product_qty }}</span></h4>
                                                    @endif
                                                </td>
                                                <td>

                                                    <button class="btn btn-sm btn-primary btn-detail" data-id="{{ $product->id }}">
                                                        Details
                                                    </button>

                                                    <a href="{{ route('product.edit', $product->id) }}" class="btn btn-info btn-sm"> Edit</a>

                                                    <a href="{{ route('product.delete', $product->id) }}" id="delete" class="btn btn-danger btn-sm"> Delete</a>

                                                </td>
                                                @endforeach
                                            </tr>

                                    </tbody>



                                </table>


                                                                <!-- Modal -->
                                <div class="modal fade" id="detailModal" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">

                                    <div class="modal-header">
                                        <h5 class="modal-title" id="modalProductName">Product Details</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>

                                    <div class="modal-body">
                                        <p><strong>Description:</strong> <span id="modalProductDesc"></span></p>
                                        <p><strong>Price:</strong> $<span id="modalProductPrice"></span></p>

                                        <!-- Carousel -->
                                        <div id="carouselImages" class="carousel slide" data-bs-ride="carousel">
                                        <div class="carousel-inner"></div>

                                        <!-- Prev button -->
                                        <button class="carousel-control-prev" type="button" data-bs-target="#carouselImages" data-bs-slide="prev">
                                        <span class="carousel-control-prev-icon bg-primary rounded p-3"></span>
                                        </button>

                                        <!-- Next button -->
                                        <button  class="carousel-control-next" type="button" data-bs-target="#carouselImages" data-bs-slide="next">
                                        <span class="carousel-control-next-icon bg-primary rounded p-3"></span>
                                        </button>

                                        </div>
                                    </div>

                                    </div>
                                </div>
                                </div>


                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>



    <script>
        document.querySelectorAll('.btn-detail').forEach(btn => {
            btn.addEventListener('click', function() {
                let id = this.dataset.id;

                // get hidden product data
                let container = document.getElementById(`product-data-${id}`);
                let name = container.querySelector('.prod-name').textContent;
                let desc = container.querySelector('.prod-desc').textContent;
                let price = container.querySelector('.prod-price').textContent;
                let images = container.querySelectorAll('.prod-images img');

                // fill modal text
                document.getElementById('modalProductName').textContent = name;
                document.getElementById('modalProductDesc').textContent = desc;
                document.getElementById('modalProductPrice').textContent = price;

                // fill carousel
                let carouselInner = document.querySelector('#carouselImages .carousel-inner');
                carouselInner.innerHTML = '';

                images.forEach((img, index) => {
                    let activeClass = index === 0 ? 'active' : '';
                    let wrapper = document.createElement('div');
                    wrapper.className = `carousel-item ${activeClass}`;
                    wrapper.innerHTML = `
                        <img src="${img.src}" class="d-block mx-auto rounded" style="height:250px; width:auto;">

                        <div class="carousel-caption">
                            <form method="POST" action="/products/${id}/images/${img.dataset.id}"
                              class="delete-form">
                                @csrf
                                @method('DELETE')
                                <button " class="btn btn-danger btn-sm">Delete</button>
                            </form>
                        </div>
                    `;
                    carouselInner.appendChild(wrapper);
                });

                // show modal
                let modal = new bootstrap.Modal(document.getElementById('detailModal'));
                modal.show();
            });
        });





        </script>
        <script>

document.querySelectorAll('.delete-form').forEach(form=>{
    form.addEventListener('submit',function(e){
        e.preventDefault();
            Swal.fire({
                    title: 'Are you sure?',
                    text: "Delete This image?",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, delete it!'
                  }).then((result) => {
                    if (result.isConfirmed) {

                      Swal.fire(
                        'Deleted!',
                        'Your file has been deleted.',
                        'success'
                      )
                      form.submit()
                    }
        });
    });
});


        </script>

@endsection
