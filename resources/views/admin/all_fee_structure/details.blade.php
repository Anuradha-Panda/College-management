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

                <div class="container">
                    <div class="card shadow">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0">Fee Structure Details</h5>
                        </div>

                        <div class="card-body">
                            <table class="table table-bordered">
                                <tr>
                                    <th>Course Name</th>
                                    <td>{{ $mba_fee_detail->course->name }}</td>
                                </tr>

                                {{-- <tr>
                                    <th>Branch</th>
                                    <td>{{ $mbaFees->branch->name }}</td>
                                </tr> --}}

                                <tr>
                                    <th>Annual Fee</th>
                                    <td>₹ {{ number_format($mba_fee_detail->anual_fee) }}</td>
                                </tr>

                                <tr>
                                    <th>Exam Fee</th>
                                    <td>₹ {{ number_format($mba_fee_detail->exam_fee) }}</td>
                                </tr>

                                <tr>
                                    <th>Back Paper Fee</th>
                                    <td>₹ {{ number_format($mba_fee_detail->back_paper_fee) }}</td>
                                </tr>

                                <tr>
                                    <th>Created At</th>
                                    <td>{{ $mba_fee_detail->created_at->format('d M Y') }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>

        </div>
    </div>
</section>
@endsection
