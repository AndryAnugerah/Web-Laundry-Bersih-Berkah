document.addEventListener('DOMContentLoaded', () => {
    const formInputs = document.querySelectorAll('.form-group input');
    formInputs.forEach(input => {
        toggleHasValue(input);
        input.addEventListener('input', () => {
            toggleHasValue(input);
        });

    });

    function toggleHasValue(input) {
        if (input.value.trim() !== '') {
            input.classList.add('has-value');
        } else {
            input.classList.remove('has-value');
        }
    }
    const searchInput = document.getElementById('searchAdmin');
    const adminRows   = document.querySelectorAll('.admin-row');

    if (searchInput) {
        searchInput.addEventListener('input', () => {
            const keyword = searchInput.value.toLowerCase();

            adminRows.forEach(row => {
                const name  = row.querySelector('input[name="name"]').value.toLowerCase();
                const phone = row.querySelector('input[name="phone"]').value.toLowerCase();

                if (name.includes(keyword) || phone.includes(keyword)) {
                    row.style.display = 'grid';
                } else {
                    row.style.display = 'none';
                }
            });
        });
    }
    const modalOverlay = document.querySelector('.modal-overlay');
    const confirmBtn   = document.querySelector('.btn-danger');
    const cancelBtn    = document.querySelector('.btn-cancel');

    let deleteUrl = '';
    document.querySelectorAll('.btn-delete').forEach(btn => {
        btn.addEventListener('click', e => {
            e.preventDefault();
            deleteUrl = btn.getAttribute('href');

            if (modalOverlay) {
                modalOverlay.style.display = 'flex';
            }
        });
    });
    if (cancelBtn) {
        cancelBtn.addEventListener('click', () => {
            closeModal();
        });
    }
    if (modalOverlay) {
        modalOverlay.addEventListener('click', e => {
            if (e.target === modalOverlay) {
                closeModal();
            }
        });
    }
    if (confirmBtn) {
        confirmBtn.addEventListener('click', () => {
            if (deleteUrl) {
                window.location.href = deleteUrl;
            }
        });
    }
    document.addEventListener('keydown', e => {
        if (e.key === 'Escape') {
            closeModal();
        }
    });

    function closeModal() {
        if (modalOverlay) {
            modalOverlay.style.display = 'none';
        }
        deleteUrl = '';
    }

});
