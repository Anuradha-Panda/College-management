@extends('admin.layout.layout')

@section('content')
    <style>
        .toggle-switch {
            width: 60px;
            height: 30px;
            background-color: #ccc;
            border-radius: 30px;
            position: relative;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .toggle-switch::after {
            content: '';
            width: 24px;
            height: 24px;
            background-color: #fff;
            border-radius: 50%;
            position: absolute;
            top: 3px;
            left: 3px;
            transition: transform 0.3s;
        }

        .toggle-switch.active {
            background-color: #0d6efd;
        }

        .toggle-switch.active::after {
            transform: translateX(30px);
        }
    </style>

    <section class="content home">

        <div class="block-header">
            <div class="row clearfix">
                <div class="col-lg-7 col-md-6 col-sm-12">
                    <h2>Fee Structure
                        <small class="text-muted">Edit +2 Fee </small>
                    </h2>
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


        <div class="card shadow-lg" style="border-radius: 12px;">
            <div class="header" style="background:#a255c0; color:white; border-radius:12px 12px 0 0;">
                <h3 class="m-0 p-3"><i class="zmdi zmdi-collection-plus"></i> Edit Fee </h3>
            </div>

            <div class="body p-4">
                <form action="{{ route('plus-two-fee-structure.update', $plusTwoFee->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label><strong>Select Course Name *</strong></label>
                            <select name="course_id" class="form-control" required>
                                <option value="">-- Select Course --</option>
                                @foreach ($courses as $course)
                                    <option value="{{ $course->id }}"
                                        {{ old('course_id', $plusTwoFee->course_id ?? '') == $course->id ? 'selected' : '' }}>
                                        {{ $course->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label>Add Id Card Fee</label>
                            <input type="text" name="id_card" class="form-control"
                                value="{{ old('id_card', $plusTwoFee->id_card ?? '') }}">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label>Add Anual Fee</label>
                            <input type="text" name="anual_fee" class="form-control"
                                value="{{ old('anual_fee', $plusTwoFee->anual_fee ?? '') }}">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label>Add Exam Fee</label>
                            <input type="text" name="exam_fee" class="form-control"
                                value="{{ old('exam_fee', $plusTwoFee->exam_fee ?? '') }}">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label>Add Form Fill Up Fee</label>
                            <input type="text" name="form_fill_up_fee" class="form-control"
                                value="{{ old('form_fill_up_fee', $plusTwoFee->form_fill_up_fee ?? '') }}">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label>Add Re Admission Fee</label>
                            <input type="text" name="re_admission_fee" class="form-control"
                                value="{{ old('re_admission_fee', $plusTwoFee->re_admission_fee ?? '') }}">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label>Add Certificate Fee</label>
                            <input type="text" name="certificate_fee" class="form-control"
                                value="{{ old('certificate_fee', $plusTwoFee->certificate_fee ?? '') }}">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label>Add Hostel Fee</label>
                            <input type="text" name="hostel_fee" class="form-control"
                                value="{{ old('hostel_fee', $plusTwoFee->hostel_fee ?? '') }}">
                        </div>
                        <div class="text-center mt-4">
                            <button type="submit" class="btn btn-primary btn-lg"
                                style="padding:10px 40px; border-radius:30px;">
                                <i class="zmdi zmdi-check"></i> Save All Fees
                            </button>
                        </div>
                    </div>
                </form>
            </div>
            <div class="col-8-xxxl col-12">
                <div class="card height-auto">
                    <div class="card">
                        <div class="header">
                            <h2>
                                <strong>All Academic</strong> Years
                            </h2>
                        </div>
                        <div class="body table-responsive">
                            <table class="table table-bordered table-striped table-hover js-basic-example dataTable">
                                <thead>

                                    <tr>
                                        <th>#</th>
                                        <th>Course Name</th>
                                        <th>Anual Fee</th>
                                        <th>Exam Fee</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php $i = 1; @endphp
                                    <tr>
                                        <td>{{ $i++ }}</td>
                                        <td>{{ $plusTwoFee->course->name }}</td>
                                        <td>{{ $plusTwoFee->anual_fee }}</td>
                                        <td>{{ $plusTwoFee->exam_fee }}</td>
                                        <td>
                                            <a href="{{ route('plus_two_fee', $plusTwoFee->id) }}" class="btn btn-info btn-sm"><i
                                                    class="zmdi zmdi-eye"></i>

                                            </a>
                                            <a href="{{ route('plus-two-fee-structure.edit', $plusTwoFee->id) }}"
                                                class="btn btn-sm btn-primary" title="Edit">
                                                <i class="zmdi zmdi-edit"></i>
                                            </a>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </section>
@endsection
