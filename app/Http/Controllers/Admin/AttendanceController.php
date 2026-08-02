<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\EmployeeAttendance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AttendanceController extends Controller
{

    public function create()
    {
        $employees = DB::table('employees_master')->get();
        $employeesDatas = collect([]);
        return view('admin.attendance.create', compact('employees', 'employeesDatas'));
    }

    public function index(Request $request)
    {
        $employees = DB::table('employees_master')->get();
        $request_employee = $request->employee_id;
        $employeesDatas = Employee::where('user_type',  $request_employee)->get();

        return view('admin.attendance.create', compact('employees', 'employeesDatas', 'request_employee'));
    }

    public function store(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'attendance' => 'required',
        ]);

        foreach($request->attendance as $employee_id => $EmployeeAtendance){
            // dd($EmployeeAtendance);
            EmployeeAttendance::Create(
                [
                    'user_type' => $request->user_type,
                    'employee_id' => $employee_id,
                    'status' => $EmployeeAtendance,
                ]
            );
        }
        return redirect()->route('attendance.create');

    }
}
