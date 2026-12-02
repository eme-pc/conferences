@extends('layouts.app')

@section('title', __('app.not_found'))

@section('content')
    <h1>{{ __('app.not_found') }}</h1>
    <a class="back-link" href="{{ route('conferences.index') }}">{{ __('app.back_to_list') }}</a>
@endsection
