@extends('admin.layout.layout')
@section('content')
    <section class="content home">
        <div class="block-header">
            <div class="row">
                <div class="col-lg-7 col-md-6 col-sm-12">
                    <h2>Staffs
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
                        <li class="breadcrumb-item"><a href="javascript:void(0);">Staffs</a></li>
                        <li class="breadcrumb-item active">List</li>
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

            <!-- Teachers Table -->
            <div class="col-12">
                <div class="card height-auto">
                    <div class="card">
                        <div class="header d-flex justify-content-between align-items-center">
                            <h2><strong>All</strong> Staff</h2>
                            <a href="{{ route('staff.create') }}" class="btn btn-primary btn-sm">
                                <i class="zmdi zmdi-plus"></i> Create
                            </a>
                        </div>


                        <div class="body table-responsive">
                            <table class="table table-bordered table-striped table-hover js-basic-example dataTable">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Photo</th>
                                        <th>Employee ID</th>
                                        <th>Name</th>
                                        <th>Gender</th>
                                        <th>Email</th>
                                        <th>Phone</th>
                                        <th>Experience</th>
                                        <th>Joining Date</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($staffs as $s)
                                        <tr>
                                            <td>{{ $s->id }}</td>
                                            <td>
                                                @if ($s->photo)
                                                    <img src="{{ asset('storage/' . $s->photo) }}" width="50"
                                                        class="rounded">
                                                @else
                                                    -
                                                @endif
                                            </td>
                                            <td>{{ $s->employee_id }}</td>
                                            <td>{{ $s->name }}</td>
                                            <td>{{ $s->gender }}</td>
                                            <td>{{ $s->email ?? '-' }}</td>
                                            <td>{{ $s->phone ?? '-' }}</td>
                                            <td>{{ $s->experience ?? '-' }}</td>
                                            <td>{{ $s->joining_date ?? '-' }}</td>
                                            <td>
                                                @if ($s->status == '1')
                                                    <span class="badge badge-success">Active</span>
                                                @else
                                                    <span class="badge badge-danger">Inactive</span>
                                                @endif
                                            </td>
                                            <td>
                                                <!-- Edit -->
                                                <a href="{{ route('staff.edit', $s->id) }}" class="btn btn-sm btn-primary"
                                                    title="Edit">
                                                    <i class="zmdi zmdi-edit"></i>
                                                </a>

                                                <!-- Delete -->
                                                <form action="{{ route('staff.destroy', $s->id) }}" method="POST"
                                                    style="display:inline-block;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger" title="Delete"
                                                        onclick="return confirm('Are you sure you want to delete this teacher?')">
                                                        <i class="zmdi zmdi-delete"></i>
                                                    </button>
                                                </form>

                                                <!-- Refresh -->
                                                <a href="{{ route('staff_details', $s->id) }}"
                                                    class="btn btn-sm btn-warning" title="View">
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
