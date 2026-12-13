import './wedding-music-player.js';

/**
 * Lista nozze: invio moduli tramite checkbox (prenota / annulla) senza pulsanti submit.
 */
function initRegistryGiftCheckboxes() {
    document.querySelectorAll('form.registry-claim:not([data-registry-init])').forEach((form) => {
        form.setAttribute('data-registry-init', '1');
        const toggle = form.querySelector('.registry-claim__toggle');
        const nameInput = form.querySelector('.registry-claim__input');
        if (!toggle || !nameInput) {
            return;
        }

        const trySubmitClaim = () => {
            if (!nameInput.value.trim()) {
                toggle.checked = false;
                nameInput.reportValidity();
                nameInput.focus();

                return;
            }
            form.submit();
        };

        toggle.addEventListener('change', () => {
            if (!toggle.checked) {
                return;
            }
            trySubmitClaim();
        });

        nameInput.addEventListener('keydown', (e) => {
            if (e.key !== 'Enter') {
                return;
            }
            e.preventDefault();
            if (!nameInput.value.trim()) {
                nameInput.reportValidity();

                return;
            }
            toggle.checked = true;
            trySubmitClaim();
        });
    });
}

function initIbanCopyButtons() {
    document.querySelectorAll('[data-iban-copy]:not([data-iban-init])').forEach((button) => {
        button.setAttribute('data-iban-init', '1');
        const value = button.getAttribute('data-iban-copy') || '';
        const idle = button.querySelector('[data-iban-idle]');
        const done = button.querySelector('[data-iban-done]');

        const markCopied = () => {
            button.classList.add('is-copied');
            if (idle) {
                idle.hidden = true;
            }
            if (done) {
                done.hidden = false;
            }
            window.setTimeout(() => {
                button.classList.remove('is-copied');
                if (idle) {
                    idle.hidden = false;
                }
                if (done) {
                    done.hidden = true;
                }
            }, 2000);
        };

        const copyFallback = () => {
            const textarea = document.createElement('textarea');
            textarea.value = value;
            textarea.setAttribute('readonly', '');
            textarea.style.position = 'fixed';
            textarea.style.left = '-9999px';
            document.body.appendChild(textarea);
            textarea.select();
            document.execCommand('copy');
            textarea.remove();
        };

        button.addEventListener('click', async () => {
            if (!value) {
                return;
            }
            try {
                if (navigator.clipboard && navigator.clipboard.writeText) {
                    await navigator.clipboard.writeText(value);
                } else {
                    copyFallback();
                }
                markCopied();
            } catch {
                try {
                    copyFallback();
                    markCopied();
                } catch {
                    // Leave the IBAN visible so guests can still copy it by hand.
                }
            }
        });
    });
}

document.addEventListener('DOMContentLoaded', () => {
    initRegistryGiftCheckboxes();
    initIbanCopyButtons();
});
document.addEventListener('turbo:load', () => {
    initRegistryGiftCheckboxes();
    initIbanCopyButtons();
});
