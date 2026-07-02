@extends('layouts.app')

@section('title', 'Sign In - Healthy Bites')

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
            Sign In
        </h1>

        @if ($errors->any())
            <div style="
                background: #fff5f5; 
                border-left: 4px solid #e53e3e; 
                padding: 12px 16px; 
                border-radius: 8px; 
                margin-bottom: 20px; 
                color: #c53030;
                font-size: 0.9rem;
            ">
                <ul style="margin: 0; padding-left: 20px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

        <form method="POST" action="{{ route('login') }}">
            @csrf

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

            <div style="margin-bottom:20px;">
                <label>
                    <input type="checkbox" name="remember">
                    Remember Me
                </label>
            </div>

            <button type="submit" class="btn-primary" style="width:100%;">
                Sign In
            </button>

            <div style="text-align:center;margin-top:20px;">
                <a href="{{ route('register') }}">
                    Don't have an account? Register
                </a>
            </div>

        </form>

    </div>
</div>
@endsection