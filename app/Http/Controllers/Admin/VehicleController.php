<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\VechileModel;
use Illuminate\Http\Request;

class VehicleController extends Controller
{

    public function index()
    {
        $allvehicles = VechileModel::orderBy('id', 'desc')->get();
        return view('admin.vehicle.index', compact('allvehicles'));
    }

    public function store(Request $request)
    {
        $store_bus = new VechileModel();

        $store_bus->vehicle_no = $request->vehicle_no;
        $store_bus->vehicle_sl_no = $request->vehicle_sl_no;
        $store_bus->total_seat = $request->total_seat;
        // dd($store_bus);
        $store_bus->save();
        // toastr('Bus added successfully.', 'success');
        return redirect()->back();
    }

    public function edit($id)
    {
        $allvehicles = VechileModel::orderBy('id', 'desc')->get();
        $editvechile = VechileModel::find($id);
        return view('admin.vehicle.edit', compact('editvechile', 'allvehicles'));
    }

    public function update(Request $request, $id)
    {
        $update_bus = VechileModel::findOrFail($id);

        $update_bus->vehicle_no = $request->vehicle_no;
        $update_bus->vehicle_sl_no = $request->vehicle_sl_no;
        $update_bus->total_seat = $request->total_seat;

        $update_bus->save();

        // toastr('Bus updated successfully.', 'success');
        return redirect()->route('vehicle.index');
    }


    public function destroy($id)
    {
        $delete = VechileModel::find($id);
        if ($delete) {
            $delete->delete();
        }
        return redirect()->back();
    }
}
