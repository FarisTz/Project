<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Customer;

class CustomerController extends Controller
{
    //
    public function index()
    {
        // Logic to display a list of customers
        $customers = Customer::all(); // Fetch customers from the database
        return view('admin.backend.customer.all_customer', compact('customers'));
    }

    public function create()
    {
        // Logic to show the form for creating a new customer
        return view('admin.backend.customer.add_customer');
    }


    public function store(Request $request)
    {
        // Logic to store a new customer
        // Validate and save the customer data
        $customer = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:15',
            'email' => 'nullable|string|email|max:255',
            'address' => 'nullable|string|max:255',
        ]);
        Customer::create($customer);
        $notification = array(
            'message' => 'Customer Added Successfully',
            'alert-type' => 'success'
        );
        return redirect()->route('customers.index')->with($notification);
    }

    public function edit($id)
    {
        // Logic to show the form for editing a customer
        $customer = Customer::findOrFail($id); // Fetch the customer by ID
        return view('admin.backend.customer.edit_customer', compact('customer'));
    }

    public function update(Request $request, $id)
    {
        // Logic to update a customer
        // Validate and update the customer data
        $customerData = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:15',
            'email' => 'string|email|max:255',
            'address' => 'nullable|string|max:255',
        ]);
        Customer::where('id', $id)->update($customerData);
        $notification = array(
            'message' => 'Customer Updated Successfully',
            'alert-type' => 'success'
        );
        return redirect()->route('customers.index')->with($notification);
    }

    public function delete($id)
    {
        // Logic to delete a customer
        $customer = Customer::findOrFail($id);
        $customer->delete();
        return redirect()->route('customers.index');
    }

}
