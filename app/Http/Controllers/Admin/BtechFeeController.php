<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\BtechFeeStructure;
use App\Models\BtechLateralFee;
use App\Models\Course;
use Illuminate\Http\Request;

class BtechFeeController extends Controller
{
   public function create()
   {
      $branches = Branch::all();
      $courses = Course::all();
      $btechRegularFees = BtechFeeStructure::with('course', 'branch')->get();


      // dd($btechRegularFees);
      $btechLateralrFees = BtechLateralFee::first();
      return view('admin.btech_feestrucrure.create', compact('branches', 'courses', 'btechRegularFees', 'btechLateralrFees'));
   }

   public function store(Request $request)
   {
      $request->validate([
         'course_id' => 'required',
         'branch_id' => 'required',
         'id_card' => 'required',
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
         'id_card'
      ]);

      // dd( $data);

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

      BtechLateralFee::create($data1);
      BtechFeeStructure::create($data);

      return redirect()->route('btech-fee-structure.create');
   }


   public function edit($id)
   {
      $btechRegular = BtechFeeStructure::find($id);
      $btechLateral = BtechLateralFee::find($id);
      $branches = Branch::all();
      $courses = Course::all();
      $btechRegularFees = BtechFeeStructure::with('course', 'branch')->get();
      $btechLateralrFees = BtechLateralFee::all();
      return view('admin.btech_feestrucrure.edit', compact('btechRegular', 'btechLateral', 'branches', 'courses', 'btechRegularFees', 'btechLateralrFees'));
   }

   public function update(Request $request, $id)
   {
      $btechRegular = BtechFeeStructure::find($id);
      $btechLateral = BtechLateralFee::find($id);

      $request->validate([
         'course_id' => 'required',
         'branch_id' => 'required',
         'id_card' => 'required',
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
         'id_card'
      ]);

      // dd( $data);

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
      // dd($data1);

      $btechLateral->update($data1);
      $btechRegular->update($data);

      return redirect()->route('btech-fee-structure.create');
   }
}
