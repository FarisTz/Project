<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Support\Facades\Storage;
use App\Models\Brand;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class BrandController extends Controller
{
    //AllBrand
    public function index(){
        $brands = Brand::all();

        return view('admin.backend.brand.all_brand', compact('brands'));
    }

    //Show adding brand form
    public function create()
    {
        return view('admin.backend.brand.add_brand');
    }

    //store
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:brands,name',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ],[
            'name.unique' => 'Brand already exists',
        ]);



        $exist = Brand::where('name',$request->name)->exists();

        if($exist){


            $notification = array(
                'message' => 'Brand alreaddy exist',
                'alert-type' => 'error'
            );


            return back()->with($notification);
        }else{

            if ($request->hasFile('image')) {
           // Store file in storage/app/public/photos
            $path = $request->file('image')->store('Brands', 'public');

            // Save path in DB (example for authenticated user)
            Brand::create([
                'name' => $request->name,
                'image' => $path,
            ]);

            $notification = array(
                'message' => 'Brand added successfully',
                'alert-type' => 'success'
            );

            return redirect()->route('brands.index')->with($notification);
        }



        }






    }


    //Update brand
    public function edit($id)
    {
        $brand = Brand::findOrFail($id);
        return view('admin.backend.brand.edit_brand', compact('brand'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $brand = Brand::findOrFail($id);
        $brand->name = $request->name;

        if ($request->hasFile('image')) {
            //Delete old image on storage and
            if ($brand->image) {
                Storage::disk('public')->delete($brand->image);
            }
            // Store file in storage/app/public/photos
            $path = $request->file('image')->store('Brands', 'public');
            $brand->image = $path;
        }

        $brand->save();
        $notification = array(
            'message' => 'Brand updated successfully',
            'alert-type' => 'success'
        );

        return redirect()->route('brands.index')->with($notification);
    }

    //destroy
    public function delete($id)
    {
        $brand = Brand::findOrFail($id);

        if ($brand->image) {
                Storage::disk('public')->delete($brand->image);
            }
        $brand->delete();

        return redirect()->route('brands.index');
    }


}
