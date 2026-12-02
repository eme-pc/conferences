@extends('layouts.app')

@section('title', __('app.directory'))

@section('content')
    <header class="directory-header">
        <div>
            <h1>{{ __('app.directory') }}</h1>
            <p>{{ __('app.directory_description') }}</p>
        </div>
        @auth
            <a class="btn btn-primary" href="{{ route('conferences.create') }}">{{ __('app.create') }}</a>
        @endauth
    </header>

    @if ($conferences->isEmpty())
        <p class="surface empty-state">{{ __('app.empty') }}</p>
    @else
        <ul class="conference-list list-unstyled" role="list">
            @foreach ($conferences as $conference)
                <li class="surface conference-row">
                    <time class="date-tile" datetime="{{ $conference->conference_date->toDateString() }}">
                        <span class="date-month">{{ $conference->conference_date->isoFormat('MMM') }}</span>
                        <span class="date-day">{{ $conference->conference_date->format('d') }}</span>
                        <span class="date-year">{{ $conference->conference_date->format('Y') }}</span>
                    </time>
                    <div class="conference-summary">
                        <h2>{{ $conference->title }}</h2>
                        <p>{{ $conference->address }}</p>
                    </div>
                    <div class="conference-actions">
                        <a class="btn btn-outline-secondary" href="{{ route('conferences.show', $conference) }}"
                           aria-label="{{ __('app.view') }} – {{ $conference->title }}">{{ __('app.view') }}</a>
                        @auth
                            <a class="btn btn-outline-secondary" href="{{ route('conferences.edit', $conference) }}"
                               aria-label="{{ __('app.edit') }} – {{ $conference->title }}">{{ __('app.edit') }}</a>
                            @include('conferences.delete-button')
                        @endauth
                    </div>
                </li>
            @endforeach
        </ul>
    @endif

    @auth
        @include('conferences.delete-modal')
    @endauth
@endsection
