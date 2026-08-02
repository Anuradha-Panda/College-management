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
                            <h4 class="mt-0 mb-4 header-title">Vehicle Expense Report</h4>

                            <div class="content-wrapper">
                                <form method="GET" class="mb-4" style="display:flex; gap:20px; align-items:flex-end;">

                                    <div style="display:flex; flex-direction:column;">
                                        <label style="font-weight:600; margin-bottom:5px;">Start Date</label>
                                        <input type="date" name="start_filter_date" class="form-control"
                                            style="max-width:200px;" value="{{ $startDate }}">
                                    </div>

                                    <div style="display:flex; flex-direction:column;">
                                        <label style="font-weight:600; margin-bottom:5px;">End Date</label>
                                        <input type="date" name="end_filter_date" class="form-control"
                                            style="max-width:200px;" value="{{ $endDate }}">
                                    </div>

                                    <div style="display:flex; flex-direction:column;">
                                        <label class="form-label">Vehicle Number</label>
                                        <select name="vehicle_number" class="form-select">
                                            <option value="">Select an option</option>
                                            @foreach ($vehicles as $vehicle)
                                                <option value="{{ $vehicle->vehicle_no }}"
                                                    {{ $vehicle_number == $vehicle->vehicle_no ? 'selected' : '' }}>
                                                    {{ $vehicle->vehicle_no }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div>
                                        <button type="submit" class="btn btn-primary"
                                            style="height:40px; margin-top:25px;">
                                            Search
                                        </button>
                                    </div>

                                </form>

                               <table class="table table-bordered table-striped table-hover js-basic-example dataTable">
                                    <thead>
                                        <tr>
                                            <th>#Sl</th>
                                            <th>Vehicle NO</th>
                                            <th>Photo</th>
                                            <th>Expense Reason</th>
                                            <th>Date</th>
                                            <th>Expense Amount</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @foreach ($expenses as $expense)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ $expense->vehicle_number }}</td>

                                                <td>
                                                    @if ($expense->photo)
                                                        <img src="{{ asset('storage/' . $expense->photo) }}" width="50"
                                                            class="rounded">
                                                    @else
                                                        -
                                                    @endif
                                                </td>

                                                <td>{{ $expense->expense_reason }}</td>
                                                <td>{{ $expense->date }}</td>
                                                <td>{{ $expense->expense_amount }}</td>

                                                <td>
                                                    <a href="{{ route('expenses-report.edit', $expense->id) }}"
                                                    class="btn btn-sm btn-primary" title="Edit">
                                                    <i class="zmdi zmdi-edit"></i>
                                                </a>

                                                    <form action="{{ route('expenses-report.destroy', $expense->id) }}" method="POST"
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
                                        @endforeach

                                        <tr style="background:#f4f6fa; font-weight:bold;">
                                            <td colspan="4"></td>
                                            <td>Total Expense:</td>
                                            <td>{{ $filter_expense }}</td>
                                            <td></td>
                                        </tr>

                                    </tbody>
                                </table>
                            </div>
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
