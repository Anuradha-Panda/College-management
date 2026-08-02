@extends('admin.layout.layout')
@section('content')
    <section class="content home">
        <div class="block-header">
            <div class="row">
                <div class="col-lg-7 col-md-6 col-sm-12">
                    <h2>Academic Years
                        <small class="text-muted">Welcome to GIS</small>
                    </h2>
                </div>
                <div class="col-lg-5 col-md-6 col-sm-12">
                    <button class="btn btn-white btn-icon btn-round float-right m-l-10" type="button">
                        <i class="zmdi zmdi-plus"></i>
                    </button>
                    <ul class="breadcrumb float-md-right">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}"><i class="zmdi zmdi-home"></i>
                                GIS</a></li>
                        <li class="breadcrumb-item"><a href="javascript:void(0);">Academic Years</a></li>
                        <li class="breadcrumb-item active">List / Add</li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="row">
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
                            <h2>Add New Academic Year</h2>
                        </div>
                        <div class="p-3">
                            <form
                                action="{{ isset($academicYear) ? route('academic-years.update', $academicYear->id) : route('academic-years.store') }}"
                                method="POST" class="new-added-form">

                                @csrf
                                @if(isset($academicYear))
                                    @method('PUT')
                                @endif

                                <div class="row">
                                    <div class="col-4 form-group">
                                        <label>Year Name *</label>
                                        <input type="text" name="name" value="{{ old('name', $academicYear->name ?? '') }}"
                                            placeholder="e.g. 2023-2024" class="form-control" required>
                                    </div>
                                    <div class="col-4 form-group">
                                        <label>Start Date *</label>
                                        <input type="text" name="start_date"
                                            value="{{ old('start_date', $academicYear->start_date ?? '') }}"
                                            class="form-control datetimepicker" required>
                                    </div>
                                    <div class="col-4 form-group">
                                        <label>End Date *</label>
                                        <input type="text" name="end_date"
                                            value="{{ old('end_date', $academicYear->end_date ?? '') }}"
                                            class="form-control datetimepicker" required>
                                    </div>

                                    <div class="col-6 form-group mg-t-8">
                                        <button type="submit" class="btn btn-raised btn-round btn-primary">
                                            {{ isset($academicYear) ? 'Update' : 'Save' }}
                                        </button>
                                        <a href="{{ route('academic-years.index') }}"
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
                            <h2>
                                <strong>All Academic</strong> Years
                            </h2>
                        </div>
                        <div class="body table-responsive">
                            <table class="table table-bordered table-striped table-hover js-basic-example dataTable">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Year</th>
                                        <th>Start Date</th>
                                        <th>End Date</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($academicYears as $year)
                                        <tr>
                                            <td>{{ $year->id }}</td>
                                            <td>{{ $year->name }}</td>
                                            <td>{{ $year->start_date }}</td>
                                            <td>{{ $year->end_date }}</td>
                                            <td>
                                                <a href="{{ route('academic-years.edit', $year->id) }}" 
                                                class="btn btn-sm btn-primary" title="Edit">
                                                    <i class="zmdi zmdi-edit"></i>
                                                </a>
                                                <form action="{{ route('academic-years.destroy', $year->id) }}" 
                                                    method="POST" style="display:inline-block;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger" title="Delete" 
                                                            onclick="return confirm('Are you sure you want to delete this?')">
                                                        <i class="zmdi zmdi-delete"></i>
                                                    </button>
                                                </form>

                                                <a href="{{ route('academic-years.index') }}" 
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