@extends('admin.layout.layout')
@section('content')
    <section class="content home">
        <div class="block-header">
            <div class="row">
                <div class="col-lg-7 col-md-6 col-sm-12">
                    <h2>Drivers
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
                        <li class="breadcrumb-item"><a href="javascript:void(0);">Drivers</a></li>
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
                        <div class="card-body">
                            <h4 class="mb-3 header-title">Edit Driver</h4>

                            <form action="{{ route('driver.update', $edit_driver->id) }}" method="post"
                                enctype="multipart/form-data">
                                @csrf
                                @method('PUT')

                                <div class="row">

                                    <!-- Name -->
                                    <div class="mb-3 col-md-4">
                                        <label class="form-label">Driver Name</label>
                                        <input type="text" class="form-control" name="name"
                                            value="{{ $edit_driver->name }}" placeholder="Full Name" required>
                                    </div>

                                    <!-- Phone -->
                                    <div class="mb-3 col-md-4">
                                        <label class="form-label">Phone Number</label>
                                        <input type="text" class="form-control" name="phone"
                                            value="{{ $edit_driver->phone }}" placeholder="10-digit mobile number" required>
                                    </div>

                                    <!-- Email -->
                                    <div class="mb-3 col-md-4">
                                        <label class="form-label">Email</label>
                                        <input type="email" class="form-control" name="email"
                                            value="{{ $edit_driver->email }}" placeholder="example@domain.com">
                                    </div>

                                    <!-- License Number -->
                                    <div class="mb-3 col-md-4">
                                        <label class="form-label">License Number</label>
                                        <input type="text" class="form-control" name="license_number"
                                            value="{{ $edit_driver->license_number }}" placeholder="DL-04200123456" required>
                                    </div>

                                    <!-- License Expiry Date -->
                                    <div class="mb-3 col-md-4">
                                        <label class="form-label">License Expiry Date</label>
                                        <input type="date" class="form-control" name="license_expiry"
                                            value="{{ $edit_driver->license_expiry }}" required>
                                    </div>

                                    <!-- Address -->
                                    <div class="mb-3 col-md-4">
                                        <label class="form-label">Address</label>
                                        <textarea class="form-control" name="address" rows="1" placeholder="Residential address">{{ $edit_driver->address }}</textarea>
                                    </div>

                                    <!-- Photo Upload -->
                                    <div class="mb-3 col-md-4">
                                        <label class="form-label">Upload New Photo</label>
                                        <input type="file" class="form-control" name="photo" accept="image/*">

                                        @if ($edit_driver->photo)
                                            <img src="{{ asset('uploads/drivers/' . $edit_driver->photo) }}" alt="Driver Photo"
                                                width="70" height="70" class="mt-2 rounded">
                                        @endif
                                    </div>

                                    <!-- Status -->
                                    <div class="mb-3 col-md-4">
                                        <label class="form-label">Status</label>
                                        <select name="status" class="form-select">
                                            <option value="1" {{ $edit_driver->status == 1 ? 'selected' : '' }}>Active
                                            </option>
                                            <option value="0" {{ $edit_driver->status == 0 ? 'selected' : '' }}>Inactive
                                            </option>
                                        </select>
                                    </div>

                                </div>

                                <button type="submit" class="btn btn-primary waves-effect waves-light">Update</button>
                            </form>

                        </div>
                    </div>

                </div>
            </div>

            <!-- Table -->
            {{-- <div class="col-8-xxxl col-12">
                <div class="card height-auto">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="mt-0 header-title">List Of Vehicle</h4>
                            <table class="table table-bordered table-striped table-hover js-basic-example dataTable">
                                <thead>
                                    <tr>
                                        <th>#Sl</th>
                                        <th>Name</th>
                                        <th>Phone</th>
                                        <th>Email</th>
                                        <th>License No</th>
                                        <th>License Expiry</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @php $i = 1; @endphp
                                    @foreach ($all_drivers as $driver)
                                        <tr>
                                            <td>{{ $i }}</td>
                                            <td>{{ $driver->name }}</td>
                                            <td>{{ $driver->phone }}</td>
                                            <td>{{ $driver->email }}</td>
                                            <td>{{ $driver->license_number }}</td>
                                            <td>{{ $driver->license_expiry }}</td>

                                            <td>
                                                @if ($driver->status == 1)
                                                    <span class="badge bg-success">Active</span>
                                                @else
                                                    <span class="badge bg-danger">Inactive</span>
                                                @endif
                                            </td>

                                            <td>
                                                <a href="{{ route('driver.edit', $driver->id) }}"
                                                    class="btn btn-sm btn-primary" title="Edit">
                                                    <i class="zmdi zmdi-edit"></i>
                                                </a>

                                                <form action="{{ route('driver.destroy', $driver->id) }}" method="POST"
                                                    style="display:inline-block;"
                                                    onsubmit="return confirm('Are you sure you want to delete this driver?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger">
                                                        <i class="zmdi zmdi-delete"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                        @php $i++; @endphp
                                    @endforeach
                                </tbody>

                            </table>
                        </div>
                    </div>
                </div>
            </div> --}}
        </div>
    </section>
@endsection
