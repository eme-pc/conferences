@extends('layouts.app')

@section('title', __('app.admin_login'))

@section('content')
    <a class="back-link" href="{{ route('conferences.index') }}">{{ __('app.back_to_list') }}</a>
    <section class="surface form-panel login-panel">
        <h1>{{ __('app.admin_login') }}</h1>
        <form method="post" action="{{ route('login.store') }}">
            @csrf

            <div class="mb-3">
                <label class="form-label" for="email">{{ __('app.email') }}</label>
                <input class="form-control @error('email') is-invalid @enderror" id="email" name="email"
                       type="email" value="{{ old('email') }}" autocomplete="username" maxlength="255" required
                       @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
                @error('email')
                    <div class="invalid-feedback" id="email-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label" for="password">{{ __('app.password') }}</label>
                <input class="form-control @error('password') is-invalid @enderror" id="password" name="password"
                       type="password" autocomplete="current-password" maxlength="255" required
                       @error('password') aria-invalid="true" aria-describedby="password-error" @enderror>
                @error('password')
                    <div class="invalid-feedback" id="password-error">{{ $message }}</div>
                @enderror
            </div>

            <button class="btn btn-primary mt-2" type="submit">{{ __('app.login') }}</button>
        </form>
    </section>
@endsection
