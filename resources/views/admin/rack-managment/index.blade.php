@extends('admin.layout.layout')
@section('content')
    <section class="content home">
        <div class="block-header">
            <div class="row">
                <div class="col-lg-7 col-md-6 col-sm-12">
                    <h2>Rack Management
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
                        <li class="breadcrumb-item"><a href="javascript:void(0);">Rack Management</a></li>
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
                            <h2>{{ isset($rack_managment) ? 'Edit Rack Management' : 'Add New Rack Management' }}</h2>
                        </div>
                        <div class="p-3">
                            <form
                                action="{{ isset($rack_managment) ? route('rack-managment.update', $rack_managment->id) : route('rack-managment.store') }}"
                                method="POST" class="new-added-form">

                                @csrf
                                @if (isset($rack_managment))
                                    @method('PUT')
                                @endif

                                <div class="row">

                                    <!-- Area -->
                                    <div class="col-4 form-group">
                                        <label>Area</label>
                                        <select name="area" class="form-control">
                                            <option value="">Select an Option</option>
                                            @foreach ($areadetails as $area)
                                                <option value="{{ $area->id }}"
                                                    {{ isset($rack_managment) && $rack_managment->area == $area->id ? 'selected' : '' }}>
                                                    {{ $area->library_area }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <!-- Rack Name -->
                                    <div class="col-4 form-group">
                                        <label>Rack Name</label>
                                        <input type="text" name="rack"
                                            value="{{ old('rack', $rack_managment->rack ?? '') }}" class="form-control"
                                            required>
                                    </div>

                                    <!-- Rack Description -->
                                    <div class="col-4 form-group">
                                        <label>Rack Description</label>
                                        <textarea name="des" class="form-control">{{ old('des', $rack_managment->des ?? '') }}</textarea>
                                    </div>

                                    <!-- Buttons -->
                                    <div class="col-12 form-group mg-t-8">
                                        <button type="submit" class="btn btn-primary">
                                            {{ isset($rack_managment) ? 'Update' : 'Submit' }}
                                        </button>

                                        <a href="{{ route('rack-managment.index') }}" class="btn btn-secondary">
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
                            <h2><strong>All</strong> Rack</h2>
                        </div>
                        <div class="body table-responsive">
                            <table class="table table-bordered table-striped table-hover js-basic-example dataTable">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Area </th>
                                        <th>Rack</th>
                                        <th>Rack Description</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($rackdetails as $rack)
                                        <tr>
                                            <td>{{ $rack->id }}</td>
                                            <td>{{ $rack->area }}</td>
                                            <td>{{ $rack->rack }}</td>
                                            <td>{{ $rack->des }}</td>
                                            <td>
                                                <a href="{{ route('rack-managment.edit', $rack->id) }}" 
                                                   class="btn btn-sm btn-primary" title="Edit">
                                                    <i class="zmdi zmdi-edit"></i>
                                                </a>

                                                <form action="{{ route('rack-managment.destroy', $rack->id) }}" 
                                                      method="POST" style="display:inline-block;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger" title="Delete"
                                                            onclick="return confirm('Are you sure you want to delete this subject?')">
                                                        <i class="zmdi zmdi-delete"></i>
                                                    </button>
                                                </form>

                                                <a href="{{ route('rack-managment.index') }}" 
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
