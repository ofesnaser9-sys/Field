@extends('layouts.admin')

@section('content')
<h2 class="mb-3">Categories</h2>

<form method="POST" action="{{ route('categories.store') }}" class="panel d-flex gap-2 mb-4">
    @csrf
    <input type="text" name="name" class="form-control" placeholder="Category name" required>
    <button class="btn btn-main">Add</button>
</form>

<div class="panel p-0 overflow-hidden"><div class="table-responsive"><table class="table table-hover">
    <tr><th>#</th><th>Name</th><th>Action</th></tr>
    @forelse ($categories as $category)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $category->name }}</td>
            <td>
                <form method="POST" action="{{ route('categories.destroy', $category) }}"
                      onsubmit="return confirm('Delete this category and its meals?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-outline-danger btn-sm">Delete</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="3" class="text-center">No categories yet.</td></tr>
    @endforelse
</table></div></div>
@endsection