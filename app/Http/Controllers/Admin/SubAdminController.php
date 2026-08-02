<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use Illuminate\Http\Request;

class SubAdminController extends Controller
{
   public function index()
    {
        $subAdmins = Employee::where('user_type', '3')->get();
        return view('admin.sub-admin.index', compact('subAdmins'));
    }

    public function create()
    {
        return view('admin.sub-admin.create');
    }
    public function store(Request $request)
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
            'photo'                => 'required',
            'adhaar_number'        => 'required',
            'adhaar_photo'         => 'required',
            'pan_number'           => 'required',
            'pan_photo'            => 'required',
            'status'               => 'required',
        ]);

        $randomNumber = mt_rand(1000, 9999);
        $uniqueId = 'ZEM-' . $randomNumber;

        $data = [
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
            $data['photo'] = $request->file('photo')->store('sub-admin/photos', 'public');
        }
        if ($request->hasFile('adhaar_photo')) {
            $data['adhaar_photo'] = $request->file('adhaar_photo')->store('sub-admin/adhaar', 'public');
        }
        if ($request->hasFile('pan_photo')) {
            $data['pan_photo'] = $request->file('pan_photo')->store('sub-admin/pan', 'public');
        }

        $sub_admin = Employee::create($data);



        return redirect()->route('sub-admin.index')->with('success', 'staff added successfully.');
    }

    public function edit(Employee $sub_admin)
    {
        return view('admin.sub-admin.create', compact('sub_admin'));
    }

    public function update(Request $request, Employee $sub_admin)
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


        $sub_admin->update($data);
        return redirect()->route('sub-admin.index')->with('success', 'sub-admin added successfully.');
    }

    public function destroy(Employee $sub_admin)
    {
        $sub_admin->delete();
        return redirect()->route('sub-admin.index')->with('success', 'sub-admin added successfully.');
    }
}
