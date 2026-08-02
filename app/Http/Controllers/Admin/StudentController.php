<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use App\Models\Branch;
use App\Models\BtechFeeStructure;
use App\Models\Course;
use App\Models\DiplomaRegularFee;
use App\Models\MBAFee;
use App\Models\PlusTwoFee;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StudentController extends Controller
{

    public function index()
    {
        $students = Student::all();
        return view('admin.students.index', compact('students'));
    }
    public function create(Request $request)
    {
        $academic_years = AcademicYear::all();
        $courses = Course::all();
        $branches = Branch::all();

        return view('admin.students.create', compact('courses', 'academic_years', 'branches'));
    }

    public function show($id)
    {
        $student_detail = Student::with('branches', 'courses', 'academic')->find($id);
        // dd($student_detail);
        return view('admin.students.show', compact('student_detail'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'roll_no' => 'required',
            'name' => 'required',
            'mobile' => 'required',
            'email' => 'required',
            'category' => 'required',
            'course_id' => 'required',
            'branch' => 'nullable',
            'academin_year' => 'required',
            'image' => 'required',
            'certificate_10th' => 'required',
            'certificate_12th' => 'nullable',
            'graduation_certificate' => 'nullable',
            'mark_10th' => 'required',
            'mark_12th' => 'required',
        ]);
        $data = [
            'roll_no' => $request->roll_no,
            'name' => $request->name,
            'mobile' => $request->mobile,
            'email' => $request->email,
            'category' => $request->category,
            'course_id' => $request->course_id,
            'branch' => $request->branch,
            'academin_year' => $request->academin_year,
            'mark_10th' => $request->mark_10th,
            'mark_12th' => $request->mark_12th,
            'mark_graduation' => $request->mark_graduation,
            'course_type' => $request->course_type,
        ];

        $data['total_fee'] = $request->total_fee;

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('student_photo/photos', 'public');
        }
        if ($request->hasFile('certificate_10th')) {
            $data['certificate_10th'] = $request->file('certificate_10th')->store('student_photo/photos', 'public');
        }
        if ($request->hasFile('certificate_12th')) {
            $data['certificate_12th'] = $request->file('certificate_12th')->store('student_photo/photos', 'public');
        }
        if ($request->hasFile('graduation_certificate')) {
            $data['graduation_certificate'] = $request->file('graduation_certificate')->store('student_photo/photos', 'public');
        }
        Student::create($data);
        return redirect()->route('student.create');
    }

    public function edit($id)
    {
        $academic_years = AcademicYear::all();
        $courses = Course::all();
        $branches = Branch::all();
        $students = Student::all();
        $student = Student::find($id);
        return view('admin.students.edit', compact('student', 'students', 'courses', 'academic_years', 'branches'));
    }

    public function destroy($id)
    {
        $student = Student::find($id);
        return view('admin.students.index', compact('student'));
    }

    public function update(Request $request, $id)
    {
        $student = Student::find($id);
        $request->validate([
            'roll_no' => 'required',
            'name' => 'required',
            'mobile' => 'required',
            'email' => 'required',
            // 'category' => 'required',
            // 'course_id' => 'required',
            // 'branch' => 'nullable',
            'academin_year' => 'required',
            // 'image' => 'required',
            // 'certificate_10th' => 'required',
            'certificate_12th' => 'nullable',
            'graduation_certificate' => 'nullable',
            'mark_10th' => 'required',
            'mark_12th' => 'required',
        ]);
        $data = [
            'roll_no' => $request->roll_no,
            'name' => $request->name,
            'mobile' => $request->mobile,
            'email' => $request->email,
            'category' => $request->category,
            'course_id' => $request->course_id,
            'branch' => $request->branch,
            'academin_year' => $request->academin_year,
            'mark_10th' => $request->mark_10th,
            'mark_12th' => $request->mark_12th,
            'mark_graduation' => $request->mark_graduation,
            'course_type' => $request->course_type,
            'total_fe'=> $request->total_fee,
        ];

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('student_photo/photos', 'public');
        }
        if ($request->hasFile('certificate_10th')) {
            $data['certificate_10th'] = $request->file('certificate_10th')->store('certificate_10th/photos', 'public');
        }
        if ($request->hasFile('certificate_12th')) {
            $data['certificate_12th'] = $request->file('certificate_12th')->store('certificate_12th/photos', 'public');
        }
        if ($request->hasFile('graduation_certificate')) {
            $data['graduation_certificate'] = $request->file('graduation_certificate')->store('graduation_certificate/photos', 'public');
        }
        $student->update($data);
        return redirect()->route('student.index');
    }



    public function getMbaTotalFee($course_id)
    {
        

        $mbaFee = MBAFee::where('course_id', $course_id)->first();

       
        $totalFee =
            ($mbaFee->id_card ?? 0) +
            ($mbaFee->anual_fee ?? 0) +
            ($mbaFee->exam_fee ?? 0) +
            ($mbaFee->form_fill_up_fee ?? 0) +
            ($mbaFee->re_admission_fee ?? 0) +
            ($mbaFee->certificate_fee ?? 0) +
            ($mbaFee->back_paper_fee ?? 0) +
            ($mbaFee->is_paper_wise ?? 0) +
            ($mbaFee->hostel_fee_sc_st ?? 0);
        ($mbaFee->hostel_fee_other ?? 0);

        return response()->json([
            'total_fee' => $totalFee
        ]);
    }

    public function getPlustwoTotalFee($course_id)
    {
        
        $plusTwoFee = PlusTwoFee::where('course_id', $course_id)->first();
       
        $totalFee =
            ($plusTwoFee->id_card ?? 0) +
            ($plusTwoFee->anual_fee ?? 0) +
            ($plusTwoFee->exam_fee ?? 0) +
            ($plusTwoFee->certificate_fee ?? 0) +
            ($plusTwoFee->form_fill_up_fee ?? 0) +
            ($plusTwoFee->re_admission_fee ?? 0) +
            ($plusTwoFee->hostel_fee ?? 0);
        return response()->json([
            'total_fee' => $totalFee
        ]);
    }
    public function getBtechRegularTotalFee($course_id)
    {
       
        $btechRegularFee = BtechFeeStructure::where('course_id', $course_id)->first();
       
        $totalFee =
            ($btechRegularFee->id_card ?? 0) +
            ($btechRegularFee->anual_fee ?? 0) +
            ($btechRegularFee->exam_fee ?? 0) +
            ($btechRegularFee->certificate_fee ?? 0) +
            ($btechRegularFee->form_fill_up_fee ?? 0) +
            ($btechRegularFee->re_admission_fee ?? 0) +
            ($btechRegularFee->hostel_fee ?? 0);

        return response()->json([
            'total_fee' => $totalFee
        ]);
    }
    public function getDiplomaRegularTotalFee($course_id)
    {
       
        $diplomaRegularFee = DiplomaRegularFee::where('course_id', $course_id)->first();
        
        $totalFee =
            ($diplomaRegularFee->id_card ?? 0) +
            ($diplomaRegularFee->anual_fee ?? 0) +
            ($diplomaRegularFee->exam_fee ?? 0) +
            ($diplomaRegularFee->certificate_fee ?? 0) +
            ($diplomaRegularFee->form_fill_up_fee ?? 0) +
            ($diplomaRegularFee->re_admission_fee ?? 0) +
            ($diplomaRegularFee->hostel_fee ?? 0);
            
        return response()->json([
            'total_fee' => $totalFee
        ]);
    }
}
