@extends('layouts.app')

@section('title', $conference->title)

@section('content')
    <h1 class="mb-4">{{ $conference->title }}</h1>

    <dl class="mb-4">
        <dt>{{ __('conferences.date') }}</dt>
        <dd class="mb-3">{{ $conference->conference_date->format('Y-m-d') }}</dd>

        <dt>{{ __('conferences.address') }}</dt>
        <dd class="mb-3">{{ $conference->address }}</dd>

        <dt>{{ __('conferences.capacity') }}</dt>
        <dd class="mb-3">{{ $conference->capacity }}</dd>

        <dt>{{ __('conferences.description') }}</dt>
        <dd class="text-break">{{ $conference->description }}</dd>
    </dl>

    <a class="btn btn-outline-secondary" href="{{ route('conferences.index') }}">
        {{ __('conferences.back') }}
    </a>
@endsection
