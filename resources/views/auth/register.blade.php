@extends('layouts.admin')

@section('content')
<div class="row justify-content-center"><div class="col-md-6 col-lg-5">
<form method="POST" action="{{ route('register') }}" class="panel">
    @csrf
    <h2 class="mb-4">Create account</h2>
    <label class="form-label" for="name">Name</label>
    <input id="name" type="text" name="name" class="form-control mb-3" value="{{ old('name') }}" required autofocus>
    <label class="form-label" for="email">Email</label>
    <input id="email" type="email" name="email" class="form-control mb-3" value="{{ old('email') }}" required >
    <label class="form-label" for="password">Password</label>
    <input id="password" type="password" name="password" class="form-control mb-3" required >
    <label class="form-label" for="password_confirmation">Confirm password</label>
    <input id="password_confirmation" type="password" name="password_confirmation" class="form-control mb-3" required >
    <button class="btn btn-main w-100 py-2">Register</button>
</form>
</div></div>
@endsection
