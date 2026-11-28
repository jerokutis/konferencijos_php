@extends('layouts.app')

@section('title', __('conferences.create'))

@section('content')
    <h1>{{ __('conferences.create') }}</h1>

    <form action="{{ route('conferences.store') }}" method="POST">
        @csrf

        @include('conferences.partials.fields')

        <button type="submit">{{ __('conferences.save') }}</button>

        <a href="{{ route('conferences.index') }}">
            {{ __('conferences.cancel') }}
        </a>
    </form>
@endsection
