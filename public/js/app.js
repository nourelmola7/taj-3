/* ============================================
   Construction Manager - JavaScript
   ============================================ */

document.addEventListener('DOMContentLoaded', function() {

    // ============ PIN Input Handling ============
    const pinInputs = document.querySelectorAll('.pin-input');
    const pinHidden = document.getElementById('pin-hidden');

    if (pinInputs.length > 0) {
        pinInputs.forEach((input, index) => {
            input.addEventListener('input', function(e) {
                // Allow only numbers
                this.value = this.value.replace(/[^0-9]/g, '');

                if (this.value.length === 1 && index < pinInputs.length - 1) {
                    pinInputs[index + 1].focus();
                }

                // Update hidden field
                updatePinHidden();
            });

            input.addEventListener('keydown', function(e) {
                if (e.key === 'Backspace' && this.value === '' && index > 0) {
                    pinInputs[index - 1].focus();
                    pinInputs[index - 1].value = '';
                    updatePinHidden();
                }
            });

            input.addEventListener('paste', function(e) {
                e.preventDefault();
                const paste = (e.clipboardData || window.clipboardData).getData('text');
                const digits = paste.replace(/[^0-9]/g, '').slice(0, 4);

                digits.split('').forEach((digit, i) => {
                    if (pinInputs[i]) {
                        pinInputs[i].value = digit;
                    }
                });

                if (pinInputs[digits.length - 1]) {
                    pinInputs[digits.length - 1].focus();
                }
                updatePinHidden();
            });
        });

        function updatePinHidden() {
            if (pinHidden) {
                let pin = '';
                pinInputs.forEach(input => pin += input.value);
                pinHidden.value = pin;
            }
        }
    }

    // ============ Counter Controls ============
    document.querySelectorAll('.counter-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const target = this.getAttribute('data-target');
            const input = document.getElementById(target);
            if (!input) return;

            let value = parseInt(input.value) || 0;

            if (this.classList.contains('plus')) {
                value++;
            } else if (this.classList.contains('minus') && value > 0) {
                value--;
            }

            input.value = value;
        });
    });

    // ============ Transfer Items ============
    const addItemBtn = document.getElementById('add-transfer-item');
    const itemsContainer = document.getElementById('transfer-items');
    let itemCount = 0;

    if (addItemBtn && itemsContainer) {
        addItemBtn.addEventListener('click', function() {
            addTransferItem();
        });

        // Add first item automatically
        if (itemsContainer.children.length === 0) {
            addTransferItem();
        }
    }

    function addTransferItem() {
        itemCount++;
        const toolOptions = document.getElementById('tool-options-template');
        let optionsHtml = '';
        if (toolOptions) {
            optionsHtml = toolOptions.innerHTML;
        }

        const row = document.createElement('div');
        row.className = 'transfer-item-row';
        row.innerHTML = `
            <div class="form-group">
                <label>الأداة</label>
                <select name="items[${itemCount}][tool_id]" class="form-control" required>
                    <option value="">اختر الأداة</option>
                    ${optionsHtml}
                </select>
            </div>
            <div class="form-group">
                <label>الكمية</label>
                <input type="number" name="items[${itemCount}][quantity]" class="form-control" min="1" value="1" required>
            </div>
            <button type="button" class="remove-item-btn" onclick="this.parentElement.remove()">✕</button>
        `;
        itemsContainer.appendChild(row);
    }

    // ============ Delete Confirmation ============
    document.querySelectorAll('[data-confirm]').forEach(el => {
        el.addEventListener('click', function(e) {
            const message = this.getAttribute('data-confirm');
            if (!confirm(message)) {
                e.preventDefault();
            }
        });
    });

    // ============ Form Submit Confirmation ============
    document.querySelectorAll('form[data-confirm-submit]').forEach(form => {
        form.addEventListener('submit', function(e) {
            const message = this.getAttribute('data-confirm-submit');
            if (!confirm(message)) {
                e.preventDefault();
            }
        });
    });

    // ============ Auto-dismiss alerts ============
    document.querySelectorAll('.alert').forEach(alert => {
        setTimeout(() => {
            alert.style.opacity = '0';
            alert.style.transform = 'translateY(-10px)';
            setTimeout(() => alert.remove(), 300);
        }, 5000);
    });

});
