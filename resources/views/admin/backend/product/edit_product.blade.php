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
                                <h4 class="card-title">Edit Product
                                    <a href="{{ route('product.index') }}" class="btn btn-primary btn-sm float-end">Back</a>
                                </h4>
                            </div>

                            <div class="card-body">
                                <form action="{{ route('product.update', $product->id) }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    @method('PUT')


                                    <div class="row">
                                        <div class="col-md-6">
                                            <label for="name" class="form-label">Product Name:</label>
                                            <input type="text" value="{{ old('name') ?? $product->name }}" class="form-control" id="name" name="name" >
                                            <strong class="text-danger ">{{ $errors->first('name') }}</strong>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="code" class="form-label">Code:<span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" id="code" name="code" value="{{ old('code') ?? $product->code }}" required>
                                            <strong class="text-danger ">{{ $errors->first('code') }}</strong>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <label for="name" class="form-label">Category:</label>
                                            <select name="category_id" id="category_id" class="form-control form-select">

                                                <option value="">Select Category</option>
                                                @foreach ($categories as $category)
                                                <option value="{{ $category->id }}" {{ (old('category_id') ?? $product->category_id) == $category->id ? 'selected' : '' }}>{{ $category->category_name }}</option>
                                                @endforeach
                                            </select>
                                            <strong class="text-danger ">{{ $errors->first('category_id') }}</strong>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="name" class="form-label">Brand:</label>
                                            <select name="brand_id" id="category_id" class="form-control form-select">
                                                <option value="">--Select brand--</option>
                                                @foreach ($brands as $brand)
                                                <option value="{{ $brand->id }}" {{ (old('brand_id') ?? $product->brand_id) == $brand->id ? 'selected' : '' }}>{{ $brand->name }}</option>
                                                @endforeach
                                            </select>
                                            <strong class="text-danger ">{{ $errors->first('brand_id') }}</strong>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <label for="price" class="form-label">Price</label>
                                            <input type="text" value="{{ old('price') ?? $product->price }}" class="form-control" id="price" name="price" required>
                                            <strong class="text-danger ">{{ $errors->first('price') }}</strong>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="stock_alert" class="form-label">Stock Alert</label>
                                            <input type="number" value="{{ old('stock_alert') ?? $product->stock_alert }}" class="form-control" id="stock_alert" name="stock_alert" required>
                                            <strong class="text-danger ">{{ $errors->first('stock_alert') }}</strong>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <label for="multiImg" class="form-label">Image</label>
                                            <input name="images[]" accept=".png, .jpg, .jpeg"  type="file" id="multiImg" class="upload-input-file form-control" multiple >
                                            <strong class="text-danger ">{{ $errors->first('images') }}</strong>

                                                    <div class="row my-1" id="preview_img"></div>

                                        </div>
                                        <div class="col-md-6">
                                            <label for="note" class="form-label">Note</label>
                                            <input type="text" value="{{ old('note') ?? $product->note }}" class="form-control" id="note" name="note" required>
                                            <strong class="text-danger ">{{ $errors->first('note') }}</strong>
                                        </div>
                                    </div>
                                    <div class="col-md-12 my-3">
                                        <h4 class="text-center">Add Stock : </h4>
                                        </div>

                                        <div class="row">
                                        <div class="col-md-6">
                                             <label for="name" class="form-label">WareHouse:</label>
                                            <select name="warehouse_id" id="category_id" class="form-control form-select">
                                                <option value="">--Select warehouse--</option>
                                                @foreach ($warehouses as $warehouse)
                                                <option value="{{ $warehouse->id }}" {{ (old('warehouse_id') ?? $product->warehouse_id) == $warehouse->id ? 'selected' : '' }}>{{ $warehouse->name }}</option>
                                                @endforeach
                                            </select>
                                            <strong class="text-danger ">{{ $errors->first('warehouse_id') }}</strong>
                                        </div>
                                        <div class="col-md-6">
                                             <label for="name" class="form-label">Supplier:</label>
                                            <select name="supplier_id" id="category_id" class="form-control form-select">
                                                <option value="">--Select supplier--</option>
                                                @foreach ($suppliers as $supplier)
                                                <option value="{{ $supplier->id }}" {{ (old('supplier_id') ?? $product->supplier_id) == $supplier->id ? 'selected' : '' }}>{{ $supplier->name }}</option>
                                                @endforeach
                                            </select>
                                            <strong class="text-danger ">{{ $errors->first('supplier_id') }}</strong>
                                        </div>
                                    </div>
                                    <div class="row">

                                        <div class="col-md-6">
                                            <label for="product_qty" class="form-label">Quantity</label>
                                            <input type="text" value="{{ old('product_qty') ?? $product->product_qty }}" class="form-control" id="product_qty" name="product_qty" required>
                                            <strong class="text-danger ">{{ $errors->first('product_qty') }}</strong>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="status" class="form-label">Status</label>
                                            <select name="status" id="status" class="form-control form-select">
                                                <option selected="">--Select Status--</option>
                                                <option value="Received">Received</option>
                                                <option value="Pending">Pending</option>
                                            </select>
                                            <strong class="text-danger ">{{ $errors->first('status') }}</strong>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="d-flex mt-5 justify-content-start">
                                            <button class="btn btn-primary me-3" type="submit">Save</button>
                                            <a class="btn btn-secondary" href="{{ route('product.index') }}">Cancel</a>
                                        </div>



                                    </div>

                                </form>
                    </div>
                </div>
                </div>
            </div>
        </div>

    </div>

    <!-- JavaScript for Image Preview with Remove Button -->
<script>
    document.getElementById('multiImg').addEventListener('change', function(event) {
        const previewContainer = document.getElementById('preview_img');
        previewContainer.innerHTML = ''; // Clear previous previews

        const files = Array.from(event.target.files); // Convert FileList to Array
        const input = event.target;

        files.forEach((file, index) => {
            // Check if the file is an image
            if (file.type.match('image.*')) {
                const reader = new FileReader();

                reader.onload = function(e) {
                    // Create preview container
                    const col = document.createElement('div');
                    col.className = 'col-md-3 mb-3';

                    // Create image
                    const img = document.createElement('img');
                    img.src = e.target.result;
                    img.className = 'img-fluid rounded';
                    img.style.maxHeight = '150px';
                    img.alt = 'Image Preview';

                    // Create remove button
                    const removeBtn = document.createElement('button');
                    removeBtn.type = 'button';
                    removeBtn.className = 'btn btn-danger btn-sm position-absolute';
                    removeBtn.style.top = '10px';
                    removeBtn.style.right = '10px';
                    removeBtn.innerHTML = '&times;'; // Cross icon
                    removeBtn.title = 'Remove Image';

                    // Remove button functionality
                    removeBtn.addEventListener('click', function() {
                        col.remove(); // Remove the image preview
                        // Update the file input by creating a new FileList
                        const newFiles = files.filter((_, i) => i !== index);
                        const dataTransfer = new DataTransfer();
                        newFiles.forEach(f => dataTransfer.items.add(f));
                        input.files = dataTransfer.files;
                    });

                    // Create wrapper for positioning
                    const wrapper = document.createElement('div');
                    wrapper.style.position = 'relative';
                    wrapper.appendChild(img);
                    wrapper.appendChild(removeBtn);

                    col.appendChild(wrapper);
                    previewContainer.appendChild(col);
                };

                reader.readAsDataURL(file);
            }
        });
    });
</script>
@endsection
