<div class="mb-3">
    <label class="form-label" for="title">{{ __('app.title') }}</label>
    <input class="form-control @error('title') is-invalid @enderror" id="title" name="title"
           value="{{ old('title', $conference->title) }}" maxlength="160" required
           @error('title') aria-invalid="true" aria-describedby="title-error" @enderror>
    @error('title')
        <div class="invalid-feedback" id="title-error">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label" for="description">{{ __('app.description') }}</label>
    <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description"
              rows="5" maxlength="5000" required
              @error('description') aria-invalid="true" aria-describedby="description-error" @enderror>{{ old('description', $conference->description) }}</textarea>
    @error('description')
        <div class="invalid-feedback" id="description-error">{{ $message }}</div>
    @enderror
</div>

<div class="row">
    <div class="col-sm-6 mb-3">
        <label class="form-label" for="conference_date">{{ __('app.date') }}</label>
        <input class="form-control @error('conference_date') is-invalid @enderror" id="conference_date"
               name="conference_date" type="date"
               value="{{ old('conference_date', $conference->conference_date?->toDateString()) }}" required
               @error('conference_date') aria-invalid="true" aria-describedby="conference-date-error" @enderror>
        @error('conference_date')
            <div class="invalid-feedback" id="conference-date-error">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-sm-6 mb-3">
        <label class="form-label" for="participant_count">{{ __('app.participant_count') }}</label>
        <input class="form-control @error('participant_count') is-invalid @enderror" id="participant_count"
               name="participant_count" type="number" min="1" max="65535"
               value="{{ old('participant_count', $conference->participant_count) }}" required
               @error('participant_count') aria-invalid="true" aria-describedby="participant-count-error" @enderror>
        @error('participant_count')
            <div class="invalid-feedback" id="participant-count-error">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="mb-3">
    <label class="form-label" for="address">{{ __('app.address') }}</label>
    <input class="form-control @error('address') is-invalid @enderror" id="address" name="address"
           value="{{ old('address', $conference->address) }}" maxlength="255" required
           @error('address') aria-invalid="true" aria-describedby="address-error" @enderror>
    @error('address')
        <div class="invalid-feedback" id="address-error">{{ $message }}</div>
    @enderror
</div>
