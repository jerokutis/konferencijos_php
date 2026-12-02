@extends('layouts.app')

@section('content')
    <h1>{{ __('conferences.page_title') }}</h1>

    @auth
        <p class="text-end">
            <a class="btn btn-primary" href="{{ route('conferences.create') }}">
                {{ __('conferences.create') }}
            </a>
        </p>
    @endauth
    <table class="table table-bordered align-middle">
        <thead>
        <tr>
            <th scope="col">{{ __('conferences.title') }}</th>
            <th scope="col">{{ __('conferences.date') }}</th>
            <th scope="col">{{ __('conferences.address') }}</th>
            <th scope="col">{{ __('conferences.actions') }}</th>
        </tr>
        </thead>
        <tbody>
        @forelse($conferences as $conference)
            <tr>
                <td>{{ $conference->title }}</td>
                <td>{{ $conference->conference_date->format('Y-m-d') }}</td>
                <td>{{ $conference->address }}</td>
                <td class="text-nowrap">
                    <a class="btn btn-outline-primary btn-sm me-3" href="{{ route('conferences.show', $conference) }}">
                        {{ __('conferences.view') }}
                    </a>

                    @auth
                        <a class="btn btn-outline-secondary btn-sm me-3" href="{{ route('conferences.edit', $conference) }}">
                            {{ __('conferences.edit') }}
                        </a>

                        <button
                            type="button"
                            class="btn btn-danger btn-sm"
                            data-bs-toggle="modal"
                            data-bs-target="#delete-modal-{{ $conference->id }}"
                        >
                            {{ __('conferences.delete') }}
                        </button>
                    @endauth
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="4">{{ __('conferences.empty') }}</td>
            </tr>
        @endforelse
        </tbody>
    </table>

    @auth
        @foreach($conferences as $conference)
            @include('conferences.partials.delete-modal')
        @endforeach
    @endauth
@endsection
