<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Publisher;
use Illuminate\Http\Request;

class PublisherController extends Controller
{
    public function index()
    {

        $publisherdetails = Publisher::all();
        return view('admin.publisher.index', compact('publisherdetails'));
    }
    public function store(Request $request)
    {
        $request->validate([
            'publisher_name' => 'required',
            'des' => 'required',
        ]);
        $data = [
            'publisher_name' => $request->publisher_name,
            'des' => $request->des,
        ];

        Publisher::create($data);

        return redirect()->route('publisher.index')
            ->with('success', 'Course created successfully.');
    }

    public function edit(Publisher $publisher)
    {
        $publisherdetails = Publisher::all();
        return view('admin.publisher.index', compact('publisher', 'publisherdetails'));
    }

    public function update(Request $request, Publisher $publisher)
    {
        $request->validate([
            'publisher_name' => 'required',
            'des' => 'required',
        ]);
        $data = [
            'publisher_name' => $request->publisher_name,
            'des' => $request->des,
        ];

        $publisher->update($data);

        return redirect()->route('publisher.index')
            ->with('success', ' created successfully.');
    }

    public function destroy(Publisher $publisher)
    {
        $publisher->delete();
        return redirect()->route('publisher.index')
            ->with('success', ' deleted successfully.');
    }
}
