@extends('layouts.app')

@section('content')
    <h1 class="mb-4">Meals</h1>

    <form method="POST" action="{{ route('meals.store') }}" class="card card-body mb-4">
        @csrf

        <div class="mb-3">
            <label for="meal-name" class="form-label">Meal name</label>
            <input
                type="text"
                id="meal-name"
                name="name"
                value="{{ old('name') }}"
                class="form-control @error('name') is-invalid @enderror"
            >
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="price" class="form-label">Price</label>
            <input
                type="number"
                id="price"
                name="price"
                value="{{ old('price') }}"
                step="0.01"
                min="0"
                class="form-control @error('price') is-invalid @enderror"
            >
            @error('price')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="category_id" class="form-label">Category</label>
            <select
                id="category_id"
                name="category_id"
                class="form-select @error('category_id') is-invalid @enderror"
            >
                <option value="">Select a category</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            @error('category_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">Add Meal</button>
    </form>

    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>Meal name</th>
                    <th>Category name</th>
                    <th>Price</th>
                    <th>Delete action</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($meals as $meal)
                    <tr>
                        <td>{{ $meal->name }}</td>
                        <td>{{ $meal->category->name ?? 'Uncategorized' }}</td>
                        <td>{{ number_format((float) $meal->price, 2) }}</td>
                        <td>
                            <form
                                method="POST"
                                action="{{ route('meals.destroy', $meal) }}"
                                onsubmit="return confirm('Are you sure?')"
                            >
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4">No meals available yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
