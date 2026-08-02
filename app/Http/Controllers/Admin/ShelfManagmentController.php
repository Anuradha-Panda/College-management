<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AreaManagment;
use App\Models\RackManagment;
use App\Models\ShelfManagment;
use Illuminate\Http\Request;

class ShelfManagmentController extends Controller
{

    public function index()
    {
        $areadetails = AreaManagment::with('shelves')->get();
        $rackdetails = RackManagment::with('shelves')->get();
        $allshelf = ShelfManagment::with('rackDetail')->get();

        return view(
            'admin.shelf-managment.index',
            compact('areadetails', 'rackdetails', 'allshelf')
        );
    }


    public function store(Request $request)
    {
        $request->validate([
            'area' => 'required',
            'rack' => 'required',
            'des' => 'required',
            'shelf' => 'required',
        ]);
        $data = [
            'area' => $request->area,
            'rack' => $request->rack,
            'des' => $request->des,
            'shelf' => $request->shelf,
        ];

        ShelfManagment::create($data);

        return redirect()->route('shelf-managment.index')
            ->with('success', ' created successfully.');
    }
    public function edit(ShelfManagment $shelf_managment)
    {
        $areadetails = AreaManagment::all();
        $rackdetails = RackManagment::latest()->get();
        $allshelf = ShelfManagment::all();
        return view('admin.shelf-managment.index', compact('shelf_managment', 'areadetails', 'rackdetails', 'allshelf'));
    }

    public function update(Request $request, ShelfManagment $shelf_managment)
    {
        $request->validate([
            'area' => 'required',
            'rack' => 'required',
            'des' => 'required',
            'shelf' => 'required',
        ]);
        $data = [
            'area' => $request->area,
            'rack' => $request->rack,
            'des' => $request->des,
            'shelf' => $request->shelf,
        ];

        $shelf_managment->update($data);

        return redirect()->route('shelf-managment.index')
            ->with('success', ' created successfully.');
    }
    public function destroy(ShelfManagment $shelf_managment)
    {
        $shelf_managment->delete();
        return redirect()->route('shelf-managment.index')
            ->with('success', 'Course created successfully.');
    }
}
