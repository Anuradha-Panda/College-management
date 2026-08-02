@extends('admin.layout.layout')
@section('content')
<section class="content home">
    <div class="block-header">
        <div class="row">
            <div class="col-lg-7 col-md-6 col-sm-12">
                <h2>Student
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
                    <li class="breadcrumb-item"><a href="javascript:void(0);">Student</a></li>
                    <li class="breadcrumb-item active">{{ isset($student) ? 'Edit' : 'Add' }}</li>
                </ul>
            </div>
        </div>
    </div>
    @if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif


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
                        <h2><strong>Edit</strong> Students</h2>
                        <a href="{{ route('student.index') }}" class="btn btn-primary btn-sm">
                            <i class="zmdi zmdi-plus"></i> View
                        </a>
                    </div>
                    <div class="header">
                        <h2>{{ isset($student) ? 'Edit Student' : 'Add New Student' }}</h2>
                    </div>
                    <div class="p-3">
                        <form action="{{ route('student.update', $student->id) }}" method="post" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <div class="row">

                                <div class="mb-3 col-lg-4">
                                    <label class="form-label">Roll No</label>
                                    <input type="text" class="form-control" name="roll_no" , value="{{old('roll_no', $student->roll_no) }}">
                                </div>

                                <div class="mb-3 col-lg-4">
                                    <label class="form-label">Name</label>
                                    <input type="text" class="form-control" name="name" value="{{old('name', $student->name) }}">
                                </div>

                                <div class="mb-3 col-lg-4">
                                    <label class="form-label">Mobile</label>
                                    <input type="text" class="form-control" name="mobile" value="{{old('mobile', $student->mobile) }}">
                                </div>

                                <div class="mb-3 col-lg-4">
                                    <label class="form-label">Email</label>
                                    <input type="email" class="form-control" name="email" value="{{old('email', $student->email) }}">
                                </div>

                                <div class="mb-3 col-lg-4">
                                    <label class="form-label">Category</label>
                                    <select name="category" class="form-select">
                                        <option value="">Select Option</option>
                                        <option value="General" {{ old('category') == 'General' ? 'selected' : '' }}>General</option>
                                        <option value="SC" {{ old('category') == 'SC' ? 'selected' : '' }}>SC</option>
                                        <option value="ST" {{ old('category') == 'ST' ? 'selected' : '' }}>ST</option>
                                        <option value="OBC" {{ old('category') == 'OBC' ? 'selected' : '' }}>OBC</option>
                                    </select>
                                </div>

                                <div class="mb-3 col-lg-4">
                                    <label class="form-label">Course Name</label>
                                    <select name="course_id" class="form-control">
                                        <option value="">Select Course</option>
                                        @foreach($courses as $course)
                                        <option value="{{ $course->id }}"
                                            {{ $student->course_id == $course->id ? 'selected' : '' }}>
                                            {{ $course->name }}
                                        </option>
                                        @endforeach
                                    </select>

                                </div>

                                <div class="mb-3 col-lg-4">
                                    <label class="form-label">Branch</label>
                                    <select name="branch" id="branch" class="form-select">
                                        <option value="">Select Option</option>
                                    </select>
                                </div>

                                <div class="mb-3 col-lg-4">
                                    <label class="form-label">Course Type</label>
                                    <select name="course_type" class="form-control">
                                        <option value="">Select Type</option>
                                        <option value="regular"
                                            {{ $student->course_type == 'regular' ? 'selected' : '' }}>
                                            Regular
                                        </option>
                                        <option value="lateral"
                                            {{ $student->course_type == 'lateral' ? 'selected' : '' }}>
                                            Lateral
                                        </option>
                                    </select>

                                </div>

                                <div class="mb-3 col-lg-4">
                                    <label class="form-label">Session</label>
                                    <select name="academin_year" class="form-select">
                                        <option value="">Select Option</option>
                                        @foreach ($academic_years as $academy)
                                        <option value="{{ $academy->id }}" {{ old('academin_year', $student->academin_year ?? '') == $academy->id ? 'selected' : '' }}>{{ $academy->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="mb-3 col-lg-4">
                                    <label class="form-label">Photo</label>
                                    <input type="file" class="form-control" name="image">
                                    @if (isset($student) && $student->image)
                                    <img src="{{ asset('storage/' . $student->image) }}" alt="Photo"
                                        class="mt-2 rounded" height="80">
                                    @endif
                                </div>

                                <div class="mb-3 col-lg-4">
                                    <label class="form-label">10th Certificate</label>
                                    <input type="file" class="form-control" name="certificate_10th">
                                    @if (isset($student) && $student->certificate_10th)
                                    <img src="{{ asset('storage/' . $student->certificate_10th) }}" alt="Photo"
                                        class="mt-2 rounded" height="80">
                                    @endif
                                </div>

                                <div class="mb-3 col-lg-4">
                                    <label class="form-label">12th Certificate</label>
                                    <input type="file" class="form-control" name="certificate_12th">
                                    @if (isset($student) && $student->certificate_12th)
                                    <img src="{{ asset('storage/' . $student->certificate_12th) }}" alt="Photo"
                                        class="mt-2 rounded" height="80">
                                    @endif
                                </div>

                                <div class="mb-3 col-lg-4">
                                    <label class="form-label">Graduation Certificate</label>
                                    <input type="file" class="form-control" name="graduation_certificate">
                                    @if (isset($student) && $student->graduation_certificate)
                                    <img src="{{ asset('storage/' . $student->graduation_certificate) }}" alt="Photo"
                                        class="mt-2 rounded" height="80">
                                    @endif
                                </div>

                                <div class="mb-3 col-lg-4">
                                    <label class="form-label">Mark Secured in 10th</label>
                                    <input type="text" class="form-control" placeholder="In %" name="mark_10th" value="{{old('mark_10th', $student->mark_10th) }}">
                                </div>

                                <div class="mb-3 col-lg-4">
                                    <label class="form-label">Mark Secured in 12th</label>
                                    <input type="text" class="form-control" placeholder="In %" name="mark_12th" value="{{old('mark_12th', $student->mark_12th) }}">
                                </div>

                                <div class="mb-3 col-lg-4">
                                    <label class="form-label">Mark Secured in Graduation</label>
                                    <input type="text" class="form-control" placeholder="In % or CGPA"
                                        name="mark_graduation" value="{{old('mark_graduation', $student->mark_graduation) }}">
                                </div>
                                <div class="mb-3 col-lg-4">
                                    <label class="form-label">Total Fee</label>
                                    <input type="text" class="form-control" placeholder="Total Fee"
                                        name="total_fee" id="total_fee" value="" readonly>
                                </div>

                                <div class="mb-3 col-lg-12">
                                    <button type="submit" class="btn btn-primary">Submit</button>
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

@push('scripts')
<script>
    $(document).ready(function() {
        $('#course_id').on('change', function() {
            var courseId = $(this).val();
            var $branch = $('#branch');
            $branch.empty().append('<option value="">Select Section</option>');

            if (courseId) {
                $.ajax({
                    url: "{{ route('admin.Fetchsections') }}",
                    type: "POST",
                    data: {
                        _token: "{{ csrf_token() }}",
                        course_id: courseId
                    },
                    dataType: "json",
                    success: function(data) {
                        $.each(data, function(key, value) {
                            $branch.append(
                                '<option value="' + value.id + '">' +
                                value.branch + '</option>'
                            );
                        });
                        $branch.selectpicker('refresh');
                    }
                });
            }

            var courseType = $('#course_type');
            courseType.empty().append('<option value="">Select Type</option>');

            if (courseId == 1 || courseId == 3) {
                courseType.append('<option value="regular">Regular</option>');
                courseType.append('<option value="lateral">Lateral</option>');
            }
            courseType.selectpicker('refresh');
        });
    });

    $(document).ready(function() {

        $('#course_id').on('change', function() {
            let courseId = $(this).val();
            $('#total_fee').val('');

            if (courseId == 2) {
                $.ajax({
                    url: '/admin/student/mba-total-fee/' + courseId,
                    type: "GET",
                    success: function(res) {
                        $('#total_fee').val(res.total_fee);
                    },
                    error: function() {
                        $('#total_fee').val('0');
                    }
                });
            }
        });

        $('#course_id').on('change', function() {
            let courseId = $(this).val();
            $('#total_fee').val('');

            if (courseId == 4) {
                $.ajax({
                    url: '/admin/student/plus-two-total-fee/' + courseId,
                    type: "GET",
                    success: function(res) {
                        $('#total_fee').val(res.total_fee);
                    },
                    error: function() {
                        $('#total_fee').val('0');
                    }
                });
            }
        });

    });
</script>
@endpush