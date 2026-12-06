@extends('layouts.app')

@section('title', 'Canteen Owner Sign-in — CampusBites')
@section('body-class', 'auth-body')

@section('content')
    <main class="auth-shell">
        <div class="auth-card auth-card-owner">
            <div class="auth-brand">
                <span class="brand-mark"><i class="fa-solid fa-store" aria-hidden="true"></i></span>
                <span class="auth-brand-name">
                    CampusBites
                    <span>Owner portal</span>
                </span>
            </div>

            <h1>Canteen owner sign-in</h1>
            <p class="auth-lead">Use your stall username and private password to manage orders, stock, menus, and reports.</p>

            <form action="{{ route('owner.login.submit') }}" method="POST">
                @csrf

                <div class="form-field">
                    <label for="username">
                        <i class="fa-solid fa-user-tie" aria-hidden="true"></i>
                        Owner username
                    </label>
                    <input id="username" type="text" name="username"
                           value="{{ old('username') }}"
                           list="owner-usernames"
                           placeholder="e.g. kantin-pojok" required autofocus>
                    <datalist id="owner-usernames">
                        @foreach ($canteens as $canteen)
                            <option value="{{ $canteen->owner_username }}">{{ $canteen->name }}</option>
                        @endforeach
                    </datalist>
                </div>

                <div class="form-field">
                    <label for="password">
                        <i class="fa-solid fa-lock" aria-hidden="true"></i>
                        Owner password
                    </label>
                    <input id="password" type="password" name="password" placeholder="Enter your password" required>
                </div>

                <button type="submit" class="btn btn-primary btn-block">
                    Sign in
                    <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                </button>
            </form>

            <p class="auth-note">Passwords are stored securely with bcrypt hashing.</p>

            <a href="{{ route('home') }}" class="auth-back">
                <i class="fa-solid fa-arrow-left" aria-hidden="true"></i>
                Back to canteen home
            </a>
        </div>
    </main>
@endsection
