<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Agent;
use App\Models\AgentCommission;
use App\Models\Course;
use App\Models\CourseFeeItem;
use Illuminate\Http\Request;

class FeeStructureController extends Controller
{

    public function index()
    {
        // Group fee items by course, count total items
        $courses = Course::withCount('feeItems')->get();

        return view('admin.fee-structure.index', compact('courses'));
    }

    public function create()
    {
        $courses = Course::all();

        return view('admin.btech_feestrucrure.create', compact('courses'));
    }

    public function store(Request $request)
    {
        foreach ($request->fee_type as $index => $type) {
            CourseFeeItem::create([
                'course_id'      => $request->course_id,
                'fee_type'       => $type,
                'level'          => $request->level[$index],
                'branch'         => $request->branch[$index],
                'academic_year'  => $request->academic_year[$index],
                'item_name'      => $request->item_name[$index],
                'amount'         => $request->amount[$index],
                'extra'          => $request->extra[$index],
            ]);
        }

        return back()->with('success', 'All fee items added successfully!');
    }

    public function show($id)
{
    $course = Course::find($id);
    $items = CourseFeeItem::where('course_id', $id)->get();

    return view('admin.fee-structure.details', compact('course', 'items'));
}

}

