@extends('layouts.app')

@section('title', __('app.session_expired'))

@section('content')
    <h1>{{ __('app.session_expired') }}</h1>
    <a class="back-link" href="{{ route('login') }}">{{ __('app.retry_login') }}</a>
@endsection
