<style>
    .af-input-invalid {
        border-color: #e11d48 !important;
        box-shadow: 0 0 0 3px rgba(225, 29, 72, 0.12) !important;
        background-color: #fffafb !important;
    }

    .af-field-error {
        display: flex;
        align-items: flex-start;
        gap: 6px;
        margin-top: 6px;
        color: #be123c;
        font-size: 12px;
        font-weight: 600;
        line-height: 1.45;
    }

    .af-field-error svg {
        flex-shrink: 0;
        margin-top: 2px;
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    function getFieldLabel(field) {
        if (field.dataset.afLabel) return field.dataset.afLabel.trim();

        if (field.id) {
            const label = document.querySelector('label[for="' + CSS.escape(field.id) + '"]');
            if (label) {
                return label.textContent.replace(/\*/g, '').replace(/\(opsional\)/gi, '').replace(/\s+/g, ' ').trim();
            }
        }

        const parentLabel = field.closest('label');
        if (parentLabel) {
            return parentLabel.textContent.replace(/\*/g, '').replace(/\(opsional\)/gi, '').replace(/\s+/g, ' ').trim();
        }

        const container = field.closest('div');
        const siblingLabel = container ? container.querySelector('label') : null;
        if (siblingLabel) {
            return siblingLabel.textContent.replace(/\*/g, '').replace(/\(opsional\)/gi, '').replace(/\s+/g, ' ').trim();
        }

        return 'Kolom ini';
    }

    function isFieldVisible(field) {
        if (field.disabled || field.type === 'hidden') return false;
        return !!(field.offsetWidth || field.offsetHeight || field.getClientRects().length);
    }

    function getErrorContainerAnchor(field) {
        const wrap = field.closest('.auth-input-wrap');
        return wrap || field;
    }

    function clearFieldError(field) {
        field.classList.remove('af-input-invalid');
        field.removeAttribute('aria-invalid');
        const anchor = getErrorContainerAnchor(field);
        const next = anchor.nextElementSibling;
        if (next && next.classList.contains('af-field-error')) {
            next.remove();
        }
    }

    function showFieldError(field, message) {
        clearFieldError(field);
        field.classList.add('af-input-invalid');
        field.setAttribute('aria-invalid', 'true');

        const err = document.createElement('p');
        err.className = 'af-field-error';
        err.setAttribute('role', 'alert');
        err.innerHTML =
            '<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>' +
            '<span></span>';
        err.querySelector('span').textContent = message;

        const anchor = getErrorContainerAnchor(field);
        anchor.insertAdjacentElement('afterend', err);
    }

    function validateField(field, form) {
        if (!isFieldVisible(field)) return true;

        const label = getFieldLabel(field);
        const isRequired = field.hasAttribute('required') || field.dataset.afRequired === 'true';
        const tag = field.tagName.toLowerCase();
        const type = (field.type || '').toLowerCase();

        if (type === 'checkbox') {
            if (isRequired && !field.checked) {
                showFieldError(field, field.dataset.afMsgRequired || ('Silakan centang persetujuan ' + label.toLowerCase() + ' terlebih dahulu.'));
                return false;
            }
            clearFieldError(field);
            return true;
        }

        if (type === 'radio') {
            if (isRequired && field.name) {
                const checked = form.querySelector('input[type="radio"][name="' + CSS.escape(field.name) + '"]:checked');
                if (!checked) {
                    showFieldError(field, field.dataset.afMsgRequired || ('Silakan pilih ' + label.toLowerCase() + ' terlebih dahulu.'));
                    return false;
                }
            }
            clearFieldError(field);
            return true;
        }

        if (type === 'file') {
            const files = field.files;
            if (isRequired && (!files || files.length === 0)) {
                showFieldError(field, field.dataset.afMsgRequired || (label + ' wajib diunggah.'));
                return false;
            }
            if (files && files.length > 0) {
                const minFiles = parseInt(field.dataset.afMinFiles || '0', 10);
                const maxFiles = parseInt(field.dataset.afMaxFiles || '0', 10);
                const maxKb = parseInt(field.dataset.afMaxKb || '0', 10);
                if (minFiles > 0 && files.length < minFiles) {
                    showFieldError(field, field.dataset.afMsgMinFiles || (label + ' minimal ' + minFiles + ' berkas.'));
                    return false;
                }
                if (maxFiles > 0 && files.length > maxFiles) {
                    showFieldError(field, field.dataset.afMsgMaxFiles || (label + ' maksimal ' + maxFiles + ' berkas.'));
                    return false;
                }
                if (maxKb > 0) {
                    for (let i = 0; i < files.length; i++) {
                        if (files[i].size > maxKb * 1024) {
                            showFieldError(field, field.dataset.afMsgMaxKb || ('Ukuran berkas ' + label.toLowerCase() + ' melebihi batas maksimal.'));
                            return false;
                        }
                    }
                }
            }
            clearFieldError(field);
            return true;
        }

        const val = (field.value || '').trim();

        if (isRequired && val === '') {
            const defaultMsg = tag === 'select'
                ? 'Silakan pilih ' + label.toLowerCase() + ' terlebih dahulu.'
                : label + ' wajib diisi.';
            showFieldError(field, field.dataset.afMsgRequired || defaultMsg);
            return false;
        }

        if (val !== '') {
            if (type === 'email' && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(val)) {
                showFieldError(field, field.dataset.afMsgEmail || 'Format alamat email tidak valid.');
                return false;
            }

            const minLen = parseInt(field.getAttribute('minlength') || field.dataset.afMinlength || '0', 10);
            if (minLen > 0 && val.length < minLen) {
                showFieldError(field, field.dataset.afMsgMinlength || (label + ' minimal terdiri dari ' + minLen + ' karakter.'));
                return false;
            }

            if (type === 'number') {
                const num = parseFloat(val);
                const minVal = field.getAttribute('min');
                const maxVal = field.getAttribute('max');
                if (Number.isNaN(num)) {
                    showFieldError(field, label + ' harus berupa angka.');
                    return false;
                }
                if (minVal !== null && minVal !== '' && num < parseFloat(minVal)) {
                    showFieldError(field, field.dataset.afMsgMin || (label + ' minimal bernilai ' + minVal + '.'));
                    return false;
                }
                if (maxVal !== null && maxVal !== '' && num > parseFloat(maxVal)) {
                    showFieldError(field, field.dataset.afMsgMax || (label + ' maksimal bernilai ' + maxVal + '.'));
                    return false;
                }
            }
        }

        clearFieldError(field);
        return true;
    }

    document.querySelectorAll('form').forEach(function (form) {
        const method = (form.getAttribute('method') || 'GET').toUpperCase();
        if (method === 'GET' || form.hasAttribute('data-af-no-validate')) return;

        // Only attach to forms that have visible user-editable fields
        const fields = Array.from(form.querySelectorAll('input:not([type="hidden"]):not([type="submit"]):not([type="button"]), select, textarea'));
        if (fields.length === 0) return;

        form.setAttribute('novalidate', 'novalidate');

        fields.forEach(function (field) {
            const eventName = (field.tagName.toLowerCase() === 'select' || field.type === 'file' || field.type === 'checkbox' || field.type === 'radio') ? 'change' : 'input';
            field.addEventListener(eventName, function () {
                if (field.classList.contains('af-input-invalid')) {
                    validateField(field, form);
                }
            });
        });

        form.addEventListener('submit', function (e) {
            let firstInvalid = null;
            const currentFields = Array.from(form.querySelectorAll('input:not([type="hidden"]):not([type="submit"]):not([type="button"]), select, textarea'));
            const checkedRadioNames = new Set();

            currentFields.forEach(function (field) {
                if (field.type === 'radio' && field.name) {
                    if (checkedRadioNames.has(field.name)) return;
                    checkedRadioNames.add(field.name);
                }
                const ok = validateField(field, form);
                if (!ok && !firstInvalid) {
                    firstInvalid = field;
                }
            });

            if (firstInvalid) {
                e.preventDefault();
                e.stopImmediatePropagation();
                form.dispatchEvent(new CustomEvent('af-validation-failed', { bubbles: true }));
                firstInvalid.focus({ preventScroll: true });
                firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        }, true);
    });
});
</script>
