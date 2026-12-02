<button class="btn btn-outline-danger" type="button" data-bs-toggle="modal" data-bs-target="#delete-conference"
        data-delete-url="{{ route('conferences.destroy', $conference) }}" data-conference-title="{{ $conference->title }}"
        aria-label="{{ __('app.delete') }} – {{ $conference->title }}">{{ __('app.delete') }}</button>
