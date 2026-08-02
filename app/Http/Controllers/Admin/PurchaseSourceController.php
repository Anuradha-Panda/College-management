<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PurchaseSource;
use Illuminate\Http\Request;

class PurchaseSourceController extends Controller
{

    public function index()
    {
        $sourcedetails = PurchaseSource::all();
        return view('admin.purchase-source.index', compact('sourcedetails'));
    }
    public function store(Request $request)
    {
        $request->validate([
            'source_name' => 'required',
            'source_des' => 'required',
        ]);
        $data = [
            'source_name' => $request->source_name,
            'source_des' => $request->source_des,
        ];

        PurchaseSource::create($data);

        return redirect()->route('purchase-source.index')
            ->with('success', 'Course created successfully.');
    }

    public function edit(PurchaseSource $purchase_source)
    {
        $sourcedetails = PurchaseSource::all();
        return view('admin.purchase-source.index', compact('purchase_source', 'sourcedetails'));
    }

    public function update(Request $request, PurchaseSource $purchase_source)
    {
        $request->validate([
            'source_name' => 'required',
            'source_des' => 'required',
        ]);
        $data = [
            'source_name' => $request->source_name,
            'source_des' => $request->source_des,
        ];

        $purchase_source->update($data);

        return redirect()->route('purchase-source.index')
            ->with('success', ' created successfully.');
    }

    public function destroy(PurchaseSource $purchase_source)
    {
        $purchase_source->delete();
        return redirect()->route('purchase-source.index')
            ->with('success', ' deleted successfully.');
    }
}
