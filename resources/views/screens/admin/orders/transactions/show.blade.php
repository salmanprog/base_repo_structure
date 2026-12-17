@extends('layouts.admin.master')

@section('title', 'Transaction '.$transaction->transaction_number)

@section('content')
    <div class="settings-header-actions" style="margin-bottom:16px">
        <a href="{{ route('admin.orders.transactions.index') }}" class="btn-aqua-outline">
            <i class="fa-solid fa-arrow-left"></i>
            Back to transactions
        </a>
    </div>

    <div class="page-form-layout">
        <div class="page-form-layout__main">
            <div class="aqua-panel">
                <div class="aqua-panel__head"><h3>Transaction details</h3></div>
                <div class="aqua-panel__body">
                    <div class="aqua-form-grid">
                        <div class="aqua-field">
                            <label>Transaction number</label>
                            <div><strong>{{ $transaction->transaction_number }}</strong></div>
                        </div>
                        <div class="aqua-field">
                            <label>Amount</label>
                            <div style="font-weight:700">{{ number_format((float) $transaction->amount, 2) }}</div>
                        </div>
                        <div class="aqua-field">
                            <label>Payment method</label>
                            <div>{{ $transaction->payment_method ? ucfirst($transaction->payment_method) : '—' }}</div>
                        </div>
                        <div class="aqua-field">
                            <label>Status</label>
                            <div>
                                @php
                                    $statusClass = match ($transaction->status) {
                                        'paid' => 'success',
                                        'failed' => 'danger',
                                        'refunded' => 'warning',
                                        default => 'info',
                                    };
                                @endphp
                                <span class="btn-soft {{ $statusClass }}">{{ ucfirst($transaction->status) }}</span>
                            </div>
                        </div>
                        <div class="aqua-field aqua-field--full">
                            <label>Gateway reference</label>
                            <div>{{ $transaction->gateway_reference ?: '—' }}</div>
                        </div>
                        <div class="aqua-field aqua-field--full">
                            <label>Date</label>
                            <div>{{ optional($transaction->created_at)->format('M j, Y g:i A') }}</div>
                        </div>
                        @if ($transaction->notes)
                            <div class="aqua-field aqua-field--full">
                                <label>Notes</label>
                                <div>{{ $transaction->notes }}</div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <aside class="page-form-layout__sidebar">
            <div class="aqua-panel">
                <div class="aqua-panel__head"><h3>Related order</h3></div>
                <div class="aqua-panel__body">
                    @if ($transaction->order)
                        <p style="margin:0 0 8px">
                            <a href="{{ route('admin.orders.orders.show', $transaction->order) }}" class="crm-title-link">
                                <strong>{{ $transaction->order->order_number }}</strong>
                            </a>
                        </p>
                        <p class="aqua-field-hint" style="margin:0">{{ $transaction->order->name }}</p>
                        <p class="aqua-field-hint" style="margin:4px 0 0">{{ $transaction->order->email }}</p>
                        <p style="margin:12px 0 0;font-weight:700">
                            {{ number_format((float) $transaction->order->subtotal, 2) }}
                        </p>
                    @else
                        <p class="aqua-field-hint" style="margin:0">No related order</p>
                    @endif
                </div>
            </div>
        </aside>
    </div>
@endsection
