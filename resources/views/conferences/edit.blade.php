@extends('layouts.app')

@section('title', __('conferences.edit'))

@section('content')
    <h1 class="mb-4">{{ __('conferences.edit') }}</h1>

    <form
        class="conference-form"
        action="{{ route('conferences.update', $conference) }}"
        method="POST"
    >
        @csrf
        @method('PUT')

        @include('conferences.partials.fields')

        <button class="btn btn-primary me-3" type="submit">
            {{ __('conferences.update') }}
        </button>

        <a class="btn btn-outline-secondary" href="{{ route('conferences.index') }}">
            {{ __('conferences.cancel') }}
        </a>
    </form>
@endsection
