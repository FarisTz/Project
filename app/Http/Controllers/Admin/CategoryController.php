<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProductCategory;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    //
    public function index( ){

        $categories = ProductCategory::latest()->get();
        return view('admin.backend.category.all_category',compact('categories'));

    }
    public function create( ){

        return view('admin.backend.category.add_category');

    }
    public function edit($id){
        $category = ProductCategory::findOrFail($id);
        return view('admin.backend.category.edit_category',compact('category'));

    }
    public function store( Request $request){


       $request->validate([
            'category_name'=>'required|string|unique:product_categories,category_name,',

       ] ,[
        'category_name.unique'=>'Category already exists'
       ]
    );


         ProductCategory::create([
            'category_name'=> $request->category_name,
            'category_slug' =>strtolower( str_replace(' ','-',$request->category_name) ),
         ] );
         $notification = array(
            'message'=>'Category added successfully',
            'alert-type'=>'success'
         );
        return redirect()->route('categories.index')->with($notification);

    }
     public function update( Request $request ,$id){


       $request->validate([
            'category_name'=>'required|string|unique:product_categories,category_name,',

       ] ,[
        'category_name.unique'=>'Category already exists'
       ]
    );

        $category = ProductCategory::findOrFail($id);

         $category->update([
            'category_name'=> $request->category_name,
            'category_slug' =>strtolower( str_replace(' ','-',$request->category_name) ),

         ]);
         $notification = array(
            'message'=>'Category update successfully',
            'alert-type'=>'success'
         );
        return redirect()->route('categories.index')->with($notification);

    }
    public function destroy($id){
         $category = ProductCategory::findOrFail($id);

         $category->delete();

         $notification = array(
            'message'=>'Category deleted successfully',
            'alert-type'=>'success'
         );
        return redirect()->route('categories.index')->with($notification);

    }


}
