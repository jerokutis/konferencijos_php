@extends('layouts.app')

@section('title', __('auth.login'))

@section('content')
    <h1>{{ __('auth.login') }}</h1>

    <form action="{{ route('login.store') }}" method="POST">
        @csrf

        <div>
            <label for="email">{{ __('auth.email') }}</label>

            <input
                id="email"
                name="email"
                type="email"
                value="{{ old('email') }}"
                autocomplete="username"
                required
                >

            @error('email')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password">{{ __('auth.password') }}</label>

            <input
                id="password"
                name="password"
                type="password"
                autocomplete="current-password"
                required
                >

            @error('password')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <button type="submit">{{ __('auth.login') }}</button>
    </form>
@endsection
