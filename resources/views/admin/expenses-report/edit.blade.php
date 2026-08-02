@extends('admin.layout.layout')
@section('content')
    <section class="content home">
        <div class="block-header">
            <div class="row">
                <div class="col-lg-7 col-md-6 col-sm-12">
                    <h2>Expense Report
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
                        <li class="breadcrumb-item"><a href="javascript:void(0);">Expense Report</a></li>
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
                            <h4 class="mb-3 header-title">Edit  Expense Report</h4>

                            <form action="{{ route('expenses-report.update', $expenses_report->id) }}" method="POST"
                                enctype="multipart/form-data">
                                @csrf
                                @method('PUT')

                                <div class="row">

                                    <!-- Vehicle Number -->
                                    <div class="mb-3 col-md-4">
                                        <label class="form-label">Vehicle Number</label>
                                        <select name="vehicle_number" class="form-select" required>
                                            <option value="">Select Vehicle</option>
                                            @foreach ($vehicles as $vehicle)
                                                <option value="{{ $vehicle->vehicle_no }}"
                                                    {{ $expenses_report->vehicle_number == $vehicle->vehicle_no ? 'selected' : '' }}>
                                                    {{ $vehicle->vehicle_no }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <!-- Expense Amount -->
                                    <div class="mb-3 col-md-4">
                                        <label class="form-label">Expense Amount</label>
                                        <input type="number" class="form-control" name="expense_amount"
                                            value="{{ $expenses_report->expense_amount }}" required>
                                    </div>

                                    <!-- Expense Reason -->
                                    <div class="mb-3 col-md-4">
                                        <label class="form-label">Expense Reason</label>
                                        <textarea class="form-control" name="expense_reason" rows="1" required>{{ $expenses_report->expense_reason }}</textarea>
                                    </div>

                                    <!-- Date -->
                                    <div class="mb-3 col-md-4">
                                        <label class="form-label">Date</label>
                                        <input type="date" class="form-control" name="date"
                                            value="{{ $expenses_report->date }}" required>
                                    </div>

                                    <!-- Existing Photo -->
                                    <div class="mb-3 col-md-4">
                                        <label class="form-label">Current Photo</label><br>
                                        @if ($expenses_report->photo)
                                            <img src="{{ asset('storage/' . $expenses_report->photo) }}" width="80"
                                                class="rounded mb-2">
                                        @else
                                            <p>- No Photo -</p>
                                        @endif
                                    </div>

                                    <!-- New Photo Upload -->
                                    <div class="mb-3 col-md-4">
                                        <label class="form-label">Change Photo</label>
                                        <input type="file" class="form-control" name="photo" accept="image/*">
                                        <small class="text-muted">Leave empty to keep the existing photo</small>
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
