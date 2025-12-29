<?php

namespace App\Http\Controllers\Admin;

use App\Models\Unit;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class UnitController extends Controller
{
    //
    public function index()
    {
        $units = Unit::latest()->get();
        return view('admin.backend.unit.all_unit', compact('units'));
    }
    public function create()
    {
        return view('admin.backend.unit.add_unit');
    }
    public function store(Request $request)
    {
        // Validate and store the unit data
        $request->validate([
            'name' => 'required|string|max:255|unique:units,name',
        ]);

        Unit::create($request->all());
        $notification = array(
            'message' => 'Unit created successfully.',
            'alert-type' => 'success'
        );
        return redirect()->route('units.index')->with($notification);
    }
    public function edit($id)
    {
        $unit = Unit::findOrFail($id);
        return view('admin.backend.unit.edit_unit', compact('unit'));
    }
    public function update(Request $request, $id)
    {
        // Validate and update the unit data
        $request->validate([
            'name' => 'required|string|max:255|unique:units,name,' . $id,
            'short_code' => 'required|string|max:10',
            'description' => 'nullable|string|max:255',
        ]);
        Unit::findOrFail($id)->update($request->all());
        $notification = array(
            'message' => 'Unit updated successfully.',
            'alert-type' => 'success'
        );
        return redirect()->route('units.index')->with($notification);
    }

    public function delete($id)
    {
        // Delete the unit
        Unit::findOrFail($id)->delete();

        return redirect()->route('units.index');
    }
}
