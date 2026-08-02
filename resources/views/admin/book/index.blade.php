@extends('admin.layout.layout')
@section('content')
    <section class="content home">
        <div class="block-header">
            <div class="row">
                <div class="col-lg-7 col-md-6 col-sm-12">
                    <h2>Books
                        <small class="text-muted">Welcome to Zenith</small>
                    </h2>
                </div>
                <div class="col-lg-5 col-md-6 col-sm-12">
                    <button class="btn btn-white btn-icon btn-round float-right m-l-10" type="button">
                        <i class="zmdi zmdi-plus"></i>
                    </button>
                    <ul class="breadcrumb float-md-right">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}"><i class="zmdi zmdi-home"></i>
                                Zenith</a></li>
                        <li class="breadcrumb-item"><a href="javascript:void(0);">Books</a></li>
                        <li class="breadcrumb-item active">List / Add</li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="row">
            {{-- Flash Messages --}}
            @if (session('success'))
                <div id="success-message" style="display: none;">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div id="error-message" style="display: none;">{{ session('error') }}</div>
            @endif

            <div class="col-4-xxxl col-12">
                <div class="card height-auto">
                    <div class="card">
                        <div class="header">
                            <h2>Filter</h2>
                        </div>
                        <div class="p-3">
                            <form action="{{ route('filter') }}" method="POST" class="new-added-form">
                                @csrf
                                <div class="row">
                                    <div class="col-lg-4">
                                        <div class="mb-3">
                                            <label class="form-label">Book Title</label>
                                            <input type="text" class="form-control" name="title">
                                        </div>
                                    </div>

                                    <div class="col-lg-4">
                                        <div class="mb-3">
                                            <label class="form-label">Author</label>
                                            <select name="author" class="form-select">
                                                <option value="">Select Option</option>
                                                @foreach ($authorsearch as $author)
                                                    <option value="{{ $author->id }}">{{ $author->author_name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-lg-4">
                                        <div class="mb-3">
                                            <label class="form-label">Publisher</label>
                                            <select name="publisher" class="form-select">
                                                <option value="">Select Option</option>
                                                @foreach ($publishersearch as $publish)
                                                    <option value="{{ $publish->id }}">{{ $publish->publisher_name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-lg-4">
                                        <div class="mb-3">
                                            <label class="form-label">ISBN</label>
                                            <input type="text" class="form-control" name="isbn">
                                        </div>
                                    </div>

                                    <div class="col-lg-4">
                                        <div class="mb-3">
                                            <label class="form-label">Category</label>
                                            <select name="category" class="form-select">
                                                <option value="">Select Option</option>
                                                @foreach ($categorysearch as $category)
                                                    <option value="{{ $category->id }}">{{ $category->category_name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-lg-4">
                                        <button type="submit"
                                            class="btn btn-primary waves-effect waves-light">Search</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Table -->
            <div class="col-8-xxxl col-12">
                <div class="card height-auto">
                    <div class="card">
                        <a href="{{ route('book.create') }}" class="btn btn-primary">Add Book</a>

                        <div class="header">
                            <h2><strong>List</strong> of Books</h2>
                        </div>
                        <div class="body table-responsive">

                            <table class="table table-bordered table-striped table-hover js-basic-example dataTable">
                                <thead>
                                    <tr>
                                        <th>#ID</th>
                                        <th>Accession No</th>
                                        <th>ISBN</th>
                                        <th>Book Title</th>
                                        <th>Author</th>
                                        <th>Publisher</th>
                                        <th>Edition</th>
                                        <th>Quantity</th>
                                        <th>Category</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                   
                                   @foreach ($bookdetails as $index => $book)

                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>{{ $book->accession_no }}</td>
                                            <td>{{ $book->isbn }}</td>
                                            <td>{{ $book->title }}</td>
                                            <td>{{ $book->author->author_name }}</td>
                                            <td>{{ $book->publisher->publisher_name }}</td>
                                            <td>{{ $book->edition }}</td>
                                            <td>{{ $book->quantity }}</td>
                                            <td>{{ $book->category->category_name }}</td>
                                             <td>
                                                <a href="{{ route('book.edit', $book->id) }}"
                                                    class="btn btn-sm btn-primary" title="Edit">
                                                    <i class="zmdi zmdi-edit"></i>
                                                </a>
                                                <form action="{{ route('book.destroy', $book->id) }}" method="POST"
                                                    style="display:inline-block;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger" title="Delete"
                                                        onclick="return confirm('Are you sure you want to delete this subject?')">
                                                        <i class="zmdi zmdi-delete"></i>
                                                    </button>
                                                </form>

                                                <a href="{{ route('book_details', $book->id) }}" class="btn btn-sm btn-warning"
                                                    title="View">
                                                    <i class="zmdi zmdi-eye"></i>
                                                </a>
                                            </td>
                                        </tr>
                                       
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
