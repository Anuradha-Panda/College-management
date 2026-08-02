<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Author;
use Illuminate\Http\Request;

class AuthorController extends Controller
{
    public function index()
    {

        $authorDetails = Author::all();
        return view('admin.author.index', compact('authorDetails'));
    }
    public function store(Request $request)
    {
        $request->validate([
            'author_name' => 'required',
            'des' => 'required',
        ]);
        $data = [
            'author_name' => $request->author_name,
            'des' => $request->des,
        ];

        Author::create($data);

        return redirect()->route('author.index')
            ->with('success', 'Course created successfully.');
    }

    public function edit(Author $author)
    {
          $authorDetails = Author::all();
        $publisherdetails = Author::all();
        return view('admin.author.index', compact('author', 'publisherdetails', 'authorDetails'));
    }

    public function update(Request $request, Author $author)
    {
        $request->validate([
            'author_name' => 'required',
            'des' => 'required',
        ]);
        $data = [
            'author_name' => $request->author_name,
            'des' => $request->des,
        ];

        $author->update($data);

        return redirect()->route('author.index')
            ->with('success', ' created successfully.');
    }

    public function destroy(Author $author)
    {
        $author->delete();
        return redirect()->route('author.index')
            ->with('success', ' deleted successfully.');
    }
}
