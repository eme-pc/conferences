import 'bootstrap/js/dist/modal';

const deleteModal = document.querySelector('#delete-conference');

if (deleteModal) {
    const form = deleteModal.querySelector('form');
    const title = deleteModal.querySelector('[data-modal-conference-title]');
    const cancelButton = deleteModal.querySelector('[data-cancel-delete]');

    deleteModal.addEventListener('show.bs.modal', (event) => {
        form.action = event.relatedTarget.dataset.deleteUrl;
        title.textContent = event.relatedTarget.dataset.conferenceTitle;
    });

    deleteModal.addEventListener('shown.bs.modal', () => {
        cancelButton.focus();
    });
}
