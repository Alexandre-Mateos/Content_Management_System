const modalButtons: NodeListOf<HTMLButtonElement> = document.querySelectorAll('[data-open-modal]');

modalButtons.forEach((button) => {
    button.addEventListener('click', () => {
        const modalId = button.dataset.openModal;

        if (!modalId) {
            return;
        }

        const modal = document.getElementById(modalId);

        if (!(modal instanceof HTMLDialogElement)) {
            return;
        }

        modal.showModal();
    });
});
