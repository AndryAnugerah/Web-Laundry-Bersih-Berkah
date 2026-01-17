document.addEventListener('DOMContentLoaded', () => {

    const input = document.getElementById('searchRiwayat');
    const tbody = document.querySelector('.card table tbody');

    if (!input || !tbody) return;

    let debounceTimer = null;

    function fetchRiwayat(keyword = '') {
        const url = keyword
            ? 'riwayat.php?q=' + encodeURIComponent(keyword)
            : 'riwayat.php';

        fetch(url, { credentials: 'same-origin' })
            .then(res => res.text())
            .then(html => {
                const parser = new DOMParser();
                const doc = parser.parseFromString(html, 'text/html');
                const newTbody = doc.querySelector('.card table tbody');

                if (newTbody) {
                    tbody.innerHTML = newTbody.innerHTML;
                }
            })
            .catch(err => {
                console.error('Gagal load riwayat:', err);
            });
    }

    input.addEventListener('input', () => {
        clearTimeout(debounceTimer);

        debounceTimer = setTimeout(() => {
            const keyword = input.value.trim();
            fetchRiwayat(keyword);
        }, 300);
    });

});
