<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\VisitorInquiry;
use Illuminate\Http\Request;

class VisitorInquiryController extends Controller
{
    public function index()
    {

        $inquiries = VisitorInquiry::all();
        return view('admin.visitor-inquiry.index', compact('inquiries'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'inquiry_for' => 'required',
        ]);

        $data = [
            'inquiry_for' => $request->inquiry_for,
        ];
        VisitorInquiry::create($data);
        return redirect()->route('visitor-inquiry.index');
    }

    public function edit($id)
    {
        $inquiry = VisitorInquiry::find($id);
         $inquiries = VisitorInquiry::all();
        return view('admin.visitor-inquiry.index', compact('inquiry',  'inquiries'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'inquiry_for' => 'required',
        ]);
        $inquiry = VisitorInquiry::find($id);
        if (!$inquiry) {
            return redirect()->route('visitor-inquiry.index')->with('error', 'Inquiry not found.');
        }
        $inquiry->update([
            'inquiry_for' => $request->inquiry_for,
        ]);
        return redirect()->route('visitor-inquiry.index')->with('success', 'Inquiry updated successfully.');
    }

    public function destroy($id)
    {
        VisitorInquiry::find($id)->delete();
        return redirect()->route('visitor-inquiry.index');
    }
}
