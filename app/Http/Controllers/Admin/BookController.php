<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AddBook;
use App\Models\AreaManagment;
use App\Models\Author;
use App\Models\Categorie;
use App\Models\Publisher;
use App\Models\PurchaseSource;
use App\Models\RackManagment;
use App\Models\ShelfManagment;
use Illuminate\Http\Request;

class BookController extends Controller
{

    public function index()
    {
        $categorysearch = Categorie::with('book')->get();
        // dd( $categorysearch->author_name);
        $authorsearch = Author::with('book')->get();
        $publishersearch = Publisher::with('book')->get();
        $bookdetails = AddBook::all();
        return view('admin.book.index', compact('categorysearch', 'bookdetails', 'authorsearch', 'publishersearch'));
    }

    public function create()
    {
        $author = Author::all();
        $categories = Categorie::all();
        $publisher = Publisher::all();
        $area = AreaManagment::all();
        $rack = RackManagment::all();
        $shelf = ShelfManagment::all();
        $source = PurchaseSource::all();

        return view('admin.book.create', compact('author', 'categories', 'publisher', 'area', 'rack', 'shelf', 'source'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'sub_title' => 'required',
            'accession_no' => 'required',
            'isbn' => 'required',
            'author_id' => 'required',
            'price' => 'required',
            'delay_submission_fine' => 'required',
            'lost_fine' => 'required',
            'edition' => 'required',
            'edition_year' => 'required',
            'pages' => 'required',
            'source_id' => 'required',
            'category_id' => 'required',
            'publisher_id' => 'required',
            'area_id' => 'required',
            'rack_id' => 'required',
            'shelf_id' => 'required',
            'image' => 'required',
            'pdf' => 'required',
            'pdf_link' => 'nullable',
            'quantity' => 'required|integer',
            'availability' => 'required|integer'
        ]);


        $imageName = null;
        if ($request->hasFile('image')) {
            $imageName = time() . '_image.' . $request->image->extension();
            $request->image->move(public_path('uploads/books'), $imageName);
        }


        $pdfName = null;
        if ($request->hasFile('pdf')) {
            $pdfName = time() . '_file.' . $request->pdf->extension();
            $request->pdf->move(public_path('uploads/books/pdf'), $pdfName);
        }
        $data = [
            'title' => $request->title,
            'sub_title' => $request->sub_title,
            'accession_no' => $request->accession_no,
            'isbn' => $request->isbn,
            'author_id' => $request->author_id,
            'price' => $request->price,
            'delay_submission_fine' => $request->delay_submission_fine,
            'lost_fine' => $request->lost_fine,
            'edition' => $request->edition,
            'edition_year' => $request->edition_year,
            'pages' => $request->pages,
            'source_id' => $request->source_id,
            'category_id' => $request->category_id,
            'publisher_id' => $request->publisher_id,
            'area_id' => $request->area_id,
            'rack_id' => $request->rack_id,
            'shelf_id' => $request->shelf_id,
            'image' => $imageName,
            'pdf' => $pdfName,
            'pdf_link' => $request->pdf_link,
            'quantity' => $request->quantity,
            'availability' => $request->availability
        ];

        AddBook::create($data);

        return redirect()->back()->with('success', 'Book added successfully!');
    }

    public function edit(AddBook $book)
    {
        // dd($book);
        $author = Author::all();
        $categories = Categorie::all();
        $publisher = Publisher::all();
        $area = AreaManagment::all();
        $rack = RackManagment::all();
        $shelf = ShelfManagment::all();
        $source = PurchaseSource::all();
        $categorysearch = Categorie::all();
        $bookdetails = AddBook::all();

        return view('admin.book.create', compact('author', 'categories', 'publisher', 'area', 'rack', 'shelf', 'source', 'categorysearch', 'bookdetails', 'book'));
    }

    public function update(Request $request, AddBook $book)
    {
        $request->validate([
            'title' => 'required',
            'sub_title' => 'required',
            'accession_no' => 'required',
            'isbn' => 'required',
            'author_id' => 'required',
            'price' => 'required',
            'delay_submission_fine' => 'required',
            'lost_fine' => 'required',
            'edition' => 'required',
            'edition_year' => 'required',
            'pages' => 'required',
            'source_id' => 'required',
            'category_id' => 'required',
            'publisher_id' => 'required',
            'area_id' => 'required',
            'rack_id' => 'required',
            'shelf_id' => 'required',

            'pdf_link' => 'nullable',
            'quantity' => 'required|integer',
            'availability' => 'required|integer'
        ]);


        $imageName = null;
        if ($request->hasFile('image')) {
            $imageName = time() . '_image.' . $request->image->extension();
            $request->image->move(public_path('uploads/books'), $imageName);
        }


        $pdfName = null;
        if ($request->hasFile('pdf')) {
            $pdfName = time() . '_file.' . $request->pdf->extension();
            $request->pdf->move(public_path('uploads/books/pdf'), $pdfName);
        }
        $data = [
            'title' => $request->title,
            'sub_title' => $request->sub_title,
            'accession_no' => $request->accession_no,
            'isbn' => $request->isbn,
            'author_id' => $request->author_id,
            'price' => $request->price,
            'delay_submission_fine' => $request->delay_submission_fine,
            'lost_fine' => $request->lost_fine,
            'edition' => $request->edition,
            'edition_year' => $request->edition_year,
            'pages' => $request->pages,
            'source_id' => $request->source_id,
            'category_id' => $request->category_id,
            'publisher_id' => $request->publisher_id,
            'area_id' => $request->area_id,
            'rack_id' => $request->rack_id,
            'shelf_id' => $request->shelf_id,
            'image' => $imageName,
            'pdf' => $pdfName,
            'pdf_link' => $request->pdf_link,
            'quantity' => $request->quantity,
            'availability' => $request->availability
        ];

        $book->update($data);

        return redirect()->route('book.index')->with('success', 'Book added successfully!');
    }

    public function destroy(AddBook $book)
    {
        $book->delete();

        return redirect()->route('book.index')
            ->with('success', 'Course deleted successfully.');
    }


    public function book_filter(Request $request)
    {
        $authorsearch = Author::all();
        $publishersearch = Publisher::all();
        $categorysearch = Categorie::all();

        // Initially load all books (before filter)
        // $query = AddBook::with(['author', 'publisher', 'category']);
        $query = AddBook::all();

        // Apply filters only if the input is provided
        if ($request->filled('title')) {
            $query->where('title', 'LIKE', '%' . $request->title . '%');
        }

        if ($request->filled('isbn')) {
            $query->where('isbn', $request->isbn);
        }

        if ($request->filled('author')) {
            $query->where('author_id', $request->author);
        }

        if ($request->filled('publisher')) {
            $query->where('publisher_id', $request->publisher);
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        // Final data
        $bookdetails = $query->all();

        return view('admin.book.index', compact('bookdetails', 'authorsearch', 'publishersearch', 'categorysearch'));
    }





    public function book_details(AddBook $book)
    {
        // dd($book);
        $author = Author::all();
        $categories = Categorie::all();
        $publisher = Publisher::all();
        $area = AreaManagment::all();
        $rack = RackManagment::all();
        $shelf = ShelfManagment::all();
        $source = PurchaseSource::all();
        $categorysearch = Categorie::all();
        $bookdetails = AddBook::all();

        return view('admin.book.details', compact('author', 'categories', 'publisher', 'area', 'rack', 'shelf', 'source', 'categorysearch', 'bookdetails', 'book'));
    }
}
