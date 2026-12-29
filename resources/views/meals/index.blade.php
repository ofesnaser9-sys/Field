@extends('layouts.admin')

@section('content')
<h2 class="mb-3">Meals</h2>

<form method="POST" action="{{ route('meals.store') }}" class="panel row g-2 mx-0 mb-4">
    @csrf
    <div class="col-md-3">
        <select name="category_id" class="form-select" required>
            <option value="">Choose category</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-4"><input type="text" name="name" class="form-control" placeholder="Meal name" value="{{ old('name') }}" required></div>
    <div class="col-md-3"><input type="number" step="0.01" min="0" name="price" class="form-control" placeholder="Price" value="{{ old('price') }}" required></div>
    <div class="col-md-2"><button class="btn btn-main w-100 h-100">Add</button></div>
</form>

<div class="panel p-0 overflow-hidden"><div class="table-responsive">
<table class="table table-hover">
    <tr><th>Name</th><th>Category</th><th>Price</th><th>Action</th></tr>
    @forelse ($meals as $meal)
        <tr>
            <td>{{ $meal->name }}</td>
            <td><span class="tag">{{ $meal->category->name }}</span></td>
            <td>{{ $meal->price }} EGP</td>
            <td>
                <form method="POST" action="{{ route('meals.destroy', $meal) }}" onsubmit="return confirm('Delete this meal?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-outline-danger btn-sm">Delete</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="4" class="text-center">No meals yet.</td></tr>
    @endforelse
</table>
</div></div>
@endsection
