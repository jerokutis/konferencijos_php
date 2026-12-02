@extends('layouts.app')

@section('title', __('auth.login'))

@section('content')
    <h1 class="mb-4">{{ __('auth.login') }}</h1>

    <form class="login-form" action="{{ route('login.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label" for="email">{{ __('auth.email') }}</label>

            <input
                id="email"
                name="email"
                type="email"
                class="form-control @error('email') is-invalid @enderror"
                value="{{ old('email') }}"
                autocomplete="username"
                maxlength="255"
                required
                >

            @error('email')
                <p class="invalid-feedback">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label" for="password">{{ __('auth.password') }}</label>

            <input
                id="password"
                name="password"
                type="password"
                class="form-control @error('password') is-invalid @enderror"
                autocomplete="current-password"
                required
                >

            @error('password')
                <p class="invalid-feedback">{{ $message }}</p>
            @enderror
        </div>

        <button class="btn btn-primary" type="submit">{{ __('auth.login') }}</button>
    </form>
@endsection
