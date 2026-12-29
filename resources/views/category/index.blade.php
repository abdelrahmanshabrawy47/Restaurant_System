@extends('layouts.app')

@section('content')
    <h1 class="mb-4">Categories</h1>

    <form method="POST" action="{{ route('categories.store') }}" class="card card-body mb-4">
        @csrf

        <div class="mb-3">
            <label for="name" class="form-label">Category name</label>
            <input
                type="text"
                id="name"
                name="name"
                value="{{ old('name') }}"
                class="form-control @error('name') is-invalid @enderror"
            >
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">Add Category</button>
    </form>

    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>Category ID</th>
                    <th>Category name</th>
                    <th>Delete action</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($data as $category)
                    <tr>
                        <td>{{ $category->id }}</td>
                        <td>{{ $category->name }}</td>
                        <td>
                            <form
                                method="POST"
                                action="{{ route('categories.destroy', $category) }}"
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
                        <td colspan="3">No categories available yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
