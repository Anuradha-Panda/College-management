<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\Course;
use App\Models\DiplomaLateralFee;
use App\Models\DiplomaRegularFee;
use Illuminate\Http\Request;

class DiplomaController extends Controller
{
    public function create()
    {
        $branches = Branch::all();
        $courses = Course::all();
        $diplomaRegularFees = DiplomaRegularFee::with('course', 'branch')->get();

        return view('admin.diploma_fee_structure.create', compact('branches', 'courses', 'diplomaRegularFees'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'course_id' => 'required',
            'id_card' => 'required',
            'branch_id' => 'required',
            'anual_fee' => 'required',
            'exam_fee' => 'required',
            'back_paper_fee',
            'is_paper_wise' => 'required|boolean',
            'certificate_fee' => 'required',
            're_admission_fee' => 'required',
            'form_fill_up_fee' => 'required',
            'hostel_fee_sc_st' => 'required',
            'hostel_fee_other' => 'required',
        ]);
        $data = $request->only([
            'course_id',
            'branch_id',
            'id_card',
            'anual_fee',
            'exam_fee',
            'back_paper_fee',
            'is_paper_wise',
            'certificate_fee',
            're_admission_fee',
            'form_fill_up_fee',
            'hostel_fee_sc_st',
            'hostel_fee_other',
        ]);
        $data1 = [
            'course_id' => $request->course_id,
            'branch_id' => $request->branch_id,
            'id_card' => $request->id_card,
            'lateral_anual_fee' => $request->lateral_anual_fee ?? $request->anual_fee,
            'lateral_exam_fee' => $request->lateral_exam_fee ?? $request->exam_fee,
            'lateral_is_paper_wise' => $request->lateral_is_paper_wise ?? $request->is_paper_wise,
            'lateral_back_paper_fee' => $request->lateral_back_paper_fee ?? $request->back_paper_fee,
            'lateral_certificate_fee' => $request->lateral_certificate_fee ?? $request->certificate_fee,
            'lateral_re_admission_fee' => $request->lateral_re_admission_fee ?? $request->re_admission_fee,
            'lateral_form_fill_up_fee' => $request->lateral_form_fill_up_fee ?? $request->form_fill_up_fee,
            'lateral_hostel_fee_sc_st' => $request->lateral_hostel_fee_sc_st ?? $request->hostel_fee_sc_st,
            'lateral_hostel_fee_other' => $request->lateral_hostel_fee_other ?? $request->hostel_fee_other,
        ];
        DiplomaLateralFee::create($data1);
        DiplomaRegularFee::create($data);
        return redirect()->route('diploma-fee-structure.create');
    }

    public function edit($id)
    {
        $diplomaRegular = DiplomaRegularFee::find($id);
        $diplomaLateral = DiplomaLateralFee::find($id);
        $branches = Branch::all();
        $courses = Course::all();
        $diplomaRegularFee = DiplomaRegularFee::with('course', 'branch')->get();
        // $btechRegularFees = BtechFeeStructure::with('course', 'branch')->get();
        // $btechLateralrFees = BtechLateralFee::first();
        return view('admin.diploma_fee_structure.edit', compact('diplomaRegular', 'diplomaLateral', 'branches', 'courses', 'diplomaRegularFee'));
    }

    public function update(Request $request, $id)
    {
        $diplomaRegular = DiplomaRegularFee::find($id);
        $diplomaLateral = DiplomaLateralFee::find($id);

        $request->validate([
            'course_id' => 'required',
            'id_card' => 'required',
            'branch_id' => 'required',
            'anual_fee' => 'required',
            'exam_fee' => 'required',
            'back_paper_fee',
            'is_paper_wise' => 'required|boolean',
            'certificate_fee' => 'required',
            're_admission_fee' => 'required',
            'form_fill_up_fee' => 'required',
            'hostel_fee_sc_st' => 'required',
            'hostel_fee_other' => 'required',
        ]);
        $data = $request->only([
            'course_id',
            'branch_id',
            'id_card',
            'anual_fee',
            'exam_fee',
            'back_paper_fee',
            'is_paper_wise',
            'certificate_fee',
            're_admission_fee',
            'form_fill_up_fee',
            'hostel_fee_sc_st',
            'hostel_fee_other',
        ]);
        $data1 = [
            'course_id' => $request->course_id,
            'branch_id' => $request->branch_id,
            'id_card' => $request->id_card,
            'lateral_anual_fee' => $request->lateral_anual_fee ?? $request->anual_fee,
            'lateral_exam_fee' => $request->lateral_exam_fee ?? $request->exam_fee,
            'lateral_is_paper_wise' => $request->lateral_is_paper_wise ?? $request->is_paper_wise,
            'lateral_back_paper_fee' => $request->lateral_back_paper_fee ?? $request->back_paper_fee,
            'lateral_certificate_fee' => $request->lateral_certificate_fee ?? $request->certificate_fee,
            'lateral_re_admission_fee' => $request->lateral_re_admission_fee ?? $request->re_admission_fee,
            'lateral_form_fill_up_fee' => $request->lateral_form_fill_up_fee ?? $request->form_fill_up_fee,
            'lateral_hostel_fee_sc_st' => $request->lateral_hostel_fee_sc_st ?? $request->hostel_fee_sc_st,
            'lateral_hostel_fee_other' => $request->lateral_hostel_fee_other ?? $request->hostel_fee_other,
        ];
        $diplomaRegular->update($data);
        $diplomaLateral->update($data1);
        return redirect()->route('diploma-fee-structure.create');
    }
}
