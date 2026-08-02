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

            <div class="col-12">
                <div class="card height-auto">
                    <div class="card">
                        <div class="header">
                            <h2><strong>Book Details</strong></h2>
                        </div>

                        <div class="body p-4">

                            <!-- Book Basic Information -->
                            <h4 class="mb-3">Basic Information</h4>
                            <div class="row">
                                <div class="col-lg-4">
                                    <p><strong>Book Title:</strong> {{ $book->title }}</p>
                                </div>

                                <div class="col-lg-4">
                                    <p><strong>Sub Title:</strong> {{ $book->sub_title }}</p>
                                </div>

                                <div class="col-lg-4">
                                    <p><strong>Accession No:</strong> {{ $book->accession_no }}</p>
                                </div>
                            </div>

                            <div class="row mt-2">
                                <div class="col-lg-4">
                                    <p><strong>ISBN:</strong> {{ $book->isbn }}</p>
                                </div>

                                <div class="col-lg-4">
                                    <p><strong>Author:</strong> {{ $book->author->author_name }}</p>
                                </div>

                                <div class="col-lg-4">
                                    <p><strong>Publisher:</strong> {{ $book->publisher->publisher_name }}</p>
                                </div>
                            </div>

                            <hr>

                            <!-- Additional Info -->
                            <h4 class="mb-3">Additional Information</h4>
                            <div class="row">
                                <div class="col-lg-4">
                                    <p><strong>Edition:</strong> {{ $book->edition }}</p>
                                </div>

                                <div class="col-lg-4">
                                    <p><strong>Edition Year:</strong> {{ $book->edition_year }}</p>
                                </div>

                                <div class="col-lg-4">
                                    <p><strong>Pages:</strong> {{ $book->pages }}</p>
                                </div>
                            </div>

                            <div class="row mt-2">
                                <div class="col-lg-4">
                                    <p><strong>Category:</strong> {{ $book->category->category_name }}</p>
                                </div>

                                <div class="col-lg-4">
                                    <p><strong>Source:</strong> {{ $book->source->source_name ?? 'N/A' }}</p>
                                </div>

                                <div class="col-lg-4">
                                    <p><strong>Price:</strong> ₹{{ $book->price }}</p>
                                </div>
                            </div>

                            <hr>

                            <!-- Rack Details -->
                            <h4 class="mb-3">Library Placement</h4>
                            <div class="row">
                                <div class="col-lg-4">
                                    <p><strong>Area:</strong> {{ $book->area->library_area }}</p>
                                </div>

                                <div class="col-lg-4">
                                    <p><strong>Rack:</strong> {{ $book->rack->rack }}</p>
                                </div>

                                <div class="col-lg-4">
                                    <p><strong>Shelf:</strong> {{ $book->shelf->shelf }}</p>
                                </div>
                            </div>

                            <hr>

                            <!-- Fine Information -->
                            <h4 class="mb-3">Fine & Availability</h4>

                            <div class="row">
                                <div class="col-lg-4">
                                    <p><strong>Delay Submission Fine (per day):</strong>
                                        ₹{{ $book->delay_submission_fine }}</p>
                                </div>

                                <div class="col-lg-4">
                                    <p><strong>Lost Fine:</strong> ₹{{ $book->lost_fine }}</p>
                                </div>

                                <div class="col-lg-4">
                                    <p><strong>Total Quantity:</strong> {{ $book->quantity }}</p>
                                </div>
                            </div>

                            <div class="row mt-2">
                                <div class="col-lg-4">
                                    <p><strong>Availability:</strong> {{ $book->availability }}</p>
                                </div>
                            </div>

                            <hr>

                            <!-- Book Files -->
                            <h4 class="mb-3">Book Files</h4>

                            <div class="row">
                                <div class="col-lg-4">
                                    <p><strong>Cover Image:</strong></p>
                                    @if ($book->image)
                                        <img src="{{ asset('uploads/books/' . $book->image) }}" width="120">
                                    @else
                                        <p>No Image Uploaded</p>
                                    @endif
                                </div>

                                <div class="col-lg-4">
                                    <p><strong>PDF File:</strong></p>
                                    @if ($book->pdf)
                                        <a href="{{ asset('uploads/books/' . $book->pdf) }}" target="_blank"
                                            class="btn btn-info btn-sm">View PDF</a>
                                    @else
                                        <p>No PDF Uploaded</p>
                                    @endif
                                </div>

                                <div class="col-lg-4">
                                    <p><strong>PDF Link:</strong></p>
                                    {{ $book->pdf_link ?? 'N/A' }}
                                </div>
                            </div>

                            <hr>

                            

                        </div>
                    </div>
                </div>
            </div>


        </div>
    </section>
@endsection
