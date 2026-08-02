@extends('admin.layout.layout')
@section('content')
    <section class="content home">
        <div class="block-header">
            <div class="row">
                <div class="col-lg-7 col-md-6 col-sm-12">
                    <h2>Categories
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
                        <li class="breadcrumb-item"><a href="javascript:void(0);">Categories</a></li>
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
                            <h2>{{ isset($category) ? 'Edit Categories' : 'Add Categories' }}</h2>
                        </div>
                        <div class="p-3">
                            <form
                                action="{{ isset($category) ? route('categories.update', $category->id) : route('categories.store') }}"
                                method="POST" class="new-added-form">

                                @csrf
                                @if (isset($category))
                                    @method('PUT')
                                @endif

                                <div class="row">

                                    <div class="col-6 form-group">
                                        <label>Category Name *</label>
                                        <input type="text" class="form-control" name="category_name"
                                            value="{{ old('category_name', $category->category_name ?? '') }}" required>
                                    </div>
                                    <div class="col-12 form-group mg-t-8">
                                        <button type="submit" class="btn btn-primary">
                                            {{ isset($category) ? 'Update' : 'Submit' }}
                                        </button>

                                        <a href="{{ route('categories.index') }}" class="btn btn-secondary">
                                            Reset
                                        </a>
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
                            <h2><strong>All</strong> Categories</h2>
                        </div>
                        <div class="body table-responsive">
                            <table class="table table-bordered table-striped table-hover js-basic-example dataTable">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Author Name </th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($categoriyDetails as $index => $category)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>{{ $category->category_name }}</td>
                                            <td>
                                                <a href="{{ route('categories.edit', $category->id) }}" 
                                                   class="btn btn-sm btn-primary" title="Edit">
                                                    <i class="zmdi zmdi-edit"></i>
                                                </a>

                                                <form action="{{ route('categories.destroy', $category->id) }}" 
                                                      method="POST" style="display:inline-block;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger" title="Delete"
                                                            onclick="return confirm('Are you sure you want to delete this subject?')">
                                                        <i class="zmdi zmdi-delete"></i>
                                                    </button>
                                                </form>

                                                <a href="{{ route('categories.index') }}" 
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
