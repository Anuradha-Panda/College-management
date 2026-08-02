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
                            <h2><strong>All</strong> Staffs</h2>
                            <a href="{{ route('staff.index') }}" class="btn btn-primary btn-sm">
                                <i class="zmdi zmdi-plus"></i> View
                            </a>
                        </div>
                        <div class="header">
                            <h2>{{ isset($staff) ? 'Edit Staff' : 'Add New Staff' }}</h2>
                        </div>
                        <div class="p-3">
                            <form
                                action="{{ isset($staff) ? route('staff.update', $staff->id) : route('staff.store') }}"
                                method="POST" class="new-added-form" enctype="multipart/form-data"> @csrf
                                @if (isset($staff))
                                    @method('PUT')
                                @endif

                                <div class="row">


                                    <!-- Name -->
                                    <div class="col-lg-4 col-12 form-group">
                                        <label>Name *</label>
                                        <input type="hidden" name="user_type" value="2" class="form-control">
                                        <input type="text" name="name" value="{{ old('name', $staff->name ?? '') }}"
                                            class="form-control" required>
                                    </div>
                                    <!-- Gender -->
                                    <div class="col-lg-4 col-12 form-group">
                                        <label>Gender *</label>
                                        <select name="gender" class="form-control" required>
                                            <option value="">Select Gender</option>
                                            <option value="male"
                                                {{ old('gender', $staff->gender ?? '') == 'male' ? 'selected' : '' }}>Male
                                            </option>
                                            <option value="female"
                                                {{ old('gender', $staff->gender ?? '') == 'female' ? 'selected' : '' }}>
                                                Female</option>
                                            <option value="other"
                                                {{ old('gender', $staff->gender ?? '') == 'other' ? 'selected' : '' }}>
                                                Other</option>
                                        </select>
                                    </div>

                                    <!-- Email -->
                                    <div class="col-lg-4 col-12 form-group">
                                        <label>Email</label>
                                        <input type="email" name="email"
                                            value="{{ old('email', $staff->email ?? '') }}" class="form-control">
                                    </div>

                                    <!-- Phone -->
                                    <div class="col-lg-4 col-12 form-group">
                                        <label>Phone</label>
                                        <input type="text" name="phone"
                                            value="{{ old('phone', $staff->phone ?? '') }}" class="form-control">
                                    </div>

                                    <!-- Alternative Phone -->
                                    <div class="col-lg-4 col-12 form-group">
                                        <label>Alternative Phone</label>
                                        <input type="text" name="altr_phone"
                                            value="{{ old('phone', $staff->altr_phone ?? '') }}" class="form-control">
                                    </div>

                                    <!-- DOB -->
                                    <div class="col-lg-4 col-12 form-group">
                                        <label>Date of Birth</label>
                                        <input type="date" name="dob" value="{{ old('dob', $staff->dob ?? '') }}"
                                            class="form-control">
                                    </div>

                                    <!-- Address -->
                                    <div class="col-lg-4 col-12 form-group">
                                        <label>Address</label>
                                        <input type="text" name="address"
                                            value="{{ old('address', $staff->address ?? '') }}" class="form-control">
                                    </div>

                                    <!-- Qualification -->
                                    <div class="col-lg-4 col-12 form-group">
                                        <label>Qualification</label>
                                        <input type="text" name="qualification"
                                            value="{{ old('qualification', $staff->qualification ?? '') }}"
                                            class="form-control">
                                    </div>

                                    <!-- Experience -->
                                    <div class="col-lg-4 col-12 form-group">
                                        <label>Experience</label>
                                        <input type="text" name="experience"
                                            value="{{ old('experience', $staff->experience ?? '') }}"
                                            class="form-control">
                                    </div>

                                    <!-- Joining Date -->
                                    <div class="col-lg-4 col-12 form-group">
                                        <label>Joining Date</label>
                                        <input type="date" name="joining_date"
                                            value="{{ old('joining_date', $staff->joining_date ?? '') }}"
                                            class="form-control">
                                    </div>

                                    <!-- Photo -->
                                    <div class="col-lg-4 col-12 form-group">
                                        <label>Photo</label>
                                        <input type="file" name="photo" class="form-control">
                                        @if (isset($staff) && $staff->photo)
                                            <img src="{{ asset('storage/' . $staff->photo) }}" alt="Photo"
                                                class="mt-2 rounded" height="80">
                                        @endif
                                    </div>

                                    <!-- Adhar Photo -->
                                    <div class="col-lg-4 col-12 form-group">
                                        <label>Adhar Photo</label>
                                        <input type="file" name="adhaar_photo" class="form-control">
                                        @if (isset($staff) && $staff->photo)
                                            <img src="{{ asset('storage/' . $staff->adhaar_photo) }}" alt="Photo"
                                                class="mt-2 rounded" height="80">
                                        @endif
                                    </div>

                                    <!-- Pan Photo -->
                                    <div class="col-lg-4 col-12 form-group">
                                        <label>Pan Photo</label>
                                        <input type="file" name="pan_photo" class="form-control">
                                        @if (isset($staff) && $staff->pan_photo)
                                            <img src="{{ asset('storage/' . $staff->pan_photo) }}" alt="Photo"
                                                class="mt-2 rounded" height="80">
                                        @endif
                                    </div>

                                    <!-- Aadhaar -->
                                    <div class="col-lg-4 col-12 form-group">
                                        <label>Aadhaar Number</label>
                                        <input type="text" name="adhaar_number"
                                            value="{{ old('adhaar_number', $staff->adhaar_number ?? '') }}"
                                            class="form-control">

                                    </div>

                                    <!-- PAN -->
                                    <div class="col-lg-4 col-12 form-group">
                                        <label>PAN Number</label>
                                        <input type="text" name="pan_number"
                                            value="{{ old('pan_number', $staff->pan_number ?? '') }}"
                                            class="form-control">

                                    </div>
                                    <!-- Status -->
                                    <div class="col-lg-4 col-12 form-group">
                                        <label>Status</label>
                                        <select name="status" class="form-control">
                                            <option value="1"
                                                {{ old('status', $staff->status ?? '') == '1' ? 'selected' : '' }}>Active
                                            </option>
                                            <option value="0"
                                                {{ old('status', $staff->status ?? '') == '0' ? 'selected' : '' }}>
                                                Inactive</option>
                                        </select>
                                    </div>



                                    <!-- Buttons -->
                                    <div class="col-12 form-group mg-t-8">
                                        <button type="submit" class="btn btn-raised btn-round btn-primary">
                                            {{ isset($staff) ? 'Update' : 'Save' }}
                                        </button>
                                        <a href="{{ route('staff.create') }}"
                                            class="btn btn-raised btn-round">Cancel</a>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
