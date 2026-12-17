@extends('layouts.admin.master')

@section('title', 'Transactions')

@push('styles')
    <style>
        .crm-title-link { color: var(--crm-text); text-decoration: none; }
        .crm-title-link:hover { color: var(--crm-purple); }
    </style>
@endpush

@section('content')
    @php
        $total = $transactions->total();
        $shown = $transactions->count();
    @endphp

    <div class="crm-listing">
        @if (session('success'))
            <div class="aqua-flash success">{{ session('success') }}</div>
        @endif

        <div class="crm-listing__toolbar">
            <form method="GET" action="{{ route('admin.orders.transactions.index') }}" class="crm-listing__filters">
                <div class="crm-search">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input
                        type="text"
                        name="q"
                        value="{{ $search }}"
                        placeholder="Search transactions..."
                        class="aqua-input"
                    >
                </div>
            </form>
        </div>

        <div class="crm-listing__table">
            <div class="aqua-table-wrap">
                <table class="aqua-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Transaction</th>
                            <th>Order</th>
                            <th>Customer</th>
                            <th>Method</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($transactions as $transaction)
                            <tr>
                                <td>{{ $transactions->firstItem() + $loop->index }}</td>
                                <td>
                                    <a href="{{ route('admin.orders.transactions.show', $transaction) }}" class="crm-title-link">
                                        <strong>{{ $transaction->transaction_number }}</strong>
                                    </a>
                                </td>
                                <td>
                                    @if ($transaction->order)
                                        <a href="{{ route('admin.orders.orders.show', $transaction->order) }}" class="crm-title-link">
                                            {{ $transaction->order->order_number }}
                                        </a>
                                    @else
                                        —
                                    @endif
                                </td>
                                <td>
                                    @if ($transaction->order)
                                        <div>{{ $transaction->order->name }}</div>
                                        <div class="aqua-field-hint" style="margin:2px 0 0">{{ $transaction->order->email }}</div>
                                    @else
                                        —
                                    @endif
                                </td>
                                <td>{{ $transaction->payment_method ? ucfirst($transaction->payment_method) : '—' }}</td>
                                <td>{{ number_format((float) $transaction->amount, 2) }}</td>
                                <td>
                                    @php
                                        $statusClass = match ($transaction->status) {
                                            'paid' => 'success',
                                            'failed' => 'danger',
                                            'refunded' => 'warning',
                                            default => 'info',
                                        };
                                    @endphp
                                    <span class="btn-soft {{ $statusClass }}">{{ ucfirst($transaction->status) }}</span>
                                </td>
                                <td>{{ optional($transaction->created_at)->format('M j, Y') }}</td>
                                <td>
                                    <div class="tank-actions">
                                        <a href="{{ route('admin.orders.transactions.show', $transaction) }}" class="crm-action-btn" title="View">
                                            <i class="fa-solid fa-eye"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9">
                                    <div class="crm-empty">No transactions found</div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="crm-listing__footer">
                <div class="crm-listing__count">{{ $shown }} of {{ $total }} shown</div>
                @if ($transactions->hasPages())
                    <div class="crm-listing__pager">
                        {{ $transactions->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
