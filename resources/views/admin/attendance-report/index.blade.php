@extends('admin.layout.layout')
@section('content')
    <style>
        /* Header Styling */
        .attendance-header {
            background: linear-gradient(135deg, #ff758c, #ff7eb3);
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
            background-color: #ff7eb3;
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
            <form method="GET" class="form-inline d-flex gap-2" action="">
                <input type="date" name="from_date" class="form-control" value="{{ request('from_date') }}" required>
                <input type="date" name="to_date" class="form-control" value="{{ request('to_date') }}" required>
                <select name="employee_type" id="employee_type" class="form-select" required>
                    <option value="">Select Employee Type</option>
                    @foreach ($employeeTypes as $type)
                        <option value="{{ $type->id }}" {{ request('employee_type') == $type->id ? 'selected' : '' }}>
                            {{ $type->name }}
                        </option>
                    @endforeach
                </select>
                <select name="employee_id" id="employee_id" class="form-select">
                    <option value="">Select Employee</option>
                </select>
                <button class="btn btn-filter">
                    <i class="zmdi zmdi-search"></i> Filter
                </button>
            </form>
        </div>

        <div class="card">
            <div class="header">
                <h2><strong>All</strong> Courses</h2>
            </div>
            <div class="body table-responsive">
                <table class="table table-bordered table-striped table-hover js-basic-example dataTable">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($employees as $employee)
                            <tr>
                                <td>{{ $employee->id }}</td>
                                <td>{{ $employee->name }}</td>
                                <td>{{ $employee->email }}</td>
                                <td>{{ $employee->phone }}</td>
                                <td>
                                    <a href="{{ route('course.edit', $employee->id) }}" class="btn btn-sm btn-primary"
                                        title="Edit">
                                        <i class="zmdi zmdi-edit"></i>
                                    </a>

                                    <form action="{{ route('course.destroy', $employee->id) }}" method="POST"
                                        style="display:inline-block;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" title="Delete"
                                            onclick="return confirm('Are you sure you want to delete this subject?')">
                                            <i class="zmdi zmdi-delete"></i>
                                        </button>
                                    </form>

                                    <a href="{{ route('course.index') }}" class="btn btn-sm btn-warning" title="Refresh">
                                        <i class="zmdi zmdi-refresh"></i>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </section>
@endsection
@push('scripts')
    <script>
        $('#employee_type').change(function() {
            let type = $(this).val();
            let section = $('#employee_id'); // Correct variable

            $.ajax({
                url: "{{ route('getEmployeesByType') }}",
                type: "GET",
                data: {
                    employee_type: type
                },

                success: function(response) {

                    section.empty();
                    section.append('<option value="">Select Employee</option>');

                    $.each(response, function(key, employee) {
                        section.append(
                            '<option value="' + employee.id + '">' + employee.name +
                            '</option>'
                        );
                    });
                    section.selectpicker('refresh');
                }
            });
        });
    </script>
@endpush
