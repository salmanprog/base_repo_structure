@extends('layouts.admin.master')

@section('title', 'Orders')

@push('styles')
    <style>
        .crm-title-link { color: var(--crm-text); text-decoration: none; }
        .crm-title-link:hover { color: var(--crm-purple); }
    </style>
@endpush

@section('content')
    @php
        $total = $orders->total();
        $shown = $orders->count();
    @endphp

    <div class="crm-listing">
        @if (session('success'))
            <div class="aqua-flash success">{{ session('success') }}</div>
        @endif

        <div class="crm-listing__toolbar">
            <form method="GET" action="{{ route('admin.orders.orders.index') }}" class="crm-listing__filters">
                <div class="crm-search">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input
                        type="text"
                        name="q"
                        value="{{ $search }}"
                        placeholder="Search orders..."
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
                            <th>Order</th>
                            <th>Customer</th>
                            <th>Payment</th>
                            <th>Status</th>
                            <th>Total</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($orders as $order)
                            <tr>
                                <td>{{ $orders->firstItem() + $loop->index }}</td>
                                <td>
                                    <a href="{{ route('admin.orders.orders.show', $order) }}" class="crm-title-link">
                                        <strong>{{ $order->order_number }}</strong>
                                    </a>
                                    <div class="aqua-field-hint" style="margin:2px 0 0">{{ $order->items_count }} item(s)</div>
                                </td>
                                <td>
                                    <div>{{ $order->name }}</div>
                                    <div class="aqua-field-hint" style="margin:2px 0 0">{{ $order->email }}</div>
                                </td>
                                <td>
                                    @php
                                        $payClass = match ($order->payment_status) {
                                            'paid' => 'success',
                                            'failed' => 'danger',
                                            default => 'warning',
                                        };
                                    @endphp
                                    <span class="btn-soft {{ $payClass }}">{{ ucfirst($order->payment_status) }}</span>
                                </td>
                                <td>
                                    <span class="btn-soft info">{{ ucfirst($order->status) }}</span>
                                </td>
                                <td>{{ number_format((float) $order->subtotal, 2) }}</td>
                                <td>{{ optional($order->created_at)->format('M j, Y') }}</td>
                                <td>
                                    <div class="tank-actions">
                                        <a href="{{ route('admin.orders.orders.show', $order) }}" class="crm-action-btn" title="View">
                                            <i class="fa-solid fa-eye"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8">
                                    <div class="crm-empty">No orders found</div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="crm-listing__footer">
                <div class="crm-listing__count">{{ $shown }} of {{ $total }} shown</div>
                @if ($orders->hasPages())
                    <div class="crm-listing__pager">
                        {{ $orders->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
