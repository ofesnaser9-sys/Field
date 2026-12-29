@extends('layouts.admin')

@section('content')
<div class="hero mb-5">
    <h1>Good food, made fresh</h1>
    <p class="fs-5 mb-0 position-relative">Pick your next favourite meal.</p>
</div>
<h2 class="mb-4">Our menu</h2>
<div class="row g-4">
    @forelse ($meals as $meal)
        <div class="col-sm-6 col-lg-4">
            <div class="dish" style="--c: {{ ['#e5383b', '#0f9d75', '#7b2cbf', '#d9660b'][$meal->category_id % 4] }}">
                <div class="top"><h3 class="fw-bold">{{ $meal->name }}</h3></div>
                <div class="foot">
                    <span class="tag">{{ $meal->category->name }}</span>
                    <span class="price">{{ $meal->price }} <small class="fs-6">EGP</small></span>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12"><div class="panel text-center">No meals available yet.</div></div>
    @endforelse
</div>
@endsection
