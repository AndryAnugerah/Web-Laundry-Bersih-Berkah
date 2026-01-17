document.addEventListener('DOMContentLoaded', () => {

    console.log('Admin Orders JS Loaded');

    const filterButtons = document.querySelectorAll('.filter-btn');
    const tbody = document.querySelector('tbody');
    function applyFilter(filter) {

        document.querySelectorAll('tbody tr[data-order-id]').forEach(row => {

            const processStatus  = row.dataset.processStatus;
            const approvalStatus = row.dataset.approvalStatus;

            let show = false;

            if (filter === 'all') show = true;
            if (filter === 'incoming' && processStatus === 'pickup') show = true;
            if (filter === 'pending'  && approvalStatus === 'pending')  show = true;
            if (filter === 'approved' && approvalStatus === 'approved') show = true;
            if (filter === 'declined' && approvalStatus === 'declined') show = true;

            row.style.display = show ? '' : 'none';
        });

        updateGroupVisibility();
    }

    filterButtons.forEach(btn => {
        btn.addEventListener('click', () => {
            filterButtons.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            applyFilter(btn.dataset.filter);
        });
    });
    function groupOrdersByUser() {

        const rows = [...tbody.querySelectorAll('tr[data-order-id]')];
        const groups = {};

        rows.forEach(row => {
            const user = row.children[1].innerText.trim();
            if (!groups[user]) groups[user] = [];
            groups[user].push(row);
        });

        tbody.innerHTML = '';

        Object.entries(groups).forEach(([user, userRows]) => {

            const pendingCount = userRows.filter(
                r => r.dataset.approvalStatus === 'pending'
            ).length;

            const header = document.createElement('tr');
            header.className = 'group-header';
            header.innerHTML = `
                <td colspan="8">
                    <strong>${user}</strong>
                    <span style="margin-left:10px; color:#64748b">
                        (${userRows.length} order • ${pendingCount} pending)
                    </span>
                </td>
            `;

            tbody.appendChild(header);

            userRows.forEach(row => {
                if (pendingCount >= 3) {
                    row.classList.add('mass-order');
                }
                tbody.appendChild(row);
            });
        });
    }
    function updateGroupVisibility() {

        let currentHeader = null;
        let hasVisibleRow = false;

        [...tbody.children].forEach(row => {

            if (row.classList.contains('group-header')) {

                if (currentHeader && !hasVisibleRow) {
                    currentHeader.style.display = 'none';
                }

                currentHeader = row;
                currentHeader.style.display = '';
                hasVisibleRow = false;

            } else {
                if (row.style.display !== 'none') {
                    hasVisibleRow = true;
                }
            }
        });

        if (currentHeader && !hasVisibleRow) {
            currentHeader.style.display = 'none';
        }
    }
    document.body.addEventListener('click', e => {

        const btn = e.target.closest('button');
        if (!btn) return;

        const row = btn.closest('tr[data-order-id]');
        if (!row) return;

        const id = row.dataset.orderId;

        if (btn.classList.contains('approve')) {

            fetch('../php/admin_update_approval.php', {
                method: 'POST',
                headers: {'Content-Type':'application/x-www-form-urlencoded'},
                body: `id=${id}&status=approved`
            }).then(() => location.reload());
        }

        if (btn.classList.contains('decline')) {

            fetch('../php/admin_update_approval.php', {
                method: 'POST',
                headers: {'Content-Type':'application/x-www-form-urlencoded'},
                body: `id=${id}&status=declined`
            }).then(() => location.reload());
        }
    });
    const orderModal = document.getElementById('orderDeleteModal');
    const confirmBtn = document.getElementById('confirmDeleteOrder');
    const cancelBtn  = orderModal?.querySelector('.btn-cancel');

    let deleteUrl = '';

    document.addEventListener('click', e => {

        const btn = e.target.closest('.btn-delete-order');
        if (!btn) return;

        e.preventDefault();
        deleteUrl = btn.getAttribute('href');

        if (orderModal) {
            orderModal.style.display = 'flex';
        }
    });

    cancelBtn?.addEventListener('click', closeModal);

    orderModal?.addEventListener('click', e => {
        if (e.target === orderModal) {
            closeModal();
        }
    });

    confirmBtn?.addEventListener('click', () => {
        if (deleteUrl) {
            window.location.href = deleteUrl;
        }
    });

    document.addEventListener('keydown', e => {
        if (e.key === 'Escape') {
            closeModal();
        }
    });

    function closeModal() {
        if (orderModal) {
            orderModal.style.display = 'none';
        }
        deleteUrl = '';
    }
    groupOrdersByUser();
    applyFilter('all');

    const toast = document.getElementById('admin-toast');
    if (toast) {
        setTimeout(() => toast.remove(), 6000);
    }

});
