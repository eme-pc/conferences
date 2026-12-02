<div class="modal fade" id="delete-conference" tabindex="-1" aria-labelledby="delete-title"
     aria-describedby="delete-description" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title fs-5" id="delete-title">{{ __('app.confirm_delete') }}</h2>
                <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="{{ __('app.close') }}"></button>
            </div>
            <div class="modal-body" id="delete-description">
                <p class="fw-semibold" data-modal-conference-title></p>
                <p class="mb-0">{{ __('app.confirm_delete_help') }}</p>
            </div>
            <div class="modal-footer">
                <button class="btn btn-outline-secondary" type="button" data-bs-dismiss="modal" data-cancel-delete>
                    {{ __('app.cancel') }}
                </button>
                <form method="post">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger" type="submit">{{ __('app.delete_conference') }}</button>
                </form>
            </div>
        </div>
    </div>
</div>
