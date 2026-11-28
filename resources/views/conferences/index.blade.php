@extends('layouts.app')

@section('content')
    <h1>{{ __('conferences.page_title') }}</h1>

    @auth
        <p>
            <a href="{{ route('conferences.create') }}">
                {{ __('conferences.create') }}
            </a>
        </p>
    @endauth
    <table>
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
                    <td>
                        <a href="{{ route('conferences.show', $conference) }}">
                            {{ __('conferences.view') }}
                        </a>

                        @auth
                            <a href="{{ route('conferences.edit', $conference) }}">
                                {{ __('conferences.edit') }}
                            </a>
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
@endsection
