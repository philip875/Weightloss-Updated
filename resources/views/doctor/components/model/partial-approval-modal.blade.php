<div class="modal fade" id="partialApprovalModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <form id="partialApprovalForm" method="POST" action="">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Partial approval</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-warning small mb-3">
                        <strong>Use this when the patient over-ordered.</strong>
                        Tick only the items you're approving. Unticked items will be removed and automatically refunded to the customer.
                    </div>

                    <div id="partialApprovalItems">
                        <div class="text-muted small">Loading items…</div>
                    </div>

                    <div class="mt-3">
                        <label class="form-label fw-bold">
                            Reason for partial approval <span class="text-danger">*</span>
                        </label>
                        <textarea name="reason" class="form-control" rows="3" minlength="5" maxlength="500" required
                                  placeholder="e.g. Patient ordered 3x 5mg pens — approved 1x only as this is their first month. Supplements not clinically indicated."></textarea>
                        <small class="text-muted">Logged against the order and shown to the customer.</small>
                    </div>

                    <div class="mt-3 bg-light border rounded p-3" id="partialApprovalSummary">
                        <div class="d-flex justify-content-between small">
                            <span>Original total:</span>
                            <span id="pa-original">—</span>
                        </div>
                        <div class="d-flex justify-content-between small">
                            <span>After partial approval:</span>
                            <span id="pa-new">—</span>
                        </div>
                        <div class="d-flex justify-content-between fw-bold text-success">
                            <span>Auto-refund to customer:</span>
                            <span id="pa-refund">—</span>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-warning" id="partialApprovalSubmit">
                        Partially approve &amp; refund rejected items
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
(function () {
    const modalEl = document.getElementById('partialApprovalModal');
    if (!modalEl) return;
    const form = document.getElementById('partialApprovalForm');
    const itemsBox = document.getElementById('partialApprovalItems');
    const submitBtn = document.getElementById('partialApprovalSubmit');

    function render(items) {
        if (!items || items.length === 0) {
            itemsBox.innerHTML = '<div class="alert alert-danger">No items on this order.</div>';
            return;
        }
        itemsBox.innerHTML = items.map((it) => `
            <div class="border rounded p-2 mb-2 pa-row">
                <div class="d-flex align-items-start gap-2">
                    <input type="checkbox" class="form-check-input mt-1 pa-approve" checked
                           name="approved_items[]" value="${it.id}" data-price="${it.price}" data-qty="${it.quantity}">
                    <div class="flex-grow-1">
                        <div class="fw-semibold">${escapeHtml(it.product_name)}</div>
                        <div class="small text-muted">
                            £${Number(it.price).toFixed(2)} × <span class="pa-qty-label">${it.quantity}</span>
                            = £<span class="pa-line-total">${(it.price * it.quantity).toFixed(2)}</span>
                        </div>
                        <div class="mt-1 pa-qty-field" style="max-width:160px">
                            <label class="small text-muted mb-0">Approved qty (reduce if needed):</label>
                            <input type="number" min="1" max="${it.quantity}" value="${it.quantity}"
                                   name="quantities[${it.id}]"
                                   class="form-control form-control-sm pa-qty" data-id="${it.id}">
                        </div>
                    </div>
                </div>
            </div>
        `).join('');
        recalc(items);
        itemsBox.querySelectorAll('.pa-approve, .pa-qty').forEach(el => {
            el.addEventListener('change', () => recalc(items));
            el.addEventListener('input', () => recalc(items));
        });
    }

    function recalc(items) {
        let originalTotal = 0, newTotal = 0;
        items.forEach(it => originalTotal += it.price * it.quantity);

        itemsBox.querySelectorAll('.pa-row').forEach(row => {
            const cb = row.querySelector('.pa-approve');
            const qtyInput = row.querySelector('.pa-qty');
            const qtyLabel = row.querySelector('.pa-qty-label');
            const lineEl = row.querySelector('.pa-line-total');
            const price = parseFloat(cb.dataset.price);
            const origQty = parseInt(cb.dataset.qty);
            if (cb.checked) {
                const qty = Math.min(origQty, Math.max(1, parseInt(qtyInput.value || '1')));
                const lt = qty * price;
                newTotal += lt;
                qtyLabel.textContent = qty;
                lineEl.textContent = lt.toFixed(2);
                qtyInput.disabled = false;
            } else {
                qtyInput.disabled = true;
                lineEl.textContent = '0.00';
            }
        });

        const refund = Math.max(0, originalTotal - newTotal);
        document.getElementById('pa-original').textContent = '£' + originalTotal.toFixed(2);
        document.getElementById('pa-new').textContent = '£' + newTotal.toFixed(2);
        document.getElementById('pa-refund').textContent = '£' + refund.toFixed(2);
    }

    function escapeHtml(s) {
        return String(s).replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
    }

    document.addEventListener('click', async function (e) {
        const btn = e.target.closest('.partial-approve-btn');
        if (!btn) return;
        e.preventDefault();

        const orderId = btn.getAttribute('data-order-id');
        if (!orderId) return;

        form.setAttribute('action', '/doctor/orders/' + orderId + '/partially-approve');
        itemsBox.innerHTML = '<div class="text-muted small">Loading items…</div>';

        const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
        modal.show();

        try {
            const res = await fetch('/doctor/orders/' + orderId + '/items-for-prescription', {
                headers: { 'Accept': 'application/json' }
            });
            const data = await res.json();
            if (data.success) render(data.items);
            else itemsBox.innerHTML = '<div class="alert alert-danger">' + escapeHtml(data.message || 'Failed to load.') + '</div>';
        } catch {
            itemsBox.innerHTML = '<div class="alert alert-danger">Network error.</div>';
        }
    });

    form.addEventListener('submit', async function (e) {
        e.preventDefault();
        submitBtn.disabled = true;
        submitBtn.textContent = 'Processing…';
        try {
            const body = new URLSearchParams(new FormData(form));
            const res = await fetch(form.action, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': form.querySelector('input[name=_token]').value,
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body,
            });
            const data = await res.json();
            if (data.success) {
                alert(data.message || 'Partial approval saved. Refund queued.');
                window.location.reload();
            } else {
                alert(data.message || 'Failed.');
                submitBtn.disabled = false;
                submitBtn.textContent = 'Partially approve & refund rejected items';
            }
        } catch {
            alert('Network error.');
            submitBtn.disabled = false;
            submitBtn.textContent = 'Partially approve & refund rejected items';
        }
    });
})();
</script>
