@extends('admin.layout.layout')
@section('content')
    <section class="content home">
        <div class="block-header">
            <div class="row">
                <div class="col-lg-7 col-md-6 col-sm-12">
                    <h2>Agents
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
                        <li class="breadcrumb-item"><a href="javascript:void(0);">Agents</a></li>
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
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <!-- Form -->
            <div class="col-4-xxxl col-12">
                <div class="container mt-4">

                    <div class="card shadow-sm border-0">
                        <div class="card-header  text-dark">
                            <h4 class="mb-0">Agent Details</h4>
                        </div>
                        <div class="card-body">

                            <div class="row">

                                <!-- Photo -->
                                <div class="col-md-3 text-center">
                                    <img src="{{ asset('storage/' . $agent->photo) }}" class="rounded shadow" width="180"
                                        height="180" alt="Agent Photo">

                                    <h5 class="mt-3">{{ $agent->name }}</h5>
                                    <span class="badge bg-success">{{ $agent->status == 1 ? 'Active' : 'Inactive' }}</span>
                                </div>

                                <!-- Basic Details -->
                                <div class="col-md-9">

                                    <table class="table table-bordered">
                                        <tbody>
                                            <tr>
                                                <th width="30%">Gender</th>
                                                <td>{{ $agent->gender }}</td>
                                            </tr>
                                            <tr>
                                                <th>Email</th>
                                                <td>{{ $agent->email }}</td>
                                            </tr>
                                            <tr>
                                                <th>Phone</th>
                                                <td>{{ $agent->phone }}</td>
                                            </tr>
                                            <tr>
                                                <th>Alternative Phone</th>
                                                <td>{{ $agent->altr_phone }}</td>
                                            </tr>
                                            <tr>
                                                <th>Date of Birth</th>
                                                <td>{{ $agent->dob }}</td>
                                            </tr>
                                            <tr>
                                                <th>Address</th>
                                                <td>{{ $agent->address }}</td>
                                            </tr>
                                            <tr>
                                                <th>Qualification</th>
                                                <td>{{ $agent->qualification }}</td>
                                            </tr>
                                            <tr>
                                                <th>Experience</th>
                                                <td>{{ $agent->experience }}</td>
                                            </tr>
                                            <tr>
                                                <th>Joining Date</th>
                                                <td>{{ $agent->joining_date }}</td>
                                            </tr>
                                            <tr>
                                                <th>Aadhaar Number</th>
                                                <td>{{ $agent->adhaar_number }}</td>
                                            </tr>
                                            <tr>
                                                <th>PAN Number</th>
                                                <td>{{ $agent->pan_number }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>

                            </div>

                            <hr>

                            <div class="row mt-4">
                                <div class="col-md-4 text-center">
                                    <h6>Aadhaar Photo</h6>
                                    <img src="{{ asset('storage/' . $agent->adhaar_photo) }}" class="rounded shadow"
                                        width="150">
                                </div>

                                <div class="col-md-4 text-center">
                                    <h6>PAN Photo</h6>
                                    <img src="{{ asset('storage/' . $agent->pan_photo) }}" class="rounded shadow"
                                        width="150">
                                </div>
                            </div>

                            <hr>

                            <!-- COURSES & PRICE TABLE -->
                            <h4 class="mt-4 mb-3">Courses & Commission Details</h4>

                            <table class="table table-striped table-bordered">
                                <thead class="table-dark">
                                    <tr>
                                        <th>#</th>
                                        <th>Course Name</th>
                                        <th>Price</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($agent->commissions as $index => $item)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>{{ $item->course->name }}</td>
                                            <td>₹ {{ number_format($item->price) }}</td>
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
    @push('scripts')
        {{-- <script>
            $(document).ready(function() {
                function newScheduleRow() {
                    return `
            <div class="schedule-entry border rounded p-3 mb-3 bg-light">
                <div class="row g-3">

                    <div class="col-md-3">
                        <label class="form-label fw-bold">Subject *</label>
                        <select class="form-control" name="course[]" required>
                            <option value="">Select Subject</option>
                            @foreach ($courses as $course)
                                <option value="{{ $course->id }}">{{ $course->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-bold">Price *</label>
                        <input type="number" class="form-control" name="price[]" required>
                    </div>

                    
                </div>

                <div class="text-end mt-3">
                    <button type="button" class="btn btn-danger btn-sm remove-entry">Remove</button>
                </div>
            </div>`;
                }
                $("#addMoreBtn").click(function() {
                    $("#scheduleContainer").append(newScheduleRow());
                });

                $(document).on("click", ".remove-entry", function() {
                    $(this).closest(".schedule-entry").remove();
                });

            });
        </script> --}}
    @endpush
@endsection
