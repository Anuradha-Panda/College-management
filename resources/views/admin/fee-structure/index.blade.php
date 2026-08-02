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

                <h4 class="mb-3">All Fee Structure Items</h4>

                <table class="table table-bordered table-striped">
                    <thead style="background:#a255c0; color:white;">
                        <tr>
                            <th>#</th>
                            <th>Course Name</th>
                            <th>Total Fee Items</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($courses as $i => $course)
                            <tr>
                                <td>{{ $i + 1 }}</td>
                                <td>{{ $course->name }}</td>
                                <td><strong>{{ $course->fee_items_count }}</strong></td>
                                <td>
                                    <a href="{{ route('fee-structure.show', $course->id) }}" class="btn btn-info btn-sm">
                                        View Details
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>


            </div>
        </div>

    </section>

@endsection
