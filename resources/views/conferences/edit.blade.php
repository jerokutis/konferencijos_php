@extends('layouts.app')

@section('title', __('conferences.edit'))

@section('content')
    <h1>{{ __('conferences.edit') }}</h1>

    <form
        action="{{ route('conferences.update', $conference) }}"
        method="POST"
    >
        @csrf
        @method('PUT')

        @include('conferences.partials.fields')

        <button type="submit">
            {{ __('conferences.update') }}
        </button>

        <a href="{{ route('conferences.index') }}">
            {{ __('conferences.cancel') }}
        </a>
    </form>
@endsection
