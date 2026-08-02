<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DriverModel;
use App\Models\VechileModel;
use Illuminate\Http\Request;

class DriverController extends Controller
{

    public function index()
    {
        $vehicles = VechileModel::all();
        $all_drivers = DriverModel::orderBy('id', 'desc')->get();
        return view('admin.driver.create', compact('all_drivers', 'vehicles'));
    }

    public function store(Request $request)
    {
        $store_driver = new DriverModel();
        $store_driver->name = $request->name;
        $store_driver->phone = $request->phone;
        $store_driver->email = $request->email;
        $store_driver->address = $request->address;
        $store_driver->license_number = $request->license_number;
        $store_driver->license_expiry = $request->license_expiry;
        $store_driver->status = $request->status;
        if ($request->hasFile('photo')) {
            $photo = $request->file('photo');
            $photoName = time() . '.' . $photo->getClientOriginalName();
            $photo->move(public_path('photo'), $photoName);
            $store_driver->photo = $photoName;
        }
        $store_driver->save();

        return redirect()->route('driver.index');
    }

    public function edit($id)
    {
        $edit_driver = DriverModel::find($id);
        return view('admin.driver.edit', compact('edit_driver'));
    }

    public function update(Request $request, $id)
    {
        $update_driver = DriverModel::findOrFail($id);

        $update_driver->name = $request->name;
        $update_driver->phone = $request->phone;
        $update_driver->email = $request->email;
        $update_driver->address = $request->address;
        $update_driver->license_number = $request->license_number;
        $update_driver->license_expiry = $request->license_expiry;
        $update_driver->status = $request->status;
        if ($request->hasFile('photo')) {
            if ($update_driver->photo && file_exists(public_path('photo/' . $update_driver->photo))) {
                unlink(public_path('photo/' . $update_driver->photo));
            }
            $photo = $request->file('photo');
            $photoName = time() . '.' . $photo->getClientOriginalName();
            $photo->move(public_path('photo'), $photoName);
            $update_driver->photo = $photoName;
        }

        $update_driver->save();

        return redirect()->route('driver.index');
    }
    public function destroy($id)
    {
        $delete = DriverModel::find($id);
        if ($delete) {
            $delete->delete();
          
            return redirect()->back();
        }
      
        return redirect()->back();
    }
}
