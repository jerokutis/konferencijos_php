@extends('layouts.app')

@section('content')
    <h1>{{ __('conferences.page_title') }}</h1>

    <table>
        <thead>
            <tr>
                <th scope="col">{{ __('conferences.title') }}</th>
                <th scope="col">{{ __('conferences.date') }}</th>
                <th scope="col">{{ __('conferences.address') }}</th>
            </tr>
        </thead>
        <tbody>
            @forelse($conferences as $conference)
                <tr>
                    <td>{{ $conference->title }}</td>
                    <td>{{ $conference->conference_date->format('Y-m-d') }}</td>
                    <td>{{ $conference->address }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3">{{ __('$conferences.empty') }}</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
