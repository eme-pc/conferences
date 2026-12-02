@extends('layouts.app')

@section('title', __('app.edit_conference'))

@section('content')
    <a class="back-link" href="{{ route('conferences.index') }}">{{ __('app.back_to_list') }}</a>
    <section class="surface form-panel">
        <h1>{{ __('app.edit_conference') }}</h1>
        <form method="post" action="{{ route('conferences.update', $conference) }}">
            @csrf
            @method('PUT')
            @include('conferences.fields')

            <div class="form-actions">
                <button class="btn btn-primary" type="submit">{{ __('app.save') }}</button>
                <a class="btn btn-outline-secondary" href="{{ route('conferences.show', $conference) }}">{{ __('app.cancel') }}</a>
            </div>
        </form>
    </section>
@endsection
