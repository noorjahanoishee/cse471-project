@extends('layouts.app')
@section('title', 'Fare Ledger — Bracu Ride Share')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
    <div>
        <h3 class="fw-bold mb-1">Monthly fare ledger</h3>
        <p class="text-muted small mb-0">Completed rides only. Settlements are recorded manually; no wallet payment is processed.</p>
    </div>
    <form method="GET" action="{{ route('fare-ledger.index') }}" class="d-flex align-items-end gap-2">
        <label class="small">Month<input type="month" name="month" class="form-control" value="{{ $month }}" required></label>
        <button class="btn btn-outline-primary">View</button>
    </form>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4"><div class="card p-3 h-100"><div class="small text-muted">{{ $role === 'driver' ? 'Total amount earned' : 'Total amount spent' }}</div><div class="fs-4 fw-bold">৳{{ number_format($summary['total'], 2) }}</div></div></div>
    <div class="col-md-4"><div class="card p-3 h-100"><div class="small text-muted">{{ $role === 'driver' ? 'Total amount received' : 'Total amount settled' }}</div><div class="fs-4 fw-bold text-success">৳{{ number_format($summary['settled'], 2) }}</div></div></div>
    <div class="col-md-4"><div class="card p-3 h-100"><div class="small text-muted">Outstanding amounts</div><div class="fs-4 fw-bold text-warning">৳{{ number_format($summary['outstanding'], 2) }}</div></div></div>
</div>

<div class="card">
    <div class="card-header fw-semibold">Transactions for {{ \Illuminate\Support\Carbon::createFromFormat('Y-m', $month)->format('F Y') }}</div>
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light"><tr><th>Ride</th><th>{{ $role === 'driver' ? 'Rider' : 'Driver' }}</th><th>Amount</th><th>Who owes whom</th><th>Payment</th><th>Settle</th></tr></thead>
            <tbody>
                @forelse($entries as $entry)
                    @php $otherParty = $role === 'driver' ? $entry->rider : $entry->driver; @endphp
                    <tr>
                        <td>
                            <div class="fw-semibold">{{ $entry->ride->originPoint->name }} to {{ $entry->ride->destinationPoint->name }}</div>
                            <div class="small text-muted">Ride #{{ $entry->ride_id }} · {{ $entry->created_at->format('d M Y') }}</div>
                        </td>
                        <td>
                            {{ $otherParty->name }}
                            @if($otherParty->paymentMethod)
                                <div class="small text-muted">Preferred: {{ ucfirst(str_replace('_', ' ', $otherParty->paymentMethod->method)) }}@if($otherParty->paymentMethod->wallet_identifier) · {{ $otherParty->paymentMethod->wallet_identifier }}@endif</div>
                            @endif
                        </td>
                        <td>
                            <div class="fw-semibold">৳{{ number_format($entry->individual_amount, 2) }}</div>
                            <div class="small text-muted">Ride total ৳{{ number_format($entry->total_fare, 2) }}</div>
                        </td>
                        <td>{{ $entry->rider->name }} owes {{ $entry->driver->name }}</td>
                        <td>
                            <span class="badge {{ $entry->payment_status === 'settled' ? 'bg-success' : 'bg-warning text-dark' }}">{{ ucfirst($entry->payment_status) }}</span>
                            @if($entry->payment_status === 'settled')
                                <div class="small text-muted">{{ ucfirst($entry->payment_method) }} · {{ $entry->settled_at->format('d M Y H:i') }}</div>
                                <div class="small text-muted">Marked by {{ $entry->settledBy->name ?? 'account no longer available' }}</div>
                            @endif
                        </td>
                        <td>
                            @if($entry->payment_status === 'pending')
                                <form method="POST" action="{{ route('fare-ledger.settle', $entry) }}" class="d-flex flex-wrap gap-1" onsubmit="return confirm('Record this payment as settled?')">
                                    @csrf @method('PATCH')
                                    <select name="payment_method" class="form-select form-select-sm" required aria-label="Settlement method">
                                        <option value="">Method</option><option value="cash">Cash</option><option value="bkash">bKash</option><option value="nagad">Nagad</option>
                                    </select>
                                    <button class="btn btn-success btn-sm text-nowrap">Mark settled</button>
                                </form>
                            @else
                                <span class="small text-muted">Recorded</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">No fare transactions for this month.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection