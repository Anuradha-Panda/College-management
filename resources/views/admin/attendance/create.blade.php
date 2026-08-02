@extends('admin.layout.layout')
@section('content')
    <style>
        /* Header Styling */
        .attendance-header {
            background: linear-gradient(135deg, #a255c0, #a255c0);
            color: #fff;
            border-radius: 12px;
            padding: 25px 30px;
            margin-bottom: 25px;
            box-shadow: 0 4px 10px rgba(255, 118, 137, 0.3);
        }

        /* Filter Bar */
        .filter-bar {
            background-color: #fff;
            border-radius: 10px;
            padding: 15px 20px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            margin-top: -40px;
            position: relative;
            z-index: 2;
        }

        /* Table Styling */
        .attendance-table {
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        .attendance-table thead {
            background-color: #a255c0;
            color: #fff;
        }

        .attendance-table th,
        .attendance-table td {
            vertical-align: middle !important;
            text-align: center;
            font-size: 14px;
        }

        .attendance-table tbody tr:hover {
            background-color: #fff7fa;
        }

        .badge-success {
            background-color: #28a745 !important;
            font-size: 12px;
            padding: 6px 8px;
            border-radius: 6px;
        }

        .badge-danger {
            background-color: #dc3545 !important;
            font-size: 12px;
            padding: 6px 8px;
            border-radius: 6px;
        }

        .badge-warning {
            background-color: #ffc107 !important;
            color: #000;
            font-size: 12px;
            padding: 6px 8px;
            border-radius: 6px;
        }

        /* Filter Button */
        .btn-filter {
            background: #a255c0;
            border: none;
            color: #fff;
            font-weight: 600;
        }

        .btn-filter:hover {
            background: #a255c0;
        }
    </style>
    <section class="content home">
        <div class="attendance-header d-flex justify-content-between align-items-center flex-wrap">
            <div>
                <h2 class="mb-1">📝 Mark Attendance</h2>
                <small class="text-light">Select Employee Date</small>
            </div>
        </div>

        <div class="filter-bar mb-4">
            <form method="GET" class="form-inline d-flex gap-2" action="{{ route('attendance.index') }}">
                <select name="employee_id" class="form-select" required>
                    <option value="">Select Employee Type</option>
                    @foreach ($employees as $employee)
                        <option value="{{ $employee->id }}">{{ $employee->name }}</option>
                    @endforeach
                </select>

                {{-- <input type="date" name="date" value="" class="form-control" required> --}}
                <button class="btn btn-filter">
                    <i class="zmdi zmdi-search"></i> Filter
                </button>
            </form>
        </div>



        @if ($employeesDatas->count())
            <form method="POST" action="{{ route('attendance.store') }}">
                @csrf
                <input type="hidden" name="user_type" value="{{ isset($request_employee) ? $request_employee : ''  }}">
                <div class="card attendance-table">
                    <div class="body table-responsive">
                        <table class="table table-bordered mb-0">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Employee Type</th>
                                    <th>Employee Name </th>
                                    <th>Present/Absent</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($employeesDatas as $index => $employee)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>
                                            @if ($employee->user_type == 1)
                                                Teacher
                                            @elseif($employee->user_type == 2)
                                                Staff
                                            @elseif($employee->user_type == 3)
                                            SubAdmin
                                            @else
                                               invali user type
                                            @endif
                                        </td>
                                        <td>{{ $employee->name }}</td>
                                        <td>
                                            <select name="attendance[{{ $employee->id }}]" class="form-select"
                                                required>
                                                <option value="P">Present</option>
                                                <option value="A">Absent</option>
                                                <option value="L">Late</option>
                                            </select>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <button class="btn btn-success mt-3">Save Attendance</button>
            </form>
        @endif
    </section>
@endsection
