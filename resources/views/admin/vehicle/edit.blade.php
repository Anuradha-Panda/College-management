@extends('admin.layout.layout')
@section('content')
    <section class="content home">
        <div class="block-header">
            <div class="row">
                <div class="col-lg-7 col-md-6 col-sm-12">
                    <h2>Vehicles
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
                        <li class="breadcrumb-item"><a href="javascript:void(0);">Vehicles</a></li>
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

            <!-- Form -->
            <div class="col-4-xxxl col-12">
                <div class="card height-auto">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="mb-3 header-title">Edit Vehicle</h4>

                            <form action="{{ route('vehicle.update', $editvechile->id) }}" method="post"
                                enctype="multipart/form-data">
                                @csrf
                                @method('PUT')

                                <div class="row">
                                    <div class="mb-3 col-md-4">
                                        <label class="form-label">Vehicle No</label>
                                        <input type="text" class="form-control" name="vehicle_no"
                                            value="{{ $editvechile->vehicle_no }}" placeholder="OR0AD567">
                                    </div>

                                    <div class="mb-3 col-md-4">
                                        <label class="form-label">Vehicle Sl. No</label>
                                        <input type="text" class="form-control" name="vehicle_sl_no"
                                            value="{{ $editvechile->vehicle_sl_no }}" placeholder="ZEMS-01">
                                    </div>

                                    <div class="mb-3 col-md-4">
                                        <label class="form-label">Total Seat</label>
                                        <input type="number" class="form-control" name="total_seat"
                                            value="{{ $editvechile->total_seat }}" placeholder="seat count">
                                    </div>
                                </div>

                                <button type="submit" class="btn btn-primary waves-effect waves-light">Update</button>
                            </form>

                        </div>
                    </div>
                </div>
            </div>


            <!-- Table -->
            {{-- <div class="col-8-xxxl col-12">
                <div class="card height-auto">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="mt-0 header-title">List Of Vehicle</h4>
                            <table class="table table-bordered table-striped table-hover js-basic-example dataTable">
                                <thead>
                                    <tr>
                                        <th>#Sl</th>
                                        <th>Vehicle NO</th>
                                        <th>Vehicle Sl No</th>
                                        <th>Total Seat</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @php $i = 1; @endphp
                                    @foreach ($allvehicles as $vehicle)
                                        <tr>
                                            <td>{{ $i }}</td>
                                            <td>{{ $vehicle->vehicle_no }}</td>
                                            <td>{{ $vehicle->vehicle_sl_no }}</td>
                                            <td>{{ $vehicle->total_seat }}</td>
                                            <td>
                                                <a href="{{ route('vehicle.edit', $vehicle->id) }}"
                                                    class="btn btn-sm btn-primary" title="Edit">
                                                    <i class="zmdi zmdi-edit"></i>
                                                </a>

                                                <form action="{{ route('vehicle.destroy', $vehicle->id) }}" method="POST"
                                                    style="display:inline-block;"
                                                    onsubmit="return confirm('Are you sure you want to delete this?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger">
                                                        <i class="zmdi zmdi-delete"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                        @php $i++; @endphp
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div> --}}
        </div>
    </section>
@endsection
