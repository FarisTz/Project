<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    //
    public function index()
    {
        // Logic to display a list of suppliers
        $suppliers = Supplier::all(); // Fetch suppliers from the database
        return view('admin.backend.supplier.all_suppliers', compact('suppliers'));
    }

    public function create()
    {
        // Logic to show the form for creating a new supplier
        return view('admin.backend.supplier.add_supplier');
    }

    public function store(Request $request)
    {
        // Logic to store a new supplier
        // Validate and save the supplier data
        $supplier = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:15',
            'email' => 'nullable|string|email|max:255',
            'address' => 'nullable|string|max:255',
        ]);
        Supplier::create($supplier);
        $notification = array(
            'message' => 'Supplier Added Successfully',
            'alert-type' => 'success'
        );
        return redirect()->route('suppliers.index')->with($notification);
    }

    public function edit($id)
    {
        // Logic to show the form for editing a supplier
        $supplier = Supplier::findOrFail($id); // Fetch the supplier by ID
        return view('admin.backend.supplier.edit_supplier', compact('supplier'));
    }

    public function update(Request $request, $id)
    {
        // Logic to update a supplier
        // Validate and update the supplier data
        $supplierData = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:15',
            'email' => 'string|email|max:255',
            'address' => 'nullable|string|max:255',
        ]);
        Supplier::where('id', $id)->update($supplierData);
        $notification = array(
            'message' => 'Supplier Updated Successfully',
            'alert-type' => 'success'
        );
        return redirect()->route('suppliers.index')->with($notification);
    }

    public function delete($id)
    {
        // Logic to delete a supplier
        Supplier::where('id', $id)->delete();
        $notification = array(
            'message' => 'Supplier Deleted Successfully',
            'alert-type' => 'success'
        );
        return redirect()->route('suppliers.index')->with($notification);
    }
}
