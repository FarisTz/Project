<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WareHouse;
use Illuminate\Http\Request;

class WareHouseController extends Controller
{
    //
    public function index(){

        $warehouses = WareHouse::all();

        return  view('admin.backend.warehouse.all_warehouse',compact('warehouses'));


    }

    //
    public function create(){


        return view('admin.backend.warehouse.add_warehouse') ;
    }

    //
    public function store(Request $request){

        $WareHouse = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:15',
            'email' => 'string|email|max:255',
            'address' => 'nullable|string|max:255',
        ]);
        WareHouse::create($WareHouse);
        $notification = array(
            'message' => 'WareHouse added Successfully',
            'alert-type' => 'success'
        );

        return redirect()-> route('warehouse.index')->with($notification) ;
    }

    //
    public function edit($id){
        $warehouse = WareHouse::find($id);
        return view('admin.backend.warehouse.edit_warehouse',compact('warehouse')) ;
    }

    //
    public function update(Request $request,$id){

        $warehouse = WareHouse::find($id);
        $WareHouse = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:15',
            'email' => 'string|email|max:255',
            'address' => 'nullable|string|max:255',
        ]);
       $warehouse->update($WareHouse);
        $notification = array(
            'message' => 'WareHouse updated Successfully',
            'alert-type' => 'success'
        );

        return redirect()-> route('warehouse.index')->with($notification) ;
    }

    //
    public function delete($id){
        $warehouse = WareHouse::find($id);
        $warehouse->delete();



        return redirect()-> route('warehouse.index');


}
}
