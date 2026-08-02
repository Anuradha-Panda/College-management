<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\VisitorInquiry;
use App\Models\VisitorInquiryDetails;
use Illuminate\Http\Request;

class VisitorInquiryDetailsController extends Controller
{
    public function index()
    {
        $visitorInquiries = VisitorInquiry::all(); // For dropdown
        $visitorInquiryDetails = VisitorInquiryDetails::all(); // For table

        return view('admin.visitor-enquiry-details.index', [
            'visitorInquiries' => $visitorInquiries,
            'visitorInquiryDetails' => $visitorInquiryDetails
        ]);
    }

    // Store a new visitor inquiry detail
    public function store(Request $request)
    {
        $request->validate([
            'inquiry_for' => 'required',
            'name' => 'required',
            'phone' => 'required',
            'email' => 'required|email',
            'address' => 'required',
            'description' => 'nullable',
            'enq_date' => 'required|date',
        ]);

        VisitorInquiryDetails::create($request->all());

        return redirect()->route('visitor-inquiry-details.index')
            ->with('success', 'Inquiry added successfully.');
    }

    // Show the edit form
    public function edit($id)
    {
        $visitorInquire = VisitorInquiryDetails::findOrFail($id);
        $visitorInquiries = VisitorInquiry::all(); // For dropdown
        $visitorInquiryDetails = VisitorInquiryDetails::all(); // Table

        return view('admin.visitor-enquiry-details.index', [
            'visitorInquire' => $visitorInquire,
            'visitorInquiries' => $visitorInquiries,
            'visitorInquiryDetails' => $visitorInquiryDetails
        ]);
    }

    // Update a visitor inquiry detail
    public function update(Request $request, $id)
    {
        // Validate the request
        $request->validate([
            'inquiry_for' => 'required',
            'name' => 'required',
            'phone' => 'required',
            'email' => 'required|email',
            'address' => 'required',
            'description' => 'nullable',
            'enq_date' => 'required|date',
        ]);

        $visitorInquire = VisitorInquiryDetails::findOrFail($id);

        $visitorInquire->update([
            'inquiry_for' => $request->inquiry_for,
            'name' => $request->name,
            'phone' => $request->phone,
            'email' => $request->email,
            'address' => $request->address,
            'description' => $request->description,
            'enq_date' => $request->enq_date,
        ]);

        return redirect()->route('visitor-inquiry-details.index')
            ->with('success', 'Inquiry updated successfully.');
    }


    // Delete a visitor inquiry detail
    public function destroy($id)
    {
        $visitorInquire = VisitorInquiryDetails::findOrFail($id);
        $visitorInquire->delete();

        return redirect()->route('visitor-inquiry-details.index')
            ->with('success', 'Inquiry deleted successfully.');
    }
}
