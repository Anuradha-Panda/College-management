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
                <div class="card height-auto">
                    <div class="card">
                        <div class="header d-flex justify-content-between align-items-center">
                            <h2><strong>All</strong> Agents</h2>
                            <a href="{{ route('agent.index') }}" class="btn btn-primary btn-sm">
                                <i class="zmdi zmdi-plus"></i> View
                            </a>
                        </div>
                        <div class="header">
                            <h2>{{ isset($teacher) ? 'Edit Agent' : 'Add New Agent' }}</h2>
                        </div>
                        <div class="p-3">
                            <form
                                action="{{ isset($teacher) ? route('teacher.update', $teacher->id) : route('agent.store') }}"
                                method="POST" class="new-added-form" enctype="multipart/form-data"> @csrf
                                @if (isset($teacher))
                                    @method('PUT')
                                @endif

                                <div class="row">


                                    <!-- Name -->
                                    <div class="col-lg-4 col-12 form-group">
                                        <label>Name *</label>
                                        <input type="hidden" name="user_type" value="" class="form-control">
                                        <input type="text" name="name" value="{{ old('name', $teacher->name ?? '') }}"
                                            class="form-control" required>
                                    </div>
                                    <!-- Gender -->
                                    <div class="col-lg-4 col-12 form-group">
                                        <label>Gender *</label>
                                        <select name="gender" class="form-control" required>
                                            <option value="">Select Gender</option>
                                            <option value="male"
                                                {{ old('gender', $teacher->gender ?? '') == 'male' ? 'selected' : '' }}>Male
                                            </option>
                                            <option value="female"
                                                {{ old('gender', $teacher->gender ?? '') == 'female' ? 'selected' : '' }}>
                                                Female</option>
                                            <option value="other"
                                                {{ old('gender', $teacher->gender ?? '') == 'other' ? 'selected' : '' }}>
                                                Other</option>
                                        </select>
                                    </div>

                                    <!-- Email -->
                                    <div class="col-lg-4 col-12 form-group">
                                        <label>Email</label>
                                        <input type="email" name="email"
                                            value="{{ old('email', $teacher->email ?? '') }}" class="form-control">
                                    </div>

                                    <!-- Phone -->
                                    <div class="col-lg-4 col-12 form-group">
                                        <label>Phone</label>
                                        <input type="text" name="phone"
                                            value="{{ old('phone', $teacher->phone ?? '') }}" class="form-control">
                                    </div>

                                    <!-- Alternative Phone -->
                                    <div class="col-lg-4 col-12 form-group">
                                        <label>Alternative Phone</label>
                                        <input type="text" name="altr_phone"
                                            value="{{ old('phone', $teacher->altr_phone ?? '') }}" class="form-control">
                                    </div>

                                    <!-- DOB -->
                                    <div class="col-lg-4 col-12 form-group">
                                        <label>Date of Birth</label>
                                        <input type="date" name="dob" value="{{ old('dob', $teacher->dob ?? '') }}"
                                            class="form-control">
                                    </div>

                                    <!-- Address -->
                                    <div class="col-lg-4 col-12 form-group">
                                        <label>Address</label>
                                        <input type="text" name="address"
                                            value="{{ old('address', $teacher->address ?? '') }}" class="form-control">
                                    </div>

                                    <!-- Qualification -->
                                    <div class="col-lg-4 col-12 form-group">
                                        <label>Qualification</label>
                                        <input type="text" name="qualification"
                                            value="{{ old('qualification', $teacher->qualification ?? '') }}"
                                            class="form-control">
                                    </div>

                                    <!-- Experience -->
                                    <div class="col-lg-4 col-12 form-group">
                                        <label>Experience</label>
                                        <input type="text" name="experience"
                                            value="{{ old('experience', $teacher->experience ?? '') }}"
                                            class="form-control">
                                    </div>

                                    <!-- Joining Date -->
                                    <div class="col-lg-4 col-12 form-group">
                                        <label>Joining Date</label>
                                        <input type="date" name="joining_date"
                                            value="{{ old('joining_date', $teacher->joining_date ?? '') }}"
                                            class="form-control">
                                    </div>

                                    <!-- Photo -->
                                    <div class="col-lg-4 col-12 form-group">
                                        <label>Photo</label>
                                        <input type="file" name="photo" class="form-control">
                                        @if (isset($teacher) && $teacher->photo)
                                            <img src="{{ asset('storage/' . $teacher->photo) }}" alt="Photo"
                                                class="mt-2 rounded" height="80">
                                        @endif
                                    </div>

                                    <!-- Adhar Photo -->
                                    <div class="col-lg-4 col-12 form-group">
                                        <label>Adhar Photo</label>
                                        <input type="file" name="adhaar_photo" class="form-control">
                                        @if (isset($teacher) && $teacher->photo)
                                            <img src="{{ asset('storage/' . $teacher->adhaar_photo) }}" alt="Photo"
                                                class="mt-2 rounded" height="80">
                                        @endif
                                    </div>

                                    <!-- Pan Photo -->
                                    <div class="col-lg-4 col-12 form-group">
                                        <label>Pan Photo</label>
                                        <input type="file" name="pan_photo" class="form-control">
                                        @if (isset($teacher) && $teacher->pan_photo)
                                            <img src="{{ asset('storage/' . $teacher->pan_photo) }}" alt="Photo"
                                                class="mt-2 rounded" height="80">
                                        @endif
                                    </div>

                                    <!-- Aadhaar -->
                                    <div class="col-lg-4 col-12 form-group">
                                        <label>Aadhaar Number</label>
                                        <input type="text" name="adhaar_number"
                                            value="{{ old('adhaar_number', $teacher->adhaar_number ?? '') }}"
                                            class="form-control">

                                    </div>

                                    <!-- PAN -->
                                    <div class="col-lg-4 col-12 form-group">
                                        <label>PAN Number</label>
                                        <input type="text" name="pan_number"
                                            value="{{ old('pan_number', $teacher->pan_number ?? '') }}"
                                            class="form-control">

                                    </div>
                                    <!-- Status -->
                                    <div class="col-lg-4 col-12 form-group">
                                        <label>Status</label>
                                        <select name="status" class="form-control">
                                            <option value="1"
                                                {{ old('status', $teacher->status ?? '') == '1' ? 'selected' : '' }}>Active
                                            </option>
                                            <option value="0"
                                                {{ old('status', $teacher->status ?? '') == '0' ? 'selected' : '' }}>
                                                Inactive</option>
                                        </select>
                                    </div><br>
                                    <!-- course -->
                                    <div class="col-lg-12 col-12 form-group mt-4">
                                        <div id="scheduleContainer">
                                            <div class="schedule-entry border rounded p-3 mb-3 bg-light">
                                                <div class="row g-3">

                                                    <div class="col-md-3">
                                                        <label class="form-label fw-bold">Course *</label>
                                                        <select class="form-control" name="course[]" required>
                                                            <option value="">Select Course</option>
                                                            @foreach ($courses as $course)
                                                                <option value="{{ $course->id }}">{{ $course->name }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    </div>

                                                    <div class="col-md-3">
                                                        <label class="form-label fw-bold">Price *</label>
                                                        <input type="number" class="form-control" name="price[]"
                                                            required>
                                                    </div>
                                                </div>

                                                <div class="text-end mt-3">
                                                    <button type="button"
                                                        class="btn btn-danger btn-sm remove-entry">Remove</button>
                                                </div>
                                            </div>

                                        </div>
                                        <div class="text-end mt-3">
                                            <button type="button" class="btn btn-success btn-sm" id="addMoreBtn">+ Add
                                                More</button>
                                        </div>
                                    </div>
                                    </div>

                                </div>

                              
                                <!-- Buttons -->
                                <div class="col-12 form-group mg-t-8">
                                    <button type="submit" class="btn btn-raised btn-round btn-primary">
                                        {{ isset($teacher) ? 'Update' : 'Save' }}
                                    </button>
                                    <a href="{{ route('teacher.create') }}" class="btn btn-raised btn-round">Cancel</a>
                                </div>

                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    @push('scripts')
        <script>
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
        </script>
    @endpush
@endsection
