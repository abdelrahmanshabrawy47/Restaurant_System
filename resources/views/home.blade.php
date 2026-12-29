@extends('layouts.app')

@section('content')
    <h1 class="mb-4">Restaurant Menu</h1>

    <div class="row">
        @forelse ($meals as $meal)
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="card-title">{{ $meal->name }}</h5>
                        <p class="card-text">
                            Category: {{ $meal->category->name ?? 'Uncategorized' }}
                        </p>
                        <p class="card-text fw-bold">
                            Price: {{ number_format((float) $meal->price, 2) }}
                        </p>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <p>No meals available yet.</p>
            </div>
        @endforelse
    </div>
@endsection
