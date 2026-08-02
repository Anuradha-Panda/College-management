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
                        <li class="breadcrumb-item active">{{ isset($teacher) ? 'Edit' : 'Add' }}</li>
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
            <div class="col-4-xxxl col-12">
                <div class="card height-auto">

                    <div class="header d-flex justify-content-between align-items-center">
                        <h2><strong>Student</strong> Details</h2>
                        <a href="{{ route('student.index') }}" class="btn btn-primary btn-sm">
                            <i class="zmdi zmdi-eye"></i> Back to List
                        </a>
                    </div>

                    <div class="p-3">
                        <div class="row">

                            <div class="mb-3 col-lg-4">
                                <label class="form-label fw-bold">Roll No</label>
                                <p>{{ $student_detail->roll_no }}</p>
                            </div>

                            <div class="mb-3 col-lg-4">
                                <label class="form-label fw-bold">Name</label>
                                <p>{{ $student_detail->name }}</p>
                            </div>

                            <div class="mb-3 col-lg-4">
                                <label class="form-label fw-bold">Mobile</label>
                                <p>{{ $student_detail->mobile }}</p>
                            </div>

                            <div class="mb-3 col-lg-4">
                                <label class="form-label fw-bold">Email</label>
                                <p>{{ $student_detail->email }}</p>
                            </div>

                            <div class="mb-3 col-lg-4">
                                <label class="form-label fw-bold">Category</label>
                                <p>{{ $student_detail->category }}</p>
                            </div>

                            <div class="mb-3 col-lg-4">
                                <label class="form-label fw-bold">Course</label>
                                <p>{{ $student_detail->courses->name ?? '-' }}</p>
                            </div>

                            <div class="mb-3 col-lg-4">
                                <label class="form-label fw-bold">Branch</label>
                                <p>{{ $student_detail->branches->branch ?? '' }}</p>
                            </div>
                            <div class="mb-3 col-lg-4">
                                <label class="form-label fw-bold">Course Type</label>
                                <p>{{ $student_detail->course_type ?? '' }}</p>
                            </div>

                            <div class="mb-3 col-lg-4">
                                <label class="form-label fw-bold">Session</label>
                                <p>{{ $student_detail->academic->name  }}</p>
                            </div>

                            <div class="mb-3 col-lg-4">
                                <label class="form-label fw-bold">Photo</label><br>
                                @if ($student_detail->image)
                                    <img src="{{ asset('storage/' . $student_detail->image) }}" width="120">
                                @else
                                    <p>-</p>
                                @endif
                            </div>

                            <div class="mb-3 col-lg-4">
                                <label class="form-label fw-bold">10th Certificate</label><br>
                                @if ($student_detail->certificate_10th)
                                    <a href="{{ asset('storage/' . $student_detail->certificate_10th) }}" target="_blank">
                                        View File
                                    </a>
                                @else
                                    <p>-</p>
                                @endif
                            </div>

                            <div class="mb-3 col-lg-4">
                                <label class="form-label fw-bold">12th Certificate</label><br>
                                @if ($student_detail->certificate_12th)
                                    <a href="{{ asset('storage/' . $student_detail->certificate_12th) }}" target="_blank">
                                        View File
                                    </a>
                                @else
                                    <p>-</p>
                                @endif
                            </div>

                            <div class="mb-3 col-lg-4">
                                <label class="form-label fw-bold">Graduation Certificate</label><br>
                                @if ($student_detail->graduation_certificate)
                                    <a href="{{ asset('storage/' . $student_detail->graduation_certificate) }}" target="_blank">
                                        View File
                                    </a>
                                @else
                                    <p>-</p>
                                @endif
                            </div>

                            <div class="mb-3 col-lg-4">
                                <label class="form-label fw-bold">10th Marks</label>
                                <p>{{ $student_detail->mark_10th }}%</p>
                            </div>

                            <div class="mb-3 col-lg-4">
                                <label class="form-label fw-bold">12th Marks</label>
                                <p>{{ $student_detail->mark_12th }}%</p>
                            </div>

                            <div class="mb-3 col-lg-4">
                                <label class="form-label fw-bold">Graduation Marks</label>
                                <p>{{ $student_detail->mark_graduation }}</p>
                            </div>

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
                            console.log(data);

                            $.each(data, function(key, value) {
                                // alert('1');
                                $branch.append('<option value="' + value.id + '">' +
                                    value.branch + '</option>');
                            });
                            $branch.selectpicker('refresh');
                        }
                    });
                }
            });
        });
    </script>
@endpush
