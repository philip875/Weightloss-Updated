@extends('layouts.customer')
@section('customer-content')
<style>
/* Dashboard Card Styles */
.card-h5-dashboard {
    font-weight: 600;
    font-size: 60px;
    margin: 0;
    text-align: right;
    color: white;
}
.card-text {
    width: 141px;
    height: 27px;
    color: rgba(255, 255, 255, 1);
    font-size: 18px;
    font-weight: 600;
}
/* Background Gradients for Cards */
.bg-gradient-blue {
    background: linear-gradient(98.86deg, #6BAAFC 0%, #305FEC 100%);
}
.bg-gradient-red {
    background: linear-gradient(98.86deg, #EF5E7A 0%, #D35385 100%);
}
.bg-gradient-purple {
    background: linear-gradient(98.86deg, #D623FE 0%, #A530F2 100%);
}
.bg-gradient-orange {
    background: linear-gradient(98.86deg, #FEA623 0%, #C97900 100%);
}
/* Card Icon (Shadow Background Image) */
.card-icon {
    font-weight: 900;
    font-size: 62px;
    position: absolute;
    left: -3px;
    top: 83px;
    transform: rotate(-30deg);
    color: rgba(255, 255, 255, 0.13);
}

/* Additional Styles for New Sections */
.info-card {
    border: none;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    margin-bottom: 20px;
}
.info-card .card-header {
    background: linear-gradient(98.86deg, #53C0CA 0%, #53C0CA 100%);
    color: white;
    border-radius: 10px 10px 0 0 !important;
    border: none;
    padding: 15px 20px;
}
.info-card .card-header h5 {
    margin: 0;
    font-weight: 600;
}
.info-table th {
    border: none;
    padding: 12px 15px;
    background-color: #f8f9fa;
    font-weight: 600;
    color: #495057;
    width: 40%;
}
.info-table td {
    border: none;
    padding: 12px 15px;
    color: #6c757d;
}
.financial-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 10px 0;
    border-bottom: 1px solid #eee;
}
.financial-item:last-child {
    border-bottom: none;
}
.financial-label {
    font-weight: 600;
    color: #495057;
}
.financial-value {
    font-weight: 700;
    font-size: 1.1em;
}
.text-success {
    color: #28a745 !important;
}
.text-primary {
    color: #007bff !important;
}
.purchase-item {
    padding: 15px;
    border-bottom: 1px solid #eee;
    transition: background-color 0.3s ease;
}
.purchase-item:hover {
    background-color: #f8f9fa;
}
.purchase-item:last-child {
    border-bottom: none;
}
.purchase-date {
    font-size: 0.9em;
    color: #6c757d;
}
.purchase-amount {
    font-weight: 700;
    color: #73dee6;
}
.notes-container {
    max-height: 400px;
    overflow-y: auto;
}
.note-item {
    background: #f8f9fa;
    border-left: 4px solid #6fcbdd;
    padding: 12px;
    margin-bottom: 10px;
    border-radius: 0 5px 5px 0;
}
.note-date {
    font-size: 0.8em;
    color: #6c757d;
    margin-bottom: 5px;
}
.note-content {
    color: #495057;
    line-height: 1.5;
}
.add-note-form {
    background: #f8f9fa;
    padding: 15px;
    border-radius: 5px;
    margin-bottom: 15px;
}
</style>

<div class="page-content">
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert" id="success-alert">
        <i class="bx bx-check-circle me-1"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif
    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert" id="error-alert">
        <i class="bx bx-error-circle me-1"></i> {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    {{-- Outstanding prescriber questions — surfaced prominently so the
         customer unblocks their order quickly. --}}
    @if(isset($openInfoRequests) && $openInfoRequests->isNotEmpty())
        <div class="card radius-10 mb-4" style="border-left: 4px solid #f59e0b;">
            <div class="card-body">
                <h5 class="mb-3"><i class="bx bx-help-circle me-2" style="color:#f59e0b;"></i>Your prescriber needs more information</h5>
                @foreach($openInfoRequests as $ir)
                    <div class="border rounded p-3 mb-3 bg-light" id="info-request-{{ $ir->id }}">
                        <div class="mb-2">
                            <small class="text-muted">
                                Order
                                @if($ir->order)
                                    <strong>{{ $ir->order->order_number ?? ('#' . $ir->order->id) }}</strong>
                                @endif
                                &middot; Asked {{ $ir->created_at->diffForHumans() }}
                                @if($ir->doctor)
                                    by Dr. {{ $ir->doctor->name }}
                                @endif
                            </small>
                        </div>
                        <div class="mb-3"><strong>Question:</strong>
                            <div style="white-space: pre-wrap;">{{ $ir->question }}</div>
                        </div>
                        <form class="info-request-respond-form"
                              data-action="{{ route('info-requests.respond', $ir->id) }}">
                            @csrf
                            <div class="mb-2">
                                <textarea name="response" class="form-control" rows="3" required
                                          placeholder="Type your answer here..." minlength="1" maxlength="5000"></textarea>
                            </div>
                            <button type="submit" class="btn btn-warning">Send answer</button>
                        </form>
                    </div>
                @endforeach
            </div>
        </div>

        <script>
        document.querySelectorAll('.info-request-respond-form').forEach(form => {
            form.addEventListener('submit', async function (e) {
                e.preventDefault();
                const btn = form.querySelector('button[type="submit"]');
                btn.disabled = true;
                btn.textContent = 'Sending...';
                try {
                    const res = await fetch(form.dataset.action, {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': form.querySelector('input[name=_token]').value,
                            'Content-Type': 'application/x-www-form-urlencoded',
                        },
                        body: new URLSearchParams(new FormData(form)),
                    });
                    const data = await res.json();
                    if (data.success) {
                        window.location.reload();
                    } else {
                        alert(data.message || 'Failed to send your answer.');
                        btn.disabled = false;
                        btn.textContent = 'Send answer';
                    }
                } catch (err) {
                    alert('Network error. Please try again.');
                    btn.disabled = false;
                    btn.textContent = 'Send answer';
                }
            });
        });
        </script>
    @endif

    <!-- First Row - Order Statistics -->
    <div class="mb-4 row row-cols-1 row-cols-md-2 row-cols-xl-4">
        <div class="col">
            <div class="card radius-10 bg-gradient-blue position-relative" style="padding: 0px !important">
                <div class="text-center text-white card-body">
                    <img class="card-icon" src="{{ asset('assets/images/avatars/Vector (1).png') }}">
                    <p class="mb-1 card-text">All Orders</p>
                    <h5 class="mb-0 card-h5-dashboard">{{ $totalOrders }}</h5>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card radius-10 bg-gradient-purple position-relative">
                <div class="text-center text-white card-body">
                    <img class="card-icon" src="{{ asset('assets/images/avatars/Vector (3).png') }}">
                    <p class="mb-1 card-text">Approved Orders</p>
                    <h5 class="mb-0 card-h5-dashboard">{{ $approvedCount }}</h5>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card radius-10 bg-gradient-red position-relative">
                <div class="text-center text-white card-body">
                    <img class="card-icon" src="{{ asset('assets/images/avatars/Vector (2).png') }}">
                    <p class="mb-1 card-text">Pending Orders</p>
                    <h5 class="mb-0 card-h5-dashboard">{{ $pendingCount }}</h5>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card radius-10 bg-gradient-orange position-relative">
                <div class="text-center text-white card-body">
                    <img class="card-icon" src="{{ asset('assets/images/avatars/Vector (4).png') }}">
                    <p class="mb-1 card-text">Rejected Order</p>
                    <h5 class="mb-0 card-h5-dashboard">{{ $rejectedCount }}</h5>
                </div>
            </div>
        </div>
    </div>

    <!-- Second Row - Information Cards -->
    <div class="mb-4 row">
        <!-- Personal Information -->
        <div class="col-md-4">
            <div class="card info-card">
                <div class="card-header">
                    <h5><i class="bx bx-user me-2"></i>Personal Information</h5>
                </div>
                <div class="p-0 card-body">
                    <table class="table mb-0 info-table">
                        <tr>
                            <th>Full Name</th>
                            <td>{{ auth()->user()->name ?? 'Not provided' }}</td>
                        </tr>
                        <tr>
                            <th>Email</th>
                            <td>{{ auth()->user()->email ?? 'Not provided' }}</td>
                        </tr>
                        <tr>
                            <th>Phone</th>
                            <td>{{ auth()->user()->phone ?? 'Not provided' }}</td>
                        </tr>
                        <tr>
                            <th>Date of Birth</th>
                            <td>{{ auth()->user()->date_of_birth ? auth()->user()->date_of_birth->format('M d, Y') : 'Not provided' }}</td>
                        </tr>
                        <tr>
                            <th>Member Since</th>
                            <td>{{ auth()->user()->created_at->format('M d, Y') }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>

        <!-- Financial Summary -->
        <div class="col-md-4">
            <div class="card info-card">
                <div class="card-header">
                    <h5><i class="bx bx-wallet me-2"></i>Financial Summary</h5>
                </div>
                <div class="card-body">
                    <div class="financial-item">
                        <span class="financial-label">Total Spent</span>
                        <span class="financial-value text-primary">£{{ number_format($financialData['totalSpent'], 2) }}</span>
                    </div>
                    <div class="financial-item">
                        <span class="financial-label">Average Order Value</span>
                        <span class="financial-value">£{{ number_format($financialData['averageOrderValue'], 2) }}</span>
                    </div>
                    <div class="financial-item">
                        <span class="financial-label">Total Savings</span>
                        <span class="financial-value text-success">£{{ number_format($financialData['totalSavings'], 2) }}</span>
                    </div>
                    <div class="financial-item d-none">
                        <span class="financial-label">Pending Payments</span>
                        <span class="financial-value text-warning">£{{ number_format($financialData['pendingPayments'], 2) }}</span>
                    </div>
                    {{-- <div class="financial-item">
                        <span class="financial-label">Loyalty Points</span>
                        <span class="financial-value text-success">{{ number_format($financialData['loyaltyPoints']) }} pts</span>
                    </div>
                    <div class="financial-item">
                        <span class="financial-label">Credit Balance</span>
                        <span class="financial-value text-primary">£{{ number_format($financialData['creditBalance'], 2) }}</span>
                    </div> --}}
                </div>
            </div>
        </div>

        <!-- Account Information -->
        <div class="col-md-4">
            <div class="card info-card">
                <div class="card-header">
                    <h5><i class="bx bx-cog me-2"></i>Account Information</h5>
                </div>
                <div class="p-0 card-body">
                    <table class="table mb-0 info-table">
                        <tr>
                            <th>Account Status</th>
                            <td><span class="badge bg-success">{{ $accountData['status'] }}</span></td>
                        </tr>
                        {{-- <tr>
                            <th>Account Type</th>
                            <td>{{ $accountData['accountType'] }}</td>
                        </tr> --}}
                        <tr class="d-none">
                            <th>Email Verified</th>
                            <td><span class="badge bg-{{ auth()->user()->email_verified_at ? 'success' : 'warning' }}">
                                {{ auth()->user()->email_verified_at ? 'Verified' : 'Pending' }}
                            </span></td>
                        </tr>
                        <tr class="d-none">
                            <th>Two-Factor Auth</th>
                            <td><span class="badge bg-{{ $accountData['twoFactorEnabled'] == 'Enabled' ? 'success' : 'warning' }}">{{ $accountData['twoFactorEnabled'] }}</span></td>
                        </tr>
                        {{-- <tr>
                            <th>Subscription</th>
                            <td>{{ $accountData['subscriptionPlan'] }}</td>
                        </tr> --}}
                        <tr>
                            <th>Last Login</th>
                            <td>{{ $accountData['lastLogin']->format('M d, Y H:i') }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Third Row - Purchase History and Notes -->
    <div class="row">
        <!-- Purchase History -->
        <div class="col-md-8">
            <div class="card info-card">
                <div class="card-header">
                    <h5><i class="bx bx-shopping-bag me-2"></i>Recent Purchase History</h5>
                </div>
                <div class="p-0 card-body">
                    <div style="max-height: 400px; overflow-y: auto;">
                        @if($recentOrders && count($recentOrders) > 0)
                            @foreach($recentOrders as $order)
                            <div class="purchase-item">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="mb-1">Order #{{ $order->order_number }}</h6>
                                        <p class="mb-1">{{ $order->items->count() }} item(s)</p>
                                        <small class="purchase-date">{{ $order->created_at->format('M d, Y H:i') }}</small>
                                    </div>
                                    <div class="text-end">
                                        <div class="purchase-amount">£{{ number_format($order->total, 2) }}</div>
                                        <span class="badge bg-{{ $order->status == 'completed' ? 'success' : ($order->status == 'pending' ? 'warning' : ($order->status == 'approved' ? 'info' : 'secondary')) }}">
                                            {{ ucfirst($order->status) }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        @else
                            <div class="text-center purchase-item">
                                <p class="text-muted">No orders found yet.</p>
                             </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Internal Notes -->
        <div class="col-md-4">
            <div class="card info-card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5><i class="bx bx-note me-2"></i>Internal Notes</h5>
                    <button class="btn btn-sm btn-light" data-bs-toggle="collapse" data-bs-target="#addNoteForm">
                        <i class="bx bx-plus"></i> Add Note
                    </button>
                </div>
                <div class="card-body">
                    <!-- Add Note Form -->
                    <div class="collapse add-note-form" id="addNoteForm">
                        <form action="{{ route('dashboard.add-note') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label for="note" class="form-label">Add a personal note:</label>
                                <textarea class="form-control" id="note" name="note" rows="3" placeholder="Enter your note here..." required></textarea>
                            </div>
                            <div class="d-flex justify-content-between">
                                <button type="button" class="btn btn-secondary btn-sm" data-bs-toggle="collapse" data-bs-target="#addNoteForm">Cancel</button>
                                <button type="submit" class="btn btn-primary btn-sm">Save Note</button>
                            </div>
                        </form>
                    </div>

                    <!-- Notes List -->
                    <div class="notes-container">
                        @if($internalNotes && count($internalNotes) > 0)
                            @foreach($internalNotes as $note)
                            <div class="note-item">
                                <div class="note-date">
                                    {{ $note->created_at->format('M d, Y H:i') }} -
                                    {{ $note->createdBy ? $note->createdBy->name : 'System' }}
                                    @if($note->note_type != 'customer_added')
                                        <span class="badge bg-info ms-1">{{ ucfirst(str_replace('_', ' ', $note->note_type)) }}</span>
                                    @endif
                                </div>
                                <div class="note-content">{{ $note->content }}</div>
                            </div>
                            @endforeach
                        @else
                            <div class="text-center note-item">
                                <p class="mb-0 text-muted">No notes available. Add your first note above!</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
