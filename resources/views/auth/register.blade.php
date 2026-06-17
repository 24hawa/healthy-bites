@extends('layouts.app')

@section('title', 'Register - Healthy Bites')

@section('content')
<div class="container" style="padding:80px 0;">
    <div style="
        max-width:500px;
        margin:auto;
        background:white;
        padding:40px;
        border-radius:15px;
        box-shadow:0 4px 20px rgba(0,0,0,0.1);
    ">

        <h1 style="
            text-align:center;
            color:#2D5016;
            margin-bottom:30px;
        ">
            Create Account
        </h1>

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="form-group">
                <label>Name</label>
                <input type="text"
                       name="name"
                       value="{{ old('name') }}"
                       required>
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email"
                       name="email"
                       value="{{ old('email') }}"
                       required>
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password"
                       name="password"
                       required>
            </div>

            <div class="form-group">
                <label>Confirm Password</label>
                <input type="password"
                       name="password_confirmation"
                       required>
            </div>

            <button type="submit" class="btn-primary" style="width:100%;">
                Register
            </button>

            <div style="text-align:center;margin-top:20px;">
                <a href="{{ route('login') }}">
                    Already have an account? Sign In
                </a>
            </div>

        </form>

    </div>
</div>
@endsection