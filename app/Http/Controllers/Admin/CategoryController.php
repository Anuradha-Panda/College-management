<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Categorie;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {

        $categoriyDetails = Categorie::all();
        return view('admin.categories.index', compact('categoriyDetails'));
    }
    public function store(Request $request)
    {
        $request->validate([
            'category_name' => 'required',
        ]);
        $data = [
            'category_name' => $request->category_name,
        ];

        Categorie::create($data);

        return redirect()->route('categories.index')
            ->with('success', 'Course created successfully.');
    }

    public function edit(Categorie $category)
    {
        // $authorDetails = Categorie::all();
        $categoriyDetails = Categorie::all();
        return view('admin.categories.index', compact('category', 'categoriyDetails'));
    }

    public function update(Request $request, Categorie $category)
    {
        $request->validate([
            'category_name' => 'required',
        ]);
        $data = [
            'category_name' => $request->category_name,
        ];

        $category->update($data);

        return redirect()->route('categories.index')
            ->with('success', ' created successfully.');
    }

    public function destroy(Categorie $category)
    {
        $category->delete();
        return redirect()->route('categories.index')
            ->with('success', ' deleted successfully.');
    }
}
