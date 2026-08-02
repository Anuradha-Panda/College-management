<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\EmployeeAttendance;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AttendanceReportController extends Controller
{
    public function index(Request $request)
    {
        $employeeTypes = DB::table('employees_master')->get();
        $employeeQuery = Employee::query();

        if ($request->employee_type) {
            $employeeQuery->where('user_type', $request->employee_type);
        }

        if ($request->employee_id) {
            $employeeQuery->where('id', $request->employee_id);
        }

        if ($request->from_date && $request->to_date) {

            $from = $request->from_date . " 00:00:00";
            $to   = $request->to_date . " 23:59:59";

            $employeeQuery->whereBetween('created_at', [$from, $to]);
        }

        $employees = $employeeQuery->get();
        return view('admin.attendance-report.index', compact(
            'employeeTypes',
            'employees'
        ));
    }

    public function getEmployeesByType(Request $request)
    {
        $employees = Employee::select('id', 'name')->where('user_type', $request->employee_type)->get();

        return response()->json($employees);
    }

    public function edit(EmployeeAttendance $report_attendance)
    {
        
    }
}
