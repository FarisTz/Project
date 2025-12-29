<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\ProductImage;
use App\Models\Supplier;
use App\Models\WareHouse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;


class ProductController extends Controller
{
    //
    public function index(){

        $products = Product::all();

        return  view('admin.backend.product.all_product',compact('products'));


    }

    //
    public function create(){

         $categories = ProductCategory::all();
        $brands = Brand::all();
        $warehouses = WareHouse::all();
        $suppliers = Supplier::all();


        return  view('admin.backend.product.add_product',compact('categories','brands','warehouses','suppliers')) ;
    }

    //
    public function store(Request $request){

       $request->validate(
            [
                'name' => 'required',
                'code' =>'required',
                'category_id' =>'required',
                'price' =>'required',
                'images.*' =>'nullable|required',
                'note' =>'required',
                'stock_alert' =>'required',
                'brand_id' =>'required',
                'product_qty' =>'required',
                'supplier_id' =>'required',
                'status' =>'required',
                'warehouse_id' =>'required',

            ]
        );


         $product = Product::create([
                            'name' => $request->name,
                            'code' =>$request->code,
                            'category_id' =>$request->category_id,
                            'price' =>$request->price,

                            'note' =>$request->note,
                            'stock_alert' =>$request->stock_alert,
                            'brand_id' =>$request->brand_id,
                            'product_qty' =>$request->product_qty,
                            'supplier_id' =>$request->supplier_id,
                            'status' =>$request->status,
                            'warehouse_id' =>$request->warehouse_id,

                        ]
                    );

        $product_id = $product->id;



        // Multiple Image Upload
        if ($request->hasFile('images')) {
           foreach($request->file('images') as $img) {
           $manager = new ImageManager(new Driver());
           $name_gen = hexdec(uniqid()).'.'.$img->getClientOriginalExtension();
           $imgs = $manager->read($img);
            $imgs->resize(300,300)->save(public_path('storage/Product/'.$name_gen));
           $save_url = 'Product/'.$name_gen;

           ProductImage::create([
            'product_id' => $product_id,
            'image' => $save_url
           ]);
           }

        }

        $notification=array(
            'alert-type'=>'success',
            'message'=>'Product Added successfully'

        );

        return redirect()->route('product.index')->with($notification) ;
    }

    //
    public function edit($id){

        $brands     = Brand::all();
        $categories = ProductCategory::all();
        $suppliers  = Supplier::all();
        $warehouses = WareHouse::all();

        $product = Product::with('images')->with('categories')->with('brands')->with('suppliers')->with('warehouses')->find($id);
        return view('admin.backend.product.edit_product', compact('product','categories','brands','suppliers','warehouses'));
    }

    //
    public function update(Request $request, $id){

        $request->validate(
            [
                'name' => 'required',
                'code' =>'required',
                'category_id' =>'required',
                'price' =>'required',
                'images.*' =>'nullable|required',
                'note' =>'required',
                'stock_alert' =>'required',
                'brand_id' =>'required',
                'product_qty' =>'required',
                'supplier_id' =>'required',
                'status' =>'required',
                'warehouse_id' =>'required',

            ]
        );

        $product = Product::findOrFail($id);
        $product->name = $request->name;
        $product->code = $request->code;
        $product->category_id = $request->category_id;
        $product->price = $request->price;
        $product->note = $request->note;
        $product->stock_alert = $request->stock_alert;
        $product->brand_id = $request->brand_id;
        $product->product_qty = $request->product_qty;
        $product->supplier_id = $request->supplier_id;
        $product->save();


                //find images and delete
                $oldImages = ProductImage::where('product_id', $product->id)->get();
                foreach ($oldImages as $oldImage) {
                    if (Storage::disk('public')->exists($oldImage->image)) {
                        Storage::disk('public')->delete($oldImage->image);
                    }
                    $oldImage->delete();
                }

        // Multiple Image Upload
        if ($request->hasFile('images')) {
            foreach($request->file('images') as $img) {
                $manager = new ImageManager(new Driver());
                $name_gen = hexdec(uniqid()).'.'.$img->getClientOriginalExtension();
                $imgs = $manager->read($img);
                $imgs->resize(150,150)->save(public_path('storage/Product/'.$name_gen));
                $save_url = 'Product/'.$name_gen;


                // Store image record in the database
                ProductImage::create([
                    'product_id' => $product->id,
                    'image' => $save_url
                ]);
            }
        }

        $notification=array(
            'alert-type'=>'success',
            'message'=>'Product Updated successfully'

        );

        return redirect()->route('product.index')->with($notification) ;
    }

    //
    public function delete($id){

        Product::find($id)->delete();

        $notification=array(
            'alert-type'=>'success',
            'message'=>'Product deleted successfully'

        );

        return redirect()->route('product.index')->with($notification) ;
    }




    public function removeImage(Product $product, ProductImage $image)
    {
        // Make sure the image belongs to this product
        if ($image->product_id !== $product->id) {
            abort(403, 'Unauthorized action.');
        }

        // Delete file from storage
        if (Storage::disk('public')->exists($image->image)) {
            Storage::disk('public')->delete($image->image);
        }

        // Delete record from DB
        $image->delete();
        $notification = array(
            'alert-type' => 'success',
            'message' => 'Image removed successfully'
        );

        return back()->with($notification);
    }















}
