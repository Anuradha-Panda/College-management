@extends('admin.layout.layout')
@section('content')
    <section class="content home">
        <div class="block-header">
            <div class="row">
                <div class="col-lg-7 col-md-6 col-sm-12">
                    <h2>Branches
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
                        <li class="breadcrumb-item"><a href="javascript:void(0);">Courses</a></li>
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
                            <h2>{{ isset($branch) ? 'Edit Branch' : 'Add New Branch' }}</h2>
                        </div>
                        <div class="p-3">
                            <form
                                action="{{ isset($branch) ? route('branch.update', $branch->id) : route('branch.store') }}"
                                method="POST" class="new-added-form">
                                @csrf
                                @if (isset($branch))
                                    @method('PUT')
                                @endif

                                <div class="row">
                                    <!-- Course Name -->
                                    <div class="col-4 form-group">
                                        <label>Course Name </label>
                                        <select name="course_id" class="form-control" required>
                                            <option value="">Select Course</option>

                                            @foreach ($courses as $courseItem)
                                                <option value="{{ $courseItem->id }}"
                                                    {{ old('course_id', $branch->course_id ?? '') == $courseItem->id ? 'selected' : '' }}>
                                                    {{ $courseItem->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <!-- Branch Name -->
                                    <div class="col-4 form-group">
                                        <label>Branch Name </label>
                                        <input type="text" name="branch"
                                            value="{{ old('branch', $branch->branch ?? '') }}" 
                                            class="form-control">
                                    </div>
                                    <!-- Buttons -->
                                    <div class="col-6 form-group mg-t-8">
                                        <button type="submit" class="btn btn-raised btn-round btn-primary">
                                            {{ isset($branch) ? 'Update' : 'Save' }}
                                        </button>
                                        <a href="{{ route('branch.index') }}" class="btn btn-raised btn-round">Reset</a>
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
                            <h2><strong>All</strong> Branches</h2>
                        </div>
                        <div class="body table-responsive">
                            <table class="table table-bordered table-striped table-hover js-basic-example dataTable">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Course Name</th>
                                        <th>Branche Name</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($branches as $i=>$cou)
                                        <tr>
                                            <td>{{ $i + 1  }}</td>
                                            <td>{{ $cou->course->name }}</td>
                                            <td>{{ $cou->branch }}</td>
                                            <td>
                                                <a href="{{ route('branch.edit', $cou->id) }}"
                                                    class="btn btn-sm btn-primary" title="Edit">
                                                    <i class="zmdi zmdi-edit"></i>
                                                </a>

                                                <!-- Delete -->
                                                <form action="{{ route('branch.destroy', $cou->id) }}" method="POST"
                                                    style="display:inline-block;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger" title="Delete"
                                                        onclick="return confirm('Are you sure you want to delete this subject?')">
                                                        <i class="zmdi zmdi-delete"></i>
                                                    </button>
                                                </form>

                                                <a href="{{ route('branch.index') }}" class="btn btn-sm btn-warning"
                                                    title="Refresh">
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
