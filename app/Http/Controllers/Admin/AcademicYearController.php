<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use Illuminate\Http\Request;

class AcademicYearController extends Controller
{
    public function index()
    {
        $academicYears = AcademicYear::all();
        return view('admin.academic_years.index', compact('academicYears'));
    }


    public function create()
    {
        $academicYears = AcademicYear::all();
        return view('admin.academic_years.index', compact('academicYears'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'       => 'required|string|unique:academic_years',
            'start_date' => 'required|string',
            'end_date'   => 'required|string',
        ]);

        AcademicYear::create($request->all());

        return redirect()->route('academic-years.index')
            ->with('success', 'Academic Year created successfully.');
    }

   

    // Show edit form
    public function edit(AcademicYear $academicYear)
    {
        $academicYears = AcademicYear::all();
        return view('admin.academic_years.index', compact('academicYears', 'academicYear'));
    }

    // Update academic year
    public function update(Request $request, AcademicYear $academicYear)
    {
        $request->validate([
            'name'       => 'required',
            'start_date' => 'required',
            'end_date'   => 'required',
        ]);

        $academicYear->update($request->all());

        return redirect()->route('academic-years.index')
            ->with('success', 'Academic Year updated successfully.');
    }

    // Delete academic year
    public function destroy(AcademicYear $academicYear)
    {
        $academicYear->delete();

        return redirect()->route('academic-years.index')
            ->with('success', 'Academic Year deleted successfully.');
    }
}
