@extends('layouts.app')

@section('body-class', 'admin-register')

@section('content')
<!-- Admin register full screen background -->
<div class="admin-register-page" style="background-image: url('{{ asset('images/adminlogin.jpg') }}'); background-size: cover; background-position: center; background-attachment: fixed; min-height:100vh; display:flex; justify-content:center; align-items:center;">
    <form method="POST" action="{{ route('admin.register.submit') }}" class="admin-register-form">
        @csrf
        <h2>Admin Register</h2>

        <input type="text" name="name" placeholder="Full Name" required>
        <input type="email" name="email" placeholder="Admin Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <input type="password" name="password_confirmation" placeholder="Confirm Password" required>

        <button type="submit">Register</button>
        <a href="{{ route('admin.login') }}">Already have an account? Login</a>
    </form>
</div>
@endsection
