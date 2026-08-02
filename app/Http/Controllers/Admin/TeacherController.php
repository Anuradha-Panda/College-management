<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use Illuminate\Http\Request;

class TeacherController extends Controller
{
    public function index()
    {
        $teachers = Employee::where('user_type', '1')->get();
        return view('admin.teacher.index', compact('teachers'));
    }

    public function create()
    {
        return view('admin.teacher.create');
    }
    public function store(Request $request)
    {
        $request->validate([
            'name'                 => 'required',
            'gender'               => 'required',
            'email'                => 'required',
            'phone'                => 'required',
            'altr_phone'           => 'required',
            'dob'                  => 'required',
            'address'              => 'required',
            'qualification'        => 'required',
            'experience'           => 'required',
            'joining_date'         => 'required',
            'photo'                => 'required',
            'adhaar_number'        => 'required',
            'adhaar_photo'         => 'required',
            'pan_number'           => 'required',
            'pan_photo'            => 'required',
            'status'               => 'required',
            'bput_faculty_id'      => 'required',
        ]);

        $randomNumber = mt_rand(1000, 9999);
        $uniqueId = 'ZEM-' . $randomNumber;

        $data = [
            'bput_faculty_id' => $request->bput_faculty_id,
            'employee_id' => $uniqueId,
            'name' =>   $request->name,
            'gender' => $request->gender,
            'email' => $request->email,
            'phone' => $request->phone,
            'altr_phone' => $request->altr_phone,
            'dob' => $request->dob,
            'address' => $request->address,
            'qualification' => $request->qualification,
            'experience' => $request->experience,
            'joining_date' => $request->joining_date,
            'adhaar_number' => $request->adhaar_number,
            'pan_number' => $request->pan_number,
            'status' => $request->status ?? 0,
            'user_type' => $request->user_type,
        ];

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('teachers/photos', 'public');
        }
        if ($request->hasFile('adhaar_photo')) {
            $data['adhaar_photo'] = $request->file('adhaar_photo')->store('teachers/adhaar', 'public');
        }
        if ($request->hasFile('pan_photo')) {
            $data['pan_photo'] = $request->file('pan_photo')->store('teachers/pan', 'public');
        }

        $teacher = Employee::create($data);



        return redirect()->route('teacher.create')->with('success', 'Teacher added successfully.');
    }

    public function edit(Employee $teacher)
    {
        // dd( $teacher);
        return view('admin.teacher.create', compact('teacher'));
    }

    public function update(Request $request, Employee $teacher)
    {
        $request->validate([
            'name'                 => 'required',
            'gender'               => 'required',
            'email'                => 'required',
            'phone'                => 'required',
            'altr_phone'                => 'required',
            'dob'                  => 'required',
            'address'              => 'required',
            'qualification'        => 'required',
            'experience'           => 'required',
            'joining_date'         => 'required',
            'adhaar_number'        => 'required',
            'pan_number'           => 'required',
            'status'               => 'required',
        ]);

        $randomNumber = mt_rand(1000, 9999);
        $uniqueId = 'ZEM-' . $randomNumber;

        $data = [
            'bput_faculty_id' => $request->bput_faculty_id,
            'employee_id' => $uniqueId,
            'name' =>   $request->name,
            'gender' => $request->gender,
            'email' => $request->email,
            'phone' => $request->phone,
            'altr_phone' => $request->altr_phone,
            'dob' => $request->dob,
            'address' => $request->address,
            'qualification' => $request->qualification,
            'experience' => $request->experience,
            'joining_date' => $request->joining_date,
            'adhaar_number' => $request->adhaar_number,
            'pan_number' => $request->pan_number,
            'status' => $request->status ?? 0,
            'user_type' => $request->user_type,
        ];


        $teacher->update($data);
        return redirect()->route('teacher.index')->with('success', 'Teacher added successfully.');
    }

    public function destroy(Employee $teacher)
    {
        $teacher->delete();
        return redirect()->route('teacher.index')->with('success', 'Teacher added successfully.');
    }

    public function teacher_details(Employee $teacher)
    {

        return view('admin.teacher.details', compact('teacher'));
    }
}
