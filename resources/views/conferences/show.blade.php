@extends('layouts.app')

@section('title', $conference->title)

@section('content')
    <h1>{{ $conference->title }}</h1>

    <dl>
        <dt>{{ __('conferences.date') }}</dt>
        <dd>{{ $conference->conference_date->format('Y-m-d') }}</dd>

        <dt>{{ __('conferences.address') }}</dt>
        <dd>{{ $conference->address }}</dd>

        <dt>{{ __('conferences.description') }}</dt>
        <dd>{{ $conference->description }}</dd>
    </dl>

    <a href="{{ route('conferences.index') }}">
        {{ __('conferences.back') }}
    </a>
@endsection
