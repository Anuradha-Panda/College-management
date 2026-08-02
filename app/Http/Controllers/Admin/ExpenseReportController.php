<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\VechileModel;
use App\Models\VehicleExpense;
use Illuminate\Http\Request;

class ExpenseReportController extends Controller
{

    public function index(Request $request)
    {
        $vehicles = VechileModel::all();
        $filter = VehicleExpense::query();
        $startDate = '';
        $endDate = '';
        $vehicle_number = '';


        if ($request->filled('start_filter_date') && $request->filled('end_filter_date')) {
            $startDate = $request->input('start_filter_date');
            $endDate = $request->input('end_filter_date');
            $filter->whereBetween('date', [$startDate, $endDate]);
        }
        if ($request->filled('vehicle_number')) {
            $vehicle_number = $request->input('vehicle_number');
            $filter->where('vehicle_number', $vehicle_number);
        }

        $expenses = $filter->get();



        if ($request->filled('start_filter_date') && $request->filled('end_filter_date')) {
            $filter->sum('expense_amount');
        }

        $filter_expense = $filter->sum('expense_amount');

        return view('admin.expenses-report.index', compact('expenses', 'filter_expense', 'startDate', 'endDate', 'vehicles', 'vehicle_number'));
    }

    public function edit(VehicleExpense $expenses_report)
    {
        $vehicles = VechileModel::all();
        return view('admin.expenses-report.edit', compact('expenses_report', 'vehicles'));
    }


    public function update(Request $request, VehicleExpense $expenses_report)
    {
        $request->validate([
            'vehicle_number' => 'required',
            'expense_amount' => 'required',
            'expense_reason' => 'required',
            'date' => 'required',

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
        $expenses_report->update($data);

        return redirect()->route('expenses-report.index');
    }

    public function destroy(VehicleExpense $expenses_report)
    {
        $expenses_report->delete();
        return redirect()->route('expenses-report.index');
    }
}
