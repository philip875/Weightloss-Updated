<div class="modal fade" id="prescriptionModal" tabindex="-1" aria-labelledby="prescriptionModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-lg">
        <div class="modal-content">
            <form id="prescriptionForm" method="POST" action="">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="prescriptionModalLabel">Issue prescription</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p class="text-muted small mb-3">
                        Review the items below, set a dose / frequency / route for each, and write the
                        patient-facing directions. On confirm, a PDF prescription is generated, the order
                        moves to <strong>Prescribed</strong>, and the dispensary can pack and label.
                    </p>

                    <div id="prescriptionItems">
                        {{-- Rows are populated by JavaScript from the order items when the modal opens. --}}
                        <div class="text-muted small">Loading order items…</div>
                    </div>

                    <div class="mt-3">
                        <label class="form-label fw-bold">
                            Directions to patient <span class="text-danger">*</span>
                        </label>
                        <textarea name="directions" class="form-control" rows="4" minlength="10" maxlength="2000"
                                  placeholder="e.g. Inject 0.25 mg once weekly, subcutaneously. Rotate injection sites (abdomen, thigh, upper arm). Do not increase dose before speaking to your prescriber. Contact your prescriber immediately if you experience severe abdominal pain, persistent vomiting, or signs of pancreatitis."
                                  required></textarea>
                        <small class="text-muted">
                            This appears on the PDF prescription and the dispensary label. Write in plain English
                            for the patient.
                        </small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="prescriptionSubmitBtn">
                        Issue prescription &amp; generate PDF
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    #prescriptionItems .rx-item {
        border: 1px solid #e2e8f0;
        border-radius: 6px;
        padding: 12px;
        margin-bottom: 10px;
        background: #f8fafc;
    }
    #prescriptionItems .rx-item .row > div { margin-bottom: 6px; }
    #prescriptionItems label { font-size: 0.85rem; font-weight: 600; color: #475569; margin-bottom: 2px; }
</style>

<script>
(function () {
    // Hook: any element with .prescribe-order-btn[data-order-id] opens the
    // modal, fetches that order's items, builds the form rows, then on
    // submit POSTs to /doctor/orders/{id}/prescribe.
    const modalEl = document.getElementById('prescriptionModal');
    if (!modalEl) return;
    const form = document.getElementById('prescriptionForm');
    const itemsBox = document.getElementById('prescriptionItems');
    const submitBtn = document.getElementById('prescriptionSubmitBtn');

    let currentOrderId = null;

    function renderItems(items) {
        if (!items || items.length === 0) {
            itemsBox.innerHTML = '<div class="alert alert-warning">No items on this order to prescribe.</div>';
            return;
        }
        itemsBox.innerHTML = items.map((it, i) => `
            <div class="rx-item">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <strong>${escapeHtml(it.product_name || 'Medication')}</strong>
                    <span class="badge bg-secondary">Item ${i + 1}</span>
                </div>
                <input type="hidden" name="items[${i}][product_id]" value="${it.product_id ?? ''}">
                <input type="hidden" name="items[${i}][medication_name]" value="${escapeAttr(it.product_name || 'Medication')}">
                <div class="row">
                    <div class="col-md-3">
                        <label>Quantity</label>
                        <input type="number" min="1" class="form-control form-control-sm"
                               name="items[${i}][quantity]" value="${it.quantity ?? 1}" required>
                    </div>
                    <div class="col-md-3">
                        <label>Strength</label>
                        <input type="text" maxlength="100" class="form-control form-control-sm"
                               name="items[${i}][strength]" placeholder="e.g. 2.5mg/0.5ml">
                    </div>
                    <div class="col-md-3">
                        <label>Dose</label>
                        <input type="text" maxlength="100" class="form-control form-control-sm"
                               name="items[${i}][dose]" placeholder="e.g. 0.25mg">
                    </div>
                    <div class="col-md-3">
                        <label>Frequency</label>
                        <input type="text" maxlength="100" class="form-control form-control-sm"
                               name="items[${i}][frequency]" placeholder="e.g. once weekly">
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-3">
                        <label>Route</label>
                        <input type="text" maxlength="50" class="form-control form-control-sm"
                               name="items[${i}][route]" placeholder="e.g. subcutaneous">
                    </div>
                    <div class="col-md-3">
                        <label>Duration</label>
                        <input type="text" maxlength="100" class="form-control form-control-sm"
                               name="items[${i}][duration]" placeholder="e.g. 4 weeks">
                    </div>
                    <div class="col-md-6">
                        <label>Item-specific notes (optional)</label>
                        <input type="text" maxlength="255" class="form-control form-control-sm"
                               name="items[${i}][notes]" placeholder="Any per-item caveats">
                    </div>
                </div>
            </div>
        `).join('');
    }

    function escapeHtml(s) {
        return String(s).replace(/[&<>"']/g, c => ({
            '&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'
        }[c]));
    }
    function escapeAttr(s) { return escapeHtml(s); }

    // Any prescribe button page-wide — patient list, order detail, etc.
    document.addEventListener('click', async function (e) {
        const btn = e.target.closest('.prescribe-order-btn');
        if (!btn) return;
        e.preventDefault();

        currentOrderId = btn.getAttribute('data-order-id');
        if (!currentOrderId) return;

        form.setAttribute('action', '/doctor/orders/' + currentOrderId + '/prescribe');
        itemsBox.innerHTML = '<div class="text-muted small">Loading order items…</div>';

        // Show the modal while we fetch items
        const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
        modal.show();

        try {
            const res = await fetch('/doctor/orders/' + currentOrderId + '/items-for-prescription', {
                headers: { 'Accept': 'application/json' }
            });
            const data = await res.json();
            if (data.success) {
                renderItems(data.items);
            } else {
                itemsBox.innerHTML = '<div class="alert alert-danger">' + escapeHtml(data.message || 'Failed to load items.') + '</div>';
            }
        } catch (err) {
            itemsBox.innerHTML = '<div class="alert alert-danger">Network error loading items.</div>';
        }
    });

    form.addEventListener('submit', async function (e) {
        e.preventDefault();
        submitBtn.disabled = true;
        submitBtn.textContent = 'Issuing…';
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
                if (data.pdf_url) {
                    // Open the PDF in a new tab so the prescriber can review
                    // what they just signed. Page reloads to refresh the
                    // order status display.
                    window.open(data.pdf_url, '_blank', 'noopener');
                }
                window.location.reload();
            } else {
                alert(data.message || 'Failed to issue prescription.');
                submitBtn.disabled = false;
                submitBtn.textContent = 'Issue prescription & generate PDF';
            }
        } catch (err) {
            alert('Network error while issuing prescription.');
            submitBtn.disabled = false;
            submitBtn.textContent = 'Issue prescription & generate PDF';
        }
    });
})();
</script>
