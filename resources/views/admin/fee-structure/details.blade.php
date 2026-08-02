@extends('admin.layout.layout')

@section('content')

    <section class="content home">

        <h2>Fee Details for: {{ $course->name }}</h2>

        <a href="{{ route('fee-structure.index') }}" class="btn btn-secondary mb-3">
            ← Back
        </a>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Fee Type</th>
                    <th>Level</th>
                    <th>Branch</th>
                    <th>Year/Sem</th>
                    <th>Item</th>
                    <th>Amount</th>
                    <th>Extra</th>
                </tr>
            </thead>

            <tbody>
                @foreach($items as $i => $item)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>{{ ucfirst(str_replace('_', ' ', $item->fee_type)) }}</td>
                        <td>{{ $item->level ?? '-' }}</td>
                        <td>{{ $item->branch ?? '-' }}</td>
                        <td>{{ $item->academic_year ?? '-' }}</td>
                        <td>{{ $item->item_name ?? '-' }}</td>
                        <td>₹ {{ $item->amount ? number_format($item->amount) : '-' }}</td>
                        <td>
                            @if($item->extra)
                                @json($item->extra)
                            @else
                                -
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>

        </table>

    </section>

@endsection
