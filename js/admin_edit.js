document.addEventListener('DOMContentLoaded', () => {

    function initCustomSelect(wrapperId, inputId) {
        const select   = document.getElementById(wrapperId);
        const input    = document.getElementById(inputId);
        const selected = select.querySelector('.selected');
        const options  = select.querySelectorAll('.option');

        function setValue(value, label, cls) {
            input.value = value;
            selected.innerHTML =
                `<span class="badge-preview ${cls}">${label}</span>`;
        }
        const initVal = input.value;
        const initOpt = select.querySelector(`.option[data-value="${initVal}"]`)
                      || select.querySelector('.option');
        if (initOpt) {
            setValue(
                initOpt.dataset.value,
                initOpt.innerText.trim(),
                initOpt.dataset.value
            );
        }

        select.addEventListener('click', (e) => {
            if (e.target.closest('.selected')) {
                select.classList.toggle('open');
            }
        });


        options.forEach(opt => {
            opt.addEventListener('click', () => {
                setValue(
                    opt.dataset.value,
                    opt.innerText.trim(),
                    opt.dataset.value
                );
                select.classList.remove('open');
                select.dispatchEvent(new CustomEvent('change'));
            });
        });

        document.addEventListener('click', e => {
            if (!select.contains(e.target)) {
                select.classList.remove('open');
            }
        });

        return {
            setValue,
            getValue: () => input.value,
            wrapper: select
        };
    }
    const approvalSelect = initCustomSelect('approvalSelect', 'approval_status');
    const paymentSelect  = initCustomSelect('paymentSelect', 'payment_status');
    const processSelect  = initCustomSelect('processSelect',  'process_status');
    function lockProcessStatus() {
        processSelect.wrapper.classList.add('disabled');
        processSelect.setValue(
            'pickup',
            '📦 Pickup',
            'pickup'
        );
        document.getElementById('process_status').value = 'pickup';
    }

    function unlockProcessStatus() {
        processSelect.wrapper.classList.remove('disabled');
    }
    function applyBusinessRules() {

        const approval = approvalSelect.getValue();
        const payment  = paymentSelect.getValue();
        if (payment === 'refund') {
            approvalSelect.setValue(
                'rejected',
                '❌ Declined',
                'rejected'
            );
            lockProcessStatus();
            return;
        }
        if (approval !== 'approved') {
            lockProcessStatus();
        } else {
            unlockProcessStatus();
        }
    }
    approvalSelect.wrapper.addEventListener('change', applyBusinessRules);
    paymentSelect.wrapper.addEventListener('change', applyBusinessRules);
    applyBusinessRules();

});
