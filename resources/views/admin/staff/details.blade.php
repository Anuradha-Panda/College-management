@extends('admin.layout.layout')
@section('content')
    <section class="content home">
        <div class="block-header">
            <div class="row">
                <div class="col-lg-7 col-md-6 col-sm-12">
                    <h2>Staff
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
                        <li class="breadcrumb-item"><a href="javascript:void(0);">Staff</a></li>
                        <li class="breadcrumb-item active">List / Details</li>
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
            <div class="col-12">
                <div class="card height-auto">
                    <div class="card">
                        <div class="header">
                            <h2><strong>Staff Details</strong></h2>
                        </div>

                        <div class="body p-4">

                            <!-- BASIC INFORMATION -->
                            <h4 class="mb-3">Basic Information</h4>

                            <div class="row">
                                {{-- <div class="col-lg-4">
                                    <p><strong>Faculty ID:</strong> {{ $staff->bput_faculty_id }}</p>
                                </div> --}}

                                <div class="col-lg-4">
                                    <p><strong>Employee ID:</strong> {{ $staff->employee_id }}</p>
                                </div>

                                <div class="col-lg-4">
                                    <p><strong>Name:</strong> {{ $staff->name }}</p>
                                </div>
                            </div>

                            <div class="row mt-2">
                                <div class="col-lg-4">
                                    <p><strong>Gender:</strong> {{ ucfirst($staff->gender) }}</p>
                                </div>

                                <div class="col-lg-4">
                                    <p><strong>Email:</strong> {{ $staff->email }}</p>
                                </div>

                                <div class="col-lg-4">
                                    <p><strong>Phone:</strong> {{ $staff->phone }}</p>
                                </div>
                            </div>

                            <div class="row mt-2">
                                <div class="col-lg-4">
                                    <p><strong>Alternative Phone:</strong> {{ $staff->altr_phone }}</p>
                                </div>

                                <div class="col-lg-4">
                                    <p><strong>Date of Birth:</strong> {{ $staff->dob }}</p>
                                </div>

                                <div class="col-lg-4">
                                    <p><strong>Address:</strong> {{ $staff->address }}</p>
                                </div>
                            </div>

                            <hr>

                            <!-- PROFESSIONAL INFO -->
                            <h4 class="mb-3">Professional Information</h4>

                            <div class="row">
                                <div class="col-lg-4">
                                    <p><strong>Qualification:</strong> {{ $staff->qualification }}</p>
                                </div>

                                <div class="col-lg-4">
                                    <p><strong>Experience:</strong> {{ $staff->experience }} Years</p>
                                </div>

                                <div class="col-lg-4">
                                    <p><strong>Joining Date:</strong> {{ $staff->joining_date }}</p>
                                </div>
                            </div>

                            <hr>

                            <!-- DOCUMENT INFO -->
                            <h4 class="mb-3">Identity Information</h4>

                            <div class="row">
                                <div class="col-lg-4">
                                    <p><strong>Aadhaar Number:</strong> {{ $staff->adhaar_number }}</p>
                                </div>

                                <div class="col-lg-4">
                                    <p><strong>PAN Number:</strong> {{ $staff->pan_number }}</p>
                                </div>

                                <div class="col-lg-4">
                                    <p><strong>Status:</strong>
                                        <span class="{{ $staff->status == 1 ? 'text-success' : 'text-danger' }}">
                                            {{ $staff->status == 1 ? 'Active' : 'Inactive' }}
                                        </span>
                                    </p>
                                </div>
                            </div>

                            <hr>

                            <!-- PHOTOS -->
                            <h4 class="mb-3">Uploaded Documents</h4>

                            <div class="row">

                                <div class="col-lg-4">
                                    <p><strong>Photo:</strong></p>
                                    @if ($staff->photo)
                                        <img src="{{ asset('storage/' . $staff->photo) }}" width="120" class="rounded">
                                    @else
                                        <p>No photo uploaded</p>
                                    @endif
                                </div>

                                <div class="col-lg-4">
                                    <p><strong>Aadhaar Photo:</strong></p>
                                    @if ($staff->adhaar_photo)
                                        <img src="{{ asset('storage/' . $staff->adhaar_photo) }}" width="120"
                                            class="rounded">
                                    @else
                                        <p>No Aadhaar photo uploaded</p>
                                    @endif
                                </div>

                                <div class="col-lg-4">
                                    <p><strong>PAN Photo:</strong></p>
                                    @if ($staff->pan_photo)
                                        <img src="{{ asset('storage/' . $staff->pan_photo) }}" width="120"
                                            class="rounded">
                                    @else
                                        <p>No PAN photo uploaded</p>
                                    @endif
                                </div>

                            </div>

                            <hr>

                            <div class="mt-3">
                                <a href="{{ route('staff.create') }}" class="btn btn-primary">Back</a>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
