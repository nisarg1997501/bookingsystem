@extends('layouts.guest')
@section('content')
    <h2>Register</h2>

    @if($errors->any())
        <div class="alert alert-error">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('register') }}">
        @csrf
        <div class="form-group">
            <label>First Name *</label>
            <input type="text" name="first_name" value="{{ old('first_name') }}" required>
        </div>
        <div class="form-group">
            <label>Last Name *</label>
            <input type="text" name="last_name" value="{{ old('last_name') }}" required>
        </div>
        <div class="form-group">
            <label>Email *</label>
            <input type="email" name="email" value="{{ old('email') }}" required>
        </div>
        <div class="form-group">
            <label>Password *</label>
            <input type="password" name="password" required>
        </div>
        <div class="form-group">
            <label>Confirm Password *</label>
            <input type="password" name="password_confirmation" required>
        </div>
        <button type="submit" class="btn">Register</button>
        <div class="text-center">
            Already have account? <a href="{{ route('login') }}">Login</a>
        </div>
    </form>
@endsection