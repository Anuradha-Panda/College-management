<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BtechFeeStructure;
use App\Models\BtechLateralFee;
use App\Models\Course;
use App\Models\DiplomaLateralFee;
use App\Models\DiplomaRegularFee;
use App\Models\MBAFee;
use App\Models\PlusTwoFee;
use Illuminate\Http\Request;

class MBAController extends Controller
{

    public function create()
    {
        $mbaFee = MBAFee::with('course')->first();
        // dd( $mbaFee);
        $courses = Course::all();

        return view('admin.mba_fee_structure.create', compact('courses', 'mbaFee'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'course_id' => 'required',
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
        // dd($data);

        MBAFee::create($data);
        return redirect()->route('mba-fee-structure.create');
    }

    public function edit($id)
    {
        $mbaFee = MBAFee::find($id);
        $mbaFees = MBAFee::with('course')->first();
        $courses = Course::all();
        return view('admin.mba_fee_structure.edit', compact('courses', 'mbaFee', 'mbaFees'));
    }

     public function update(Request $request, $id)
    {
        $mbaFee = MBAFee::find($id);
        $request->validate([
            'course_id' => 'required',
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
        // dd($data);

        $mbaFee->update($data);
        return redirect()->route('mba-fee-structure.create');
    }

}
