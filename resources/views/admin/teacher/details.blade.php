@extends('admin.layout.layout')
@section('content')
    <section class="content home">
        <div class="block-header">
            <div class="row">
                <div class="col-lg-7 col-md-6 col-sm-12">
                    <h2>Teacher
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
                        <li class="breadcrumb-item"><a href="javascript:void(0);">Teachers</a></li>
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
            <div class="col-12">
                <div class="card height-auto">
                    <div class="card">
                        <div class="header">
                            <h2><strong>Teacher Details</strong></h2>
                        </div>

                        <div class="body p-4">

                            <!-- BASIC INFORMATION -->
                            <h4 class="mb-3">Basic Information</h4>

                            <div class="row">
                                <div class="col-lg-4">
                                    <p><strong>Faculty ID:</strong> {{ $teacher->bput_faculty_id }}</p>
                                </div>

                                <div class="col-lg-4">
                                    <p><strong>Employee ID:</strong> {{ $teacher->employee_id }}</p>
                                </div>

                                <div class="col-lg-4">
                                    <p><strong>Name:</strong> {{ $teacher->name }}</p>
                                </div>
                            </div>

                            <div class="row mt-2">
                                <div class="col-lg-4">
                                    <p><strong>Gender:</strong> {{ ucfirst($teacher->gender) }}</p>
                                </div>

                                <div class="col-lg-4">
                                    <p><strong>Email:</strong> {{ $teacher->email }}</p>
                                </div>

                                <div class="col-lg-4">
                                    <p><strong>Phone:</strong> {{ $teacher->phone }}</p>
                                </div>
                            </div>

                            <div class="row mt-2">
                                <div class="col-lg-4">
                                    <p><strong>Alternative Phone:</strong> {{ $teacher->altr_phone }}</p>
                                </div>

                                <div class="col-lg-4">
                                    <p><strong>Date of Birth:</strong> {{ $teacher->dob }}</p>
                                </div>

                                <div class="col-lg-4">
                                    <p><strong>Address:</strong> {{ $teacher->address }}</p>
                                </div>
                            </div>

                            <hr>

                            <!-- PROFESSIONAL INFO -->
                            <h4 class="mb-3">Professional Information</h4>

                            <div class="row">
                                <div class="col-lg-4">
                                    <p><strong>Qualification:</strong> {{ $teacher->qualification }}</p>
                                </div>

                                <div class="col-lg-4">
                                    <p><strong>Experience:</strong> {{ $teacher->experience }} Years</p>
                                </div>

                                <div class="col-lg-4">
                                    <p><strong>Joining Date:</strong> {{ $teacher->joining_date }}</p>
                                </div>
                            </div>

                            <hr>

                            <!-- DOCUMENT INFO -->
                            <h4 class="mb-3">Identity Information</h4>

                            <div class="row">
                                <div class="col-lg-4">
                                    <p><strong>Aadhaar Number:</strong> {{ $teacher->adhaar_number }}</p>
                                </div>

                                <div class="col-lg-4">
                                    <p><strong>PAN Number:</strong> {{ $teacher->pan_number }}</p>
                                </div>

                                <div class="col-lg-4">
                                    <p><strong>Status:</strong>
                                        <span class="{{ $teacher->status == 1 ? 'text-success' : 'text-danger' }}">
                                            {{ $teacher->status == 1 ? 'Active' : 'Inactive' }}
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
                                    @if ($teacher->photo)
                                        <img src="{{ asset('storage/' . $teacher->photo) }}" width="120" class="rounded">
                                    @else
                                        <p>No photo uploaded</p>
                                    @endif
                                </div>

                                <div class="col-lg-4">
                                    <p><strong>Aadhaar Photo:</strong></p>
                                    @if ($teacher->adhaar_photo)
                                        <img src="{{ asset('storage/' . $teacher->adhaar_photo) }}" width="120"
                                            class="rounded">
                                    @else
                                        <p>No Aadhaar photo uploaded</p>
                                    @endif
                                </div>

                                <div class="col-lg-4">
                                    <p><strong>PAN Photo:</strong></p>
                                    @if ($teacher->pan_photo)
                                        <img src="{{ asset('storage/' . $teacher->pan_photo) }}" width="120"
                                            class="rounded">
                                    @else
                                        <p>No PAN photo uploaded</p>
                                    @endif
                                </div>

                            </div>

                            <hr>

                            <div class="mt-3">
                                <a href="{{ route('teacher.create') }}" class="btn btn-primary">Back</a>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
