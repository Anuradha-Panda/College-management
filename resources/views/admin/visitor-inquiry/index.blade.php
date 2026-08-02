@extends('admin.layout.layout')
@section('content')
<section class="content home">
    <div class="block-header">
        <div class="row">
            <div class="col-lg-7 col-md-6 col-sm-12">
                <h2>Inquiry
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
                    <li class="breadcrumb-item"><a href="javascript:void(0);">Inquiry</a></li>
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
                        <h2>{{ isset($inquiry) ? 'Edit Inquiry' : 'Add Inquiry' }}</h2>
                    </div>
                    <div class="p-3">
                        <form
                            action="{{ isset($inquiry) ? route('visitor-inquiry.update', $inquiry->id) : route('visitor-inquiry.store') }}" 
                            method="POST" class="new-added-form">

                            @csrf
                            @if (isset($inquiry))
                            @method('PUT')
                            @endif

                            <div class="row">

                                <!-- Inquiry For -->
                                <div class="col-12 form-group">
                                    <label>Inquiry For *</label>
                                    <input type="text" name="inquiry_for"
                                        value="{{ old('inquiry_for', $inquiry->inquiry_for ?? '') }}"
                                        placeholder="Enter Inquiry For" class="form-control" required>
                                </div>

                                <!-- Buttons -->
                                <div class="col-6 form-group mg-t-8">
                                    <button type="submit" class="btn btn-raised btn-round btn-primary">
                                        {{ isset($inquiry) ? 'Update' : 'Save' }}
                                    </button>
                                    <a href="{{ route('visitor-inquiry.index') }}"
                                        class="btn btn-raised btn-round">Reset</a>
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
                    <div class="header">
                        <h2><strong>All</strong> Inquiries</h2>
                    </div>
                    <div class="body table-responsive">
                        <table class="table table-bordered table-striped table-hover js-basic-example dataTable">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Inquiry For</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($inquiries as $inq)
                                <tr>
                                    <td>{{ $inq->id }}</td>
                                    <td>{{ $inq->inquiry_for }}</td>
                                    <td>

                                        <a href="{{ route('visitor-inquiry.edit', $inq->id) }}"
                                            class="btn btn-sm btn-primary" title="Edit">
                                            <i class="zmdi zmdi-edit"></i>
                                        </a>

                                        <!-- Delete -->
                                        <form action="{{ route('visitor-inquiry.destroy', $inq->id) }}"
                                            method="POST" style="display:inline-block;">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn btn-sm btn-danger"
                                                onclick="return confirm('Are you sure you want to delete this?')">
                                                <i class="zmdi zmdi-delete"></i>
                                            </button>
                                        </form>

                                        <!-- Refresh -->
                                        <a href="{{ route('visitor-inquiry.index') }}"
                                            class="btn btn-sm btn-warning" title="Refresh">
                                            <i class="zmdi zmdi-refresh"></i>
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