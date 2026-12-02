@extends('layouts.app')

@section('title', __('app.create'))

@section('content')
    <a class="back-link" href="{{ route('conferences.index') }}">{{ __('app.back_to_list') }}</a>
    <section class="surface form-panel">
        <h1>{{ __('app.create') }}</h1>
        <form method="post" action="{{ route('conferences.store') }}">
            @csrf
            @include('conferences.fields')

            <div class="form-actions">
                <button class="btn btn-primary" type="submit">{{ __('app.add') }}</button>
                <a class="btn btn-outline-secondary" href="{{ route('conferences.index') }}">{{ __('app.cancel') }}</a>
            </div>
        </form>
    </section>
@endsection
