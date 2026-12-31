(function () {
    'use strict';

    const search = document.getElementById('qr-search');
    const grid = document.getElementById('qr-grid');
    const modal = document.getElementById('qr-modal');
    const modalQr = document.getElementById('modal-qr');
    const copyStatus = document.getElementById('copy-status');
    const noResults = document.getElementById('qr-no-results');
    const quickForm = document.querySelector('.quick-test form');
    const quickInput = document.getElementById('quick-value');
    const quickError = document.getElementById('quick-error');

    if (quickForm && quickInput && quickError) {
        quickForm.addEventListener('submit', function (event) {
            if (quickInput.value.trim().length === 0) {
                event.preventDefault();
                quickError.textContent = 'Payload QR tidak boleh hanya spasi.';
                quickError.hidden = false;
                quickInput.setAttribute('aria-invalid', 'true');
                quickInput.focus();
                return;
            }
            quickError.hidden = true;
            quickInput.removeAttribute('aria-invalid');
        });

        quickInput.addEventListener('input', function () {
            if (quickInput.value.trim().length > 0) {
                quickError.hidden = true;
                quickInput.removeAttribute('aria-invalid');
            }
        });
    }

    if (search && grid) {
        search.addEventListener('input', function () {
            const query = search.value.trim().toLowerCase();
            let visibleCount = 0;
            grid.querySelectorAll('.qr-item').forEach(function (item) {
                const visible = item.dataset.search.includes(query);
                item.classList.toggle('hidden-item', !visible);
                if (visible) visibleCount += 1;
            });
            if (noResults) noResults.hidden = visibleCount > 0;
        });
    }

    document.addEventListener('click', function (event) {
        const focusButton = event.target.closest('[data-focus]');
        if (focusButton && modal && modalQr) {
            const template = document.getElementById('qr-svg-' + focusButton.dataset.focus);
            modalQr.innerHTML = template ? template.innerHTML : '';
            modal.showModal();
        }

        const customFocus = event.target.closest('[data-focus-custom]');
        if (customFocus && modal && modalQr) {
            modal.showModal();
        }

        const closeButton = event.target.closest('[data-close-modal]');
        if (closeButton && modal) {
            modal.close();
        }

        const copyButton = event.target.closest('[data-copy]');
        if (copyButton) {
            copyIdentifier(copyButton.dataset.copy);
        }

        const customCopyButton = event.target.closest('[data-copy-custom]');
        if (customCopyButton) {
            copyIdentifier(customCopyButton.dataset.copyCustom, 'Payload');
        }
    });

    function copyIdentifier(value, label) {
        if (navigator.clipboard && window.isSecureContext) {
            navigator.clipboard.writeText(value).then(function () {
                announce((label || 'Identifier') + ' disalin.');
            }).catch(function () {
                fallbackCopy(value, label);
            });
            return;
        }
        fallbackCopy(value, label);
    }

    function fallbackCopy(value, label) {
        const textarea = document.createElement('textarea');
        textarea.value = value;
        textarea.setAttribute('readonly', '');
        textarea.style.position = 'fixed';
        textarea.style.opacity = '0';
        document.body.appendChild(textarea);
        textarea.select();
        const copied = document.execCommand('copy');
        textarea.remove();
        announce(copied ? (label || 'Identifier') + ' disalin.' : 'Copy gagal. Pilih teks secara manual.');
    }

    function announce(message) {
        if (copyStatus) {
            copyStatus.textContent = message;
            window.setTimeout(function () {
                copyStatus.textContent = '';
            }, 2500);
        }
    }
}());
