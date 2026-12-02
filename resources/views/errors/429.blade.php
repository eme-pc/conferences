@extends('layouts.app')

@section('title', __('app.too_many_requests'))

@section('content')
    <h1>{{ __('app.too_many_requests') }}</h1>
    <p>{{ __('app.try_later') }}</p>
    <a class="back-link" href="{{ route('login') }}">{{ __('app.retry_login') }}</a>
@endsection
