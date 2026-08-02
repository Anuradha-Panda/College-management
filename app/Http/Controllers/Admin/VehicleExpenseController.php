<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\VechileModel;
use App\Models\VehicleExpense;
use Illuminate\Http\Request;

class VehicleExpenseController extends Controller
{

    public function index()
    {
        $vehicles = VechileModel::all();
        return view('admin.vehicle_expenses.index', compact('vehicles'));
    }
    public function store(Request $request)
    {
        $request->validate([
            'vehicle_number' => 'required',
            'expense_amount' => 'required',
            'expense_reason' => 'required',
            'date' => 'required',
            'photo' => 'required',
        ]);


        $data = [
            'vehicle_number' => $request->vehicle_number,
            'expense_amount' => $request->expense_amount,
            'expense_reason' => $request->expense_reason,
            'date' => $request->date,
        ];
        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('vehicle_expense/photo', 'public');
        }
        // dd($data);
        VehicleExpense::create($data);
        return redirect()->route('vehicle-expenses.index');
    }
}
