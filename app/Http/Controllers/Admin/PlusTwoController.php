<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\PlusTwoFee;
use Illuminate\Http\Request;

class PlusTwoController extends Controller
{
    public function create()
    {
        $plusTwoFee = PlusTwoFee::with('course')->first();
        $courses = Course::all();
        return view('admin.plus_two_fee_structure.create', compact( 'courses', 'plusTwoFee'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'course_id' => 'required',
            'id_card' => 'required',
            'anual_fee' => 'required',
            'exam_fee' => 'required',
            'certificate_fee' => 'required',
            're_admission_fee' => 'required',
            'form_fill_up_fee' => 'required',
            'hostel_fee' => 'required',
        ]);
        $data = $request->only([
            'course_id',
            'id_card',
            'anual_fee',
            'exam_fee',
            'certificate_fee',
            're_admission_fee',
            'form_fill_up_fee',
            'hostel_fee',
        ]);
       
        PlusTwoFee::create($data);
        return redirect()->route('plus-two-fee-structure.create');
    }

    public function edit($id){
        $courses = Course::all();
        $plusTwoFee = PlusTwoFee::find($id);
        return view('admin.plus_two_fee_structure.edit', compact('courses', 'plusTwoFee'));
    }
    public function update(Request $request, $id)
    {
        $plusTwoFee = PlusTwoFee::find($id);
        $request->validate([
            'course_id' => 'required',
            'id_card' => 'required',
            'anual_fee' => 'required',
            'exam_fee' => 'required',
            'certificate_fee' => 'required',
            're_admission_fee' => 'required',
            'form_fill_up_fee' => 'required',
            'hostel_fee' => 'required',
        ]);
        $data = $request->only([
            'course_id',
            'id_card',
            'anual_fee',
            'exam_fee',
            'certificate_fee',
            're_admission_fee',
            'form_fill_up_fee',
            'hostel_fee',
        ]);
       
        $plusTwoFee->update($data);
        // dd($plusTwoFee);
        return redirect()->route('plus-two-fee-structure.create');
    }

}
