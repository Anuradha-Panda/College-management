@extends('admin.layout.layout')
@section('content')
    <section class="content home">
        <div class="block-header">
            <div class="row">
                <div class="col-lg-7 col-md-6 col-sm-12">
                    <h2>Area Management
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
                        <li class="breadcrumb-item"><a href="javascript:void(0);">Area Management</a></li>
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
                            <h2>{{ isset($area_managment) ? 'Edit Area Management' : 'Add New Area Management' }}</h2>
                        </div>
                        <div class="p-3">
                            <form
                                action="{{ isset($area_managment) ? route('area-managment.update', $area_managment->id) : route('area-managment.store') }}"
                                method="POST" class="new-added-form">

                                @csrf
                                @if (isset($area_managment))
                                    @method('PUT')
                                @endif

                                <div class="row">

                                    <!-- Area Name -->
                                    <div class="col-6 form-group">
                                        <label>Area Name *</label>
                                        <input type="text" name="library_area"
                                            value="{{ old('library_area', $area_managment->library_area ?? '') }}"
                                            class="form-control" required>
                                    </div>

                                    <!-- Area Description -->
                                    <div class="col-6 form-group">
                                        <label>Area Description</label>
                                        <textarea name="area_des" class="form-control">{{ old('area_des', $area_managment->area_des ?? '') }}</textarea>
                                    </div>

                                    <!-- Submit Button -->
                                    <div class="col-6 form-group mg-t-8">
                                        <button type="submit" class="btn btn-raised btn-round btn-primary">
                                            {{ isset($area) ? 'Update' : 'Submit' }}
                                        </button>

                                        <a href="{{ route('area-managment.index') }}"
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
                            <h2><strong>All</strong> Area</h2>
                        </div>
                        <div class="body table-responsive">
                            <table class="table table-bordered table-striped table-hover js-basic-example dataTable">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Area Name </th>
                                        <th>Area Description</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($areadetails as $area)
                                        <tr>
                                            <td>{{ $area->id }}</td>
                                            <td>{{ $area->library_area }}</td>
                                            <td>{{ $area->area_des }}</td>
                                            <td>
                                                <a href="{{ route('area-managment.edit', $area->id) }}" 
                                                   class="btn btn-sm btn-primary" title="Edit">
                                                    <i class="zmdi zmdi-edit"></i>
                                                </a>

                                                <form action="{{ route('area-managment.destroy', $area->id) }}" 
                                                      method="POST" style="display:inline-block;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger" title="Delete"
                                                            onclick="return confirm('Are you sure you want to delete this subject?')">
                                                        <i class="zmdi zmdi-delete"></i>
                                                    </button>
                                                </form>

                                                <a href="{{ route('area-managment.index') }}" 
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
