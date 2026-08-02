<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AreaManagment;
use Illuminate\Http\Request;

class AreaManagmentController extends Controller
{

    public function index()
    {
        $areadetails = AreaManagment::all();
        return view('admin.area-managment.index', compact('areadetails'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'library_area' => 'required',
            'area_des' => 'required',
        ]);
        $data = [
            'library_area' => $request->library_area,
            'area_des' => $request->area_des,
        ];

        AreaManagment::create($data);

        return redirect()->route('area-managment.index')
            ->with('success', 'Course created successfully.');
    }

    public function edit(AreaManagment $area_managment)
    {
        $areadetails = AreaManagment::all();
        $area = AreaManagment::latest()->get();
        return view('admin.area-managment.index', compact('area_managment', 'area', 'areadetails'));
    }

    public function update(Request $request, AreaManagment $area_managment)
    {
        $request->validate([
            'library_area' => 'required',
            'area_des' => 'required',
        ]);
        $data = [
            'library_area' => $request->library_area,
            'area_des' => $request->area_des,
        ];

        $area_managment->update($data);

        return redirect()->route('area-managment.index')
            ->with('success', 'Course created successfully.');
    }

    public function destroy(AreaManagment $area_managment)
    {
        $area_managment->delete();
        return redirect()->route('area-managment.index')
            ->with('success', 'Course created successfully.');
    }
}
