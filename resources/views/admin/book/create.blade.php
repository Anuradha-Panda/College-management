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
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="col-4-xxxl col-12">
                <div class="card height-auto">
                    <div class="card">
                        <div class="header">
                            <h2>{{ isset($book) ? 'Edit Books' : 'Add Books' }}</h2>
                        </div>
                        <div class="p-3">
                            <form action="{{ isset($book) ? route('book.update', $book->id) : route('book.store') }}"
                                method="POST" enctype="multipart/form-data" class="new-added-form">
                                @csrf
                                @if (isset($book))
                                    @method('PUT')
                                @endif

                                <div class="row">
                                    <div class="col-lg-4">
                                        <div class="mb-3">
                                            <label class="form-label">Book Title</label>
                                            <input type="text" class="form-control" name="title"
                                                value="{{ $book->title ?? '' }}">
                                        </div>
                                    </div>

                                    <div class="col-lg-4">
                                        <div class="mb-3">
                                            <label class="form-label">Book Sub-Title</label>
                                            <input type="text" class="form-control" name="sub_title"
                                                value="{{ $book->sub_title ?? '' }}">
                                        </div>
                                    </div>

                                    <div class="col-lg-4">
                                        <div class="mb-3">
                                            <label class="form-label">Accession No.</label>
                                            <input type="text" class="form-control" name="accession_no"
                                                value="{{ $book->accession_no ?? '' }}">
                                        </div>
                                    </div>
                                </div>


                                <div class="row">
                                    <div class="col-lg-4">
                                        <div class="mb-3">
                                            <label class="form-label">ISBN</label>
                                            <input type="text" class="form-control" name="isbn"
                                                value="{{ $book->isbn ?? '' }}">
                                        </div>
                                    </div>

                                    <div class="col-lg-4">
                                        <div class="mb-3">
                                            <label class="form-label">Author Name</label>
                                            <select name="author_id" class="form-select">
                                                <option value="">Select Option</option>
                                                @foreach ($author as $authors)
                                                    <option value="{{ $authors->id }}"
                                                        {{ isset($book) && $book->author_id == $authors->id ? 'selected' : '' }}>
                                                        {{ $authors->author_name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-lg-4">
                                        <div class="mb-3">
                                            <label class="form-label">Price</label>
                                            <input type="text" class="form-control" name="price"
                                                value="{{ $book->price ?? '' }}">
                                        </div>
                                    </div>

                                    <div class="col-lg-4">
                                        <div class="mb-3">
                                            <label class="form-label">Delay Submission Fine/day</label>
                                            <input type="text" class="form-control" name="delay_submission_fine"
                                                value="{{ $book->delay_submission_fine ?? '' }}">
                                        </div>
                                    </div>

                                    <div class="col-lg-4">
                                        <div class="mb-3">
                                            <label class="form-label">Lost Fine</label>
                                            <input type="text" class="form-control" name="lost_fine"
                                                value="{{ $book->lost_fine ?? '' }}">
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-4">
                                        <div class="mb-3">
                                            <label class="form-label">Edition</label>
                                            <input type="text" class="form-control" name="edition"
                                                value="{{ $book->edition ?? '' }}">
                                        </div>
                                    </div>

                                    <div class="col-lg-4">
                                        <div class="mb-3">
                                            <label class="form-label">Edition Year</label>
                                            <input type="text" class="form-control" name="edition_year"
                                                value="{{ $book->edition_year ?? '' }}">
                                        </div>
                                    </div>

                                    <div class="col-lg-4">
                                        <div class="mb-3">
                                            <label class="form-label">Pages</label>
                                            <input type="text" class="form-control" name="pages"
                                                value="{{ $book->pages ?? '' }}">
                                        </div>
                                    </div>
                                </div>


                                <div class="row">
                                    <div class="col-lg-4">
                                        <div class="mb-3">
                                            <label class="form-label">Source</label>
                                            <select name="source_id" class="form-select">
                                                <option value="">Select Option</option>
                                                @foreach ($source as $sources)
                                                    <option value="{{ $sources->id }}"
                                                        {{ isset($book) && $book->source_id == $sources->id ? 'selected' : '' }}>
                                                        {{ $sources->source_name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-lg-4">
                                        <div class="mb-3">
                                            <label class="form-label">Category</label>
                                            <select name="category_id" class="form-select">
                                                <option value="">Select Option</option>
                                                @foreach ($categories as $categories)
                                                    <option value="{{ $categories->id }}"
                                                        {{ isset($book) && $book->category_id == $categories->id ? 'selected' : '' }}>
                                                        {{ $categories->category_name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-lg-4">
                                        <div class="mb-3">
                                            <label class="form-label">Publisher Name</label>
                                            <select name="publisher_id" class="form-select">
                                                <option value="">Select Option</option>
                                                @foreach ($publisher as $publishers)
                                                    <option value="{{ $publishers->id }}"
                                                        {{ isset($book) && $book->publisher_id == $publishers->id ? 'selected' : '' }}>
                                                        {{ $publishers->publisher_name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>


                                <div class="row">
                                    <div class="col-lg-4">
                                        <div class="mb-3">
                                            <label class="form-label">Area</label>
                                            <select name="area_id" class="form-select" id="area">
                                                <option value="">Select Option</option>
                                                @foreach ($area as $areas)
                                                    <option value="{{ $areas->id }}"
                                                        {{ isset($book) && $book->area_id == $areas->id ? 'selected' : '' }}>
                                                        {{ $areas->library_area }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-lg-4">
                                        <div class="mb-3">
                                            <label class="form-label">Rack</label>
                                            <select name="rack_id" class="form-select" id="rack">
                                                <option value="">Select Option</option>
                                                @foreach ($rack as $racks)
                                                    <option value="{{ $racks->id }}"
                                                        {{ isset($book) && $book->rack_id == $racks->id ? 'selected' : '' }}>
                                                        {{ $racks->rack }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-lg-4">
                                        <div class="mb-3">
                                            <label class="form-label">Shelf</label>
                                            <select name="shelf_id" class="form-select" id="shelf">
                                                <option value="">Select Option</option>
                                                @foreach ($shelf as $sh)
                                                    <option value="{{ $sh->id }}"
                                                        {{ isset($book) && $book->shelf_id == $sh->id ? 'selected' : '' }}>
                                                        {{ $sh->shelf }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>


                                <div class="row">
                                    <div class="col-lg-4">
                                        <div class="mb-3">
                                            <label class="form-label">Book Cover Image</label>
                                            <input type="file" class="form-control" name="image">
                                            @if (isset($book) && $book->image)
                                                <img src="{{ asset('uploads/books/' . $book->image) }}" width="80">
                                            @endif
                                        </div>
                                    </div>

                                    <div class="col-lg-4">
                                        <div class="mb-3">
                                            <label class="form-label">Book PDF File</label>
                                            <input type="file" class="form-control" name="pdf">
                                            @if (isset($book) && $book->pdf)
                                                <a href="{{ asset('uploads/books/' . $book->pdf) }}" target="_blank">View
                                                    PDF</a>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="col-lg-4">
                                        <div class="mb-3">
                                            <label class="form-label">Book PDF Link</label>
                                            <input type="text" class="form-control" name="pdf_link"
                                                value="{{ $book->pdf_link ?? '' }}">
                                        </div>
                                    </div>
                                </div>


                                <div class="row">
                                    <div class="col-lg-4">
                                        <div class="mb-3">
                                            <label class="form-label">Total Quantity</label>
                                            <input type="number" class="form-control" name="quantity"
                                                value="{{ $book->quantity ?? '' }}">
                                        </div>
                                    </div>

                                    <div class="col-lg-4">
                                        <div class="mb-3">
                                            <label class="form-label">Availability</label>
                                            <input type="number" class="form-control" name="availability"
                                                value="{{ $book->availability ?? '' }}">
                                        </div>
                                    </div>
                                </div>


                                <div class="row">
                                    <div class="col-lg-4">
                                        <div class="mb-3">
                                            <button type="submit" class="btn btn-primary waves-effect waves-light">
                                                {{ isset($book) ? 'Update' : 'Submit' }}
                                            </button>
                                        </div>
                                    </div>
                                </div>

                            </form>


                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>
@endsection
