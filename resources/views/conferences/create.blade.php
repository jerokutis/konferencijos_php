@extends('layouts.app')

@section('title', __('conferences.create'))

@section('content')
    <h1 class="mb-4">{{ __('conferences.create') }}</h1>

    <form class="conference-form" action="{{ route('conferences.store') }}" method="POST">
        @csrf

        @include('conferences.partials.fields')

        <button class="btn btn-primary me-3" type="submit">{{ __('conferences.save') }}</button>

        <a class="btn btn-outline-secondary" href="{{ route('conferences.index') }}">
            {{ __('conferences.cancel') }}
        </a>
    </form>
@endsection
