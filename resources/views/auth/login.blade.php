@extends('layouts.admin')

@section('content')
<div class="row justify-content-center"><div class="col-md-6 col-lg-5">
<form method="POST" action="{{ route('login') }}" class="panel">
    @csrf
    <h2 class="mb-4">Log in</h2>
    <label class="form-label" for="email">Email</label>
    <input id="email" type="email" name="email" class="form-control mb-3" value="{{ old('email') }}" required autofocus>
    <label class="form-label" for="password">Password</label>
    <input id="password" type="password" name="password" class="form-control mb-3" required >
    <label class="d-block mb-3"><input type="checkbox" name="remember" class="form-check-input me-1"> Remember me</label>
    <button class="btn btn-main w-100 py-2">Log in</button>
</form>
</div></div>
@endsection
