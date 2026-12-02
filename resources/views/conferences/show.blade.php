@extends('layouts.app')

@section('title', $conference->title)

@section('content')
    <a class="back-link" href="{{ route('conferences.index') }}">{{ __('app.back_to_list') }}</a>

    <article class="surface detail-panel">
        <h1>{{ $conference->title }}</h1>
        <dl class="conference-facts">
            <div>
                <dt>{{ __('app.date') }}</dt>
                <dd><time datetime="{{ $conference->conference_date->toDateString() }}">{{ $conference->conference_date->isoFormat('LL') }}</time></dd>
            </div>
            <div>
                <dt>{{ __('app.address') }}</dt>
                <dd>{{ $conference->address }}</dd>
            </div>
            <div>
                <dt>{{ __('app.participant_count') }}</dt>
                <dd>{{ $conference->participant_count }}</dd>
            </div>
        </dl>
        <h2>{{ __('app.description') }}</h2>
        <p class="conference-description">{{ $conference->description }}</p>

        @auth
            <div class="form-actions">
                <a class="btn btn-primary" href="{{ route('conferences.edit', $conference) }}">{{ __('app.edit') }}</a>
                @include('conferences.delete-button')
            </div>
        @endauth
    </article>

    @auth
        @include('conferences.delete-modal')
    @endauth
@endsection
