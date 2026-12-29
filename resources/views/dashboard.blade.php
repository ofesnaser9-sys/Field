@extends('layouts.admin')

@section('content')
<h2 class="mb-4">Welcome, {{ auth()->user()->name }}</h2>
<div class="row g-4">
    <div class="col-md-6"><a class="stat" style="--c:#7b2cbf" href="{{ route('categories.index') }}"><b>{{ \App\Models\Category::count() }}</b>Categories</a></div>
    <div class="col-md-6"><a class="stat" style="--c:#0f9d75" href="{{ route('meals.index') }}"><b>{{ \App\Models\Meal::count() }}</b>Meals</a></div>
</div>
@endsection
