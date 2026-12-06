@extends('layouts.app')

@section('title', 'Student Sign-in — CampusBites')
@section('body-class', 'auth-body')

@section('content')
    <main class="auth-shell">
        <div class="auth-card">
            <div class="auth-brand">
                <span class="brand-mark"><i class="fa-solid fa-bowl-food" aria-hidden="true"></i></span>
                <span class="auth-brand-name">
                    CampusBites
                    <span>Engineering faculty</span>
                </span>
            </div>

            <h1>Student sign-in</h1>
            <p class="auth-lead">Sign in with your NIM and password. First time here? Your account is created automatically.</p>

            <form action="{{ route('student.login.submit') }}" method="POST">
                @csrf

                <div class="form-field">
                    <label for="student_name">
                        <i class="fa-regular fa-user" aria-hidden="true"></i>
                        Full name <span class="muted" style="font-weight: 400;">(for new accounts)</span>
                    </label>
                    <input id="student_name" type="text" name="student_name"
                           value="{{ old('student_name') }}"
                           placeholder="e.g. Marsha Alya" autofocus>
                </div>

                <div class="form-field">
                    <label for="student_id_number">
                        <i class="fa-regular fa-id-card" aria-hidden="true"></i>
                        Student ID / NIM
                    </label>
                    <input id="student_id_number" type="text" name="student_id_number"
                           value="{{ old('student_id_number') }}"
                           placeholder="e.g. 6625600024" required>
                </div>

                <div class="form-field">
                    <label for="password">
                        <i class="fa-solid fa-lock" aria-hidden="true"></i>
                        Password
                    </label>
                    <input id="password" type="password" name="password"
                           placeholder="At least 6 characters" minlength="6" required>
                </div>

                <button type="submit" class="btn btn-primary btn-block">
                    Sign in / create account
                    <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                </button>
            </form>

            <p class="auth-note">Your order history is private to your account. Use the same NIM and password next time.</p>

            <a href="{{ route('home') }}" class="auth-back">
                <i class="fa-solid fa-arrow-left" aria-hidden="true"></i>
                Back to canteen home
            </a>
        </div>
    </main>
@endsection
