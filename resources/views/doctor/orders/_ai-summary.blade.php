{{--
    Phase 3 — AI Consultation Summary
    ============================================================================
    Drop into the prescriber's order detail view above the consultation
    answers:

        @include('doctor.orders._ai-summary', ['order' => $order])

    Respects the order's current ai_summary state:
      - null + AI disabled  → hides entirely
      - null + AI enabled    → shows "generating…" with JS polling
      - populated            → renders the markdown summary with provenance
      - failed               → shows error + regenerate button
--}}

@if(config('ai.enabled', false) || $order->ai_summary)
    <div class="card shadow-sm mb-4 border-primary" id="ai-summary-card" data-order-id="{{ $order->id }}">
        <div class="card-header d-flex justify-content-between align-items-center bg-primary-subtle">
            <div>
                <strong>🤖 AI Consultation Summary</strong>
                <span class="badge bg-secondary ms-2">Assistive — prescriber remains responsible</span>
            </div>
            <div>
                @if($order->ai_summary_generated_at)
                    <small class="text-muted me-2">
                        {{ $order->ai_summary_provider }}/{{ $order->ai_summary_model }} •
                        {{ \Carbon\Carbon::parse($order->ai_summary_generated_at)->diffForHumans() }}
                    </small>
                @endif
                <button type="button" class="btn btn-sm btn-outline-primary" id="regen-summary-btn">
                    Regenerate
                </button>
            </div>
        </div>
        <div class="card-body" id="ai-summary-body">
            @if($order->ai_summary)
                <div class="ai-summary-markdown">
                    {!! \Illuminate\Support\Str::markdown($order->ai_summary) !!}
                </div>
            @else
                <div class="text-muted">
                    <div class="spinner-border spinner-border-sm me-2"></div>
                    Summary is generating — this usually takes 5–10 seconds. Refresh to see it.
                </div>
            @endif
        </div>
    </div>

    <style>
        #ai-summary-card .ai-summary-markdown h2 {
            font-size: 0.95rem;
            color: #2EC4B6;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-top: 1rem;
            margin-bottom: 0.4rem;
            font-weight: 700;
        }
        #ai-summary-card .ai-summary-markdown h2:first-child { margin-top: 0; }
        #ai-summary-card .ai-summary-markdown p { margin-bottom: 0.6rem; }
        #ai-summary-card .ai-summary-markdown ul { margin-bottom: 0.6rem; padding-left: 1.2rem; }
        #ai-summary-card .ai-summary-markdown li { margin-bottom: 0.15rem; }
    </style>

    <script>
    (() => {
        const btn = document.getElementById('regen-summary-btn');
        const card = document.getElementById('ai-summary-card');
        if (!btn || !card) return;

        btn.addEventListener('click', async () => {
            const orderId = card.dataset.orderId;
            btn.disabled = true;
            btn.textContent = 'Queued…';
            try {
                const res = await fetch(`/doctor/orders/${orderId}/ai-summary/regenerate`, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content,
                        'Content-Type': 'application/json',
                    },
                });
                const data = await res.json();
                if (data.success) {
                    btn.textContent = 'Regenerating… refresh in ~10 s';
                    setTimeout(() => window.location.reload(), 12000);
                } else {
                    alert(data.message || 'Failed to queue regenerate.');
                    btn.disabled = false;
                    btn.textContent = 'Regenerate';
                }
            } catch (err) {
                alert('Network error.');
                btn.disabled = false;
                btn.textContent = 'Regenerate';
            }
        });
    })();
    </script>
@endif
