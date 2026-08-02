@extends('admin.layout.layout')
@section('content')
<section class="content home">
    <div class="block-header">
        <div class="row">
            <div class="col-lg-7 col-md-6 col-sm-12">
                <h2>Inquiry Details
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
                    <li class="breadcrumb-item"><a href="javascript:void(0);">Inquiry Details</a></li>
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

        <!-- Form -->
        <div class="col-4-xxxl col-12">
            <div class="card height-auto">
                <div class="card">
                    <div class="header">
                        <h2>{{ isset($inquiry) ? 'Edit Inquiry Details' : 'Add Inquiry Details' }}</h2>
                    </div>
                    <div class="p-3">
                        <form action="{{ isset($visitorInquire) ? route('visitor-inquiry-details.update',$visitorInquire->id) : route('visitor-inquiry-details.store') }}" method="POST" class="row">
                            @csrf
                            @if (isset($teacher))
                                @method('PUT')
                            @endif

                            <div class="col-lg-12 mb-3">
                                <label class="form-label">Inquiry For</label>
                                <select name="inquiry_for" class="form-select">
                                    <option value="">Select an option</option>
                                    @foreach ($visitorInquiries as $inquiry)
                                    <option value="{{ $inquiry->inquiry_for }}">
                                        {{ $inquiry->inquiry_for }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-lg-6 mb-3">
                                <label class="form-label">Name</label>
                                <input type="text" class="form-control" name="name" value="{{ $visitorInquire->name ?? '' }}">
                            </div>

                            <div class="col-lg-6 mb-3">
                                <label class="form-label">Phone</label>
                                <input type="text" class="form-control" name="phone" value="{{ $visitorInquire->phone ?? '' }}">
                            </div>

                            <div class="col-lg-6 mb-3">
                                <label class="form-label">Email</label>
                                <input type="text" class="form-control" name="email" value="{{ $visitorInquire->email ?? '' }}">
                            </div>

                            <div class="col-lg-6 mb-3">
                                <label class="form-label">Address</label>
                                <input type="text" class="form-control" name="address" value="{{ $visitorInquire->address ?? '' }}">
                            </div>

                            <div class="col-lg-6 mb-3">
                                <label class="form-label">Description</label>
                                <input type="text" class="form-control" name="description" value="{{ $visitorInquire->description ?? '' }}">
                            </div>

                            <div class="col-lg-6 mb-3">
                                <label class="form-label">Inquiry Date</label>
                                <input type="date" class="form-control" name="enq_date" value="{{ $visitorInquire->enq_date ?? '' }}">
                            </div>

                            <div class="col-lg-6 mb-3">
                                <button type="submit" class="btn btn-primary">Submit</button>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-8-xxxl col-12">
            <div class="card height-auto">
                <div class="card">
                    <div class="header">
                        <h2><strong>All</strong>  Inquiry Details</h2>
                    </div>
                    <div class="body table-responsive">
                        <table class="table table-bordered table-striped table-hover js-basic-example dataTable">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Inquiry For</th>
                                    <th>Name</th>
                                    <th>Phone</th>
                                    <th>Email</th>
                                    <th>Address</th>
                                    <th>Description</th>
                                    <th>Inquiry Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($visitorInquiryDetails as $inq)
                                <tr>
                                    <td>{{ $inq->id }}</td>
                                    <td>{{ $inq->inquiry_for }}</td>
                                    <td>{{ $inq->name }}</td>
                                    <td>{{ $inq->phone }}</td>
                                    <td>{{ $inq->email }}</td>
                                    <td>{{ $inq->address }}</td>
                                    <td>{{ $inq->description }}</td>
                                    <td>{{ $inq->enq_date }}</td>
                                    <td>
                                        <!-- Edit -->
                                        <a href="{{ route('visitor-inquiry-details.edit', $inq->id) }}"
                                            class="btn btn-sm btn-primary" title="Edit">
                                            <i class="zmdi zmdi-edit"></i>
                                        </a>

                                        <!-- Delete -->
                                        <form action="{{ route('visitor-inquiry-details.destroy', $inq->id) }}"
                                            method="POST" style="display:inline-block;"
                                            onsubmit="return confirm('Are you sure you want to delete this?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">
                                                <i class="zmdi zmdi-delete"></i>
                                            </button>
                                        </form>

                                        <!-- Refresh -->
                                        <a href="{{ route('visitor-inquiry-details.index') }}"
                                            class="btn btn-sm btn-warning" title="Refresh">
                                            <i class="zmdi zmdi-refresh"></i>
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="9" class="text-center">No inquiries found.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>


    </div>
</section>
@endsection
