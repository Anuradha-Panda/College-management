<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AreaManagment;
use App\Models\RackManagment;
use Illuminate\Http\Request;

class RackManagmentController extends Controller
{

    public function index()
    {
        $areadetails = AreaManagment::all();
        $rackdetails = RackManagment::all();
        return view('admin.rack-managment.index', compact('areadetails', 'rackdetails'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'area' => 'required',
            'rack' => 'required',
            'des' => 'required',
        ]);
        $data = [
            'area' => $request->area,
            'rack' => $request->rack,
            'des' => $request->des,
        ];

        RackManagment::create($data);

        return redirect()->route('rack-managment.index')
            ->with('success', 'Course created successfully.');
    }
    public function edit(RackManagment $rack_managment)
    {
        $areadetails = AreaManagment::all();
        $rackdetails = RackManagment::latest()->get();
        return view('admin.rack-managment.index', compact('rack_managment', 'areadetails', 'rackdetails'));
    }
     public function update(Request $request, RackManagment $rack_managment )
    {
        $request->validate([
            'area' => 'required',
            'rack' => 'required',
            'des' => 'required',
        ]);
        $data = [
            'area' => $request->area,
            'rack' => $request->rack,
            'des' => $request->des,
        ];

        $rack_managment->update($data);

        return redirect()->route('rack-managment.index')
            ->with('success', 'Course created successfully.');
    }
     public function destroy(RackManagment $rack_managment)
    {
        $rack_managment->delete();
        return redirect()->route('rack-managment.index')
            ->with('success', 'Course created successfully.');
    }
}
