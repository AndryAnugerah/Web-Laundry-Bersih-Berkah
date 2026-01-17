document.addEventListener('DOMContentLoaded', () => {

    const modal        = document.getElementById('modal');
    const modalBody    = document.getElementById('modal-body');
    const closeBtn     = document.querySelector('.close');

    const bankOptions  = document.getElementById('bankOptions');
    const paymentInput = document.getElementById('paymentMethod');
    const bankInput    = document.getElementById('bankName');
    const form         = document.getElementById('orderForm');
    const priceEl      = document.getElementById('totalPrice');

    let allowSubmit = false;
    function openModal(html) {
        modalBody.innerHTML = html;
        modal.classList.add('active');
    }

    function closeModal() {
        modal.classList.remove('active');
    }

    function hideBankOptions() {
        bankOptions.classList.remove('active');
    }

    function showBankOptions() {
        bankOptions.classList.add('active');
    }

    function resetBankState() {
        bankInput.value = '';
        document.querySelectorAll('.bank-btn')
            .forEach(b => b.classList.remove('active'));
    }
    function injectSubmitFlag() {
        if (!document.querySelector('input[name="submit_order"]')) {
            const input = document.createElement('input');
            input.type  = 'hidden';
            input.name  = 'submit_order';
            input.value = '1';
            form.appendChild(input);
        }
    }
    function updateTotalPrice() {
        const shoe    = document.getElementById('shoeSelect').value;
        const service = document.getElementById('serviceSelect').value;

        if (!shoe || !service) {
            priceEl.innerText = 'Rp. ......';
            return;
        }

        fetch(`get_price.php?shoe_type_id=${shoe}&service_type=${service}`)
            .then(res => res.json())
            .then(data => {
                if (!data.price) {
                    priceEl.innerText = 'Rp. ......';
                    return;
                }

                priceEl.innerText =
                    'Rp. ' + Number(data.price).toLocaleString('id-ID');
            })
            .catch(() => {
                priceEl.innerText = 'Rp. ......';
            });
    }
    document.querySelectorAll('.payment-btn').forEach(btn => {
        btn.addEventListener('click', e => {
            e.preventDefault();

            const method = btn.dataset.method;

            document.querySelectorAll('.payment-btn')
                .forEach(b => b.classList.remove('active'));
            btn.classList.add('active');

            paymentInput.value = method;

            resetBankState();
            hideBankOptions();

            if (method === 'transfer') {
                showBankOptions();
            }
        });
    });
    document.querySelectorAll('.bank-btn').forEach(btn => {
        btn.addEventListener('click', e => {
            e.preventDefault();

            document.querySelectorAll('.bank-btn')
                .forEach(b => b.classList.remove('active'));

            btn.classList.add('active');
            bankInput.value = btn.dataset.name;
        });
    });
    function setupOptionButtons(groupId, selectId) {
        const buttons = document.querySelectorAll(`#${groupId} .option-btn`);
        const select  = document.getElementById(selectId);

        if (!buttons.length || !select) return;

        buttons.forEach(btn => {
            btn.addEventListener('click', e => {
                e.preventDefault();

                buttons.forEach(b => b.classList.remove('active'));
                btn.classList.add('active');

                select.value = btn.dataset.value;
                updateTotalPrice();
            });
        });
    }

    setupOptionButtons('shoeButtons', 'shoeSelect');
    setupOptionButtons('serviceButtons', 'serviceSelect');
    form.addEventListener('submit', e => {

        if (allowSubmit) return;

        e.preventDefault();

        if (!paymentInput.value) {
            showAlert('Silakan pilih bank terlebih dahulu');
            return;

        }

        if (paymentInput.value === 'transfer' && !bankInput.value) {
            showAlert('Silakan pilih bank terlebih dahulu');
            return;
        }

        let content = '';

        if (paymentInput.value === 'transfer') {
            const bankBtn = document.querySelector('.bank-btn.active');

            content = `
                <h3>Transfer Bank</h3>
                <p><strong>Bank:</strong> ${bankInput.value}</p>
                <p>No Rekening:</p>
                <strong>${bankBtn.dataset.number}</strong>
                <p>a.n ${bankBtn.dataset.holder}</p>
            `;
        }

        if (paymentInput.value === 'qris') {
            content = `
                <h3>QRIS</h3>
                <img src="../image/qriss.png" width="200">
                <p style="margin-top:10px">Scan untuk membayar</p>
            `;
        }

        if (paymentInput.value === 'cod') {
            content = `
                <h3>Bayar di Tempat</h3>
                <p>Alamat Toko:</p>
                <strong>📍 Jl. Vila Mutiara Gading Utara,Setia Asih, Kec. Tarumajaya, Kabupaten Bekasi, Jawa Barat 17215</strong>
            `;
        }

        openModal(`
            ${content}
            <div style="margin-top:22px;display:flex;gap:14px">
                <button id="paidBtn"
                    style="flex:1;padding:14px;border-radius:12px;border:none;
                    background:#16a34a;color:#fff;font-weight:700">
                    Sudah Bayar
                </button>

                <button id="laterBtn"
                    style="flex:1;padding:14px;border-radius:12px;border:none;
                    background:#f59e0b;color:#fff;font-weight:700">
                    Bayar Nanti
                </button>
            </div>
        `);

        setTimeout(() => {

            document.getElementById('paidBtn').onclick = () => {
                injectSubmitFlag();
                allowSubmit = true;
                closeModal();
                form.submit();
            };

            document.getElementById('laterBtn').onclick = () => {
                injectSubmitFlag();
                allowSubmit = true;
                closeModal();
                form.submit();
            };

        }, 50);
    });
    closeBtn.addEventListener('click', e => {
        e.stopPropagation();
        closeModal();
    });

    modal.addEventListener('click', closeModal);
    document.querySelector('.modal-content')
        .addEventListener('click', e => e.stopPropagation());

    function showAlert(message, title = 'Perhatian') {
        const popup  = document.getElementById('alertPopup');
        const msg    = document.getElementById('alertMessage');
        const ttl    = document.getElementById('alertTitle');
        const okBtn  = document.getElementById('alertOk');

        ttl.textContent = title;
        msg.textContent = message;

        popup.classList.add('active');

        okBtn.onclick = () => {
            popup.classList.remove('active');
        };
    }

});
