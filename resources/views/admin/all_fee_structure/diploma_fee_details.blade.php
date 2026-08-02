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

                <h4 class="mb-3">All Diploma Fee Structure Items</h4>

                <div class="container">
                    <div class="card shadow">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0">Diploma Regular Fee Structure Details</h5>
                        </div>

                        <div class="card-body">
                            <table class="table table-bordered">
                                <tr>
                                    <th>Course Name</th>
                                    <td>{{ $diploma_fee_detail->course->name }}</td>
                                </tr>

                                <tr>
                                    <th>Annual Fee</th>
                                    <td>₹ {{ number_format($diploma_fee_detail->anual_fee) }}</td>
                                </tr>

                                <tr>
                                    <th>Id Card Fee</th>
                                    <td>₹ {{ number_format($diploma_fee_detail->id_card) }}</td>
                                </tr>

                                <tr>
                                    <th>Exam Fee</th>
                                    <td>₹ {{ number_format($diploma_fee_detail->exam_fee) }}</td>
                                </tr>

                                <tr>
                                    <th>Certificate Fee</th>
                                    <td>₹ {{ number_format($diploma_fee_detail->certificate_fee) }}</td>
                                </tr>

                                <tr>
                                    <th>Re- Admission Fee</th>
                                    <td>₹ {{ number_format($diploma_fee_detail->re_admission_fee) }}</td>
                                </tr>


                                 <tr>
                                    <th>Form Fill Up Fee</th>
                                    <td>₹ {{ number_format($diploma_fee_detail->form_fill_up_fee) }}</td>
                                </tr>

                                <tr>
                                    <th>Hostel Fee ( Sc/St )</th>
                                    <td>₹ {{ number_format($diploma_fee_detail->hostel_fee_sc_st) }}</td>
                                </tr>

                                <tr>
                                    <th>Hostel Fee ( other )</th>
                                    <td>₹ {{ number_format($diploma_fee_detail->hostel_fee_other) }}</td>
                                </tr>


                                <tr>
                                    <th>Created At</th>
                                    <td>{{ $diploma_fee_detail->created_at->format('d M Y') }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>

                 <div class="container">
                    <div class="card shadow">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0">Diploma Lateral Fee Structure Details</h5>
                        </div>

                        <div class="card-body">
                            <table class="table table-bordered">
                                
                                <tr>
                                    <th>Annual Fee</th>
                                    <td>₹ {{ number_format($diploma_lateral_fee_detail->lateral_anual_fee) }}</td>
                                </tr>

                                <tr>
                                    <th>Id Card Fee</th>
                                    <td>₹ {{ number_format($diploma_lateral_fee_detail->id_card) }}</td>
                                </tr>
                               
                                <tr>
                                    <th>Back Paper Fee</th>
                                    <td>₹ {{ number_format($diploma_lateral_fee_detail->lateral_back_paper_fee) }}</td>
                                </tr>

                                <tr>
                                    <th>Exam Fee</th>
                                    <td>₹ {{ number_format($diploma_lateral_fee_detail->lateral_exam_fee) }}</td>
                                </tr>

                                <tr>
                                    <th>Certificate Fee</th>
                                    <td>₹ {{ number_format($diploma_lateral_fee_detail->lateral_certificate_fee) }}</td>
                                </tr>

                                <tr>
                                    <th>Re- Admission Fee</th>
                                    <td>₹ {{ number_format($diploma_lateral_fee_detail->lateral_re_admission_fee) }}</td>
                                </tr>


                                 <tr>
                                    <th>Form Fill Up Fee</th>
                                    <td>₹ {{ number_format($diploma_lateral_fee_detail->lateral_form_fill_up_fee) }}</td>
                                </tr>

                                <tr>
                                    <th>Hostel Fee ( Sc/St )</th>
                                    <td>₹ {{ number_format($diploma_lateral_fee_detail->lateral_hostel_fee_sc_st) }}</td>
                                </tr>

                                <tr>
                                    <th>Hostel Fee ( other )</th>
                                    <td>₹ {{ number_format($diploma_lateral_fee_detail->lateral_hostel_fee_other) }}</td>
                                </tr>


                                <tr>
                                    <th>Created At</th>
                                    <td>{{ $diploma_lateral_fee_detail->created_at->format('d M Y') }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>

        </div>
    </div>
</section>
@endsection
