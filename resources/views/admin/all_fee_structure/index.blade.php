@extends('admin.layout.layout')

@section('content')
    <section class="content home">

        <div class="block-header">
            <div class="row clearfix">
                <div class="col-lg-7 col-md-6 col-sm-12">
                    <h2>Fee Items List</h2>
                </div>
            </div>
        </div>

        <div class="card shadow">
            <div class="body p-4">

                <h4 class="mb-3">All B.TECH Fee Structure Items</h4>

                <table class="table table-bordered table-striped">
                    <thead style="background:#a255c0; color:white;">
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
                            <td>{{ $btechRegularFees->course->name }}</td>
                            <td>{{ $btechRegularFees->anual_fee }}</td>
                            <td>{{ $btechRegularFees->exam_fee }}</td>
                            <td>
                                <a href="{{ route('btech_fee', $btechRegularFees->id) }}" class="btn btn-info btn-sm">
                                    View Details
                                </a>
                            </td>
                        </tr>
                        <tr>
                            <td>{{ $i++ }}</td>
                            <td>{{ $diplomaRegularFees->course->name }}</td>
                            <td>{{ $diplomaRegularFees->anual_fee }}</td>
                            <td>{{ $diplomaRegularFees->exam_fee }}</td>
                             <td>
                                <a href="{{ route('diploma_fee', $diplomaRegularFees->id) }}" class="btn btn-info btn-sm">
                                    View Details
                                </a>
                            </td>
                        </tr>
                        <tr>
                            <td>{{ $i++ }}</td>
                            <td>{{ $mbaFees->course->name }}</td>
                            <td>{{ $mbaFees->anual_fee }}</td>
                            <td>{{ $mbaFees->exam_fee }}</td>
                             <td>
                                <a href="{{ route('mba_fee', $mbaFees->id) }}" class="btn btn-info btn-sm">
                                    View Details
                                </a>
                            </td>
                        </tr>
                        <tr>
                            <td>{{ $i++ }}</td>
                            <td>{{ $plusTwoFees->course->name }}</td>
                            <td>{{ $plusTwoFees->anual_fee }}</td>
                            <td>{{ $plusTwoFees->exam_fee }}</td>
                             <td>
                                <a href="{{ route('plus_two_fee', $plusTwoFees->id) }}" class="btn btn-info btn-sm">
                                    View Details
                                </a>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </section>
@endsection
