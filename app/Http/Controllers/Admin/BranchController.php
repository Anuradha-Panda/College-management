<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\Course;
use Illuminate\Http\Request;

class BranchController extends Controller
{
    public function index()
    {
        $courses = Course::latest()->get();
        $branches = Branch::with('course')->get();

        return view('admin.branch.index', compact('courses', 'branches'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'course_id' => 'required',
        ]);

        $data=[
            'course_id'=>$request->course_id,
            'branch'=>$request->branch,
            
        ];

        Branch::create($data);

        return redirect()->route('branch.index')
            ->with('success', 'Course created successfully.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Branch $branch)
    {
        // dd($course);
        $courses = Course::latest()->get();
        $branches = Branch::latest()->get();
        return view('admin.branch.index', compact('branches', 'branch', 'courses'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Branch $branch)
    {
         $request->validate([
            'course_id' => 'required',
            // 'branch' => 'string|max:50',
            // 'type' => 'string|max:50',
            'branch_fee' => 'required', 
        ]);

         $data=[
            'course_id'=>$request->course_id,
            'branch'=>$request->branch,
            
        ];
        $branch->update( $data);
        return redirect()->route('branch.index')
            ->with('success', 'Course updated successfully.');
    }

    
    public function destroy(Branch $branch)
    {
        $branch->delete();

        return redirect()->route('branch.index')
            ->with('success', 'Course deleted successfully.');
    }
}
