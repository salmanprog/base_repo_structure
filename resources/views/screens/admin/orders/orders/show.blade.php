@extends('layouts.admin.master')

@section('title', 'Order '.$order->order_number)

@section('content')
    <div class="settings-header-actions" style="margin-bottom:16px">
        <a href="{{ route('admin.orders.orders.index') }}" class="btn-aqua-outline">
            <i class="fa-solid fa-arrow-left"></i>
            Back to orders
        </a>
    </div>

    <div class="page-form-layout">
        <div class="page-form-layout__main">
            <div class="aqua-panel">
                <div class="aqua-panel__head">
                    <h3>Order items</h3>
                </div>
                <div class="aqua-panel__body">
                    <div class="aqua-table-wrap">
                        <table class="aqua-table">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Unit price</th>
                                    <th>Qty</th>
                                    <th>Line total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($order->items as $item)
                                    <tr>
                                        <td>
                                            <div style="display:flex;align-items:center;gap:10px">
                                                @if ($item->image_url)
                                                    <img src="{{ $item->image_url }}" alt="" style="width:42px;height:42px;object-fit:cover;border-radius:8px">
                                                @endif
                                                <strong>{{ $item->product_name }}</strong>
                                            </div>
                                        </td>
                                        <td>{{ number_format((float) $item->unit_price, 2) }}</td>
                                        <td>{{ $item->quantity }}</td>
                                        <td>{{ number_format((float) $item->line_total, 2) }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4"><div class="crm-empty">No items</div></td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            @if ($order->notes)
                <div class="aqua-panel" style="margin-top:16px">
                    <div class="aqua-panel__head"><h3>Notes</h3></div>
                    <div class="aqua-panel__body">
                        <p style="margin:0;color:var(--crm-text-2)">{{ $order->notes }}</p>
                    </div>
                </div>
            @endif

            @if ($order->transactions->isNotEmpty())
                <div class="aqua-panel" style="margin-top:16px">
                    <div class="aqua-panel__head"><h3>Related transactions</h3></div>
                    <div class="aqua-panel__body">
                        <div class="aqua-table-wrap">
                            <table class="aqua-table">
                                <thead>
                                    <tr>
                                        <th>Transaction</th>
                                        <th>Amount</th>
                                        <th>Method</th>
                                        <th>Status</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($order->transactions as $txn)
                                        <tr>
                                            <td>{{ $txn->transaction_number }}</td>
                                            <td>{{ number_format((float) $txn->amount, 2) }}</td>
                                            <td>{{ $txn->payment_method ? ucfirst($txn->payment_method) : '—' }}</td>
                                            <td>{{ ucfirst($txn->status) }}</td>
                                            <td>
                                                <a href="{{ route('admin.orders.transactions.show', $txn) }}" class="crm-action-btn" title="View">
                                                    <i class="fa-solid fa-eye"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @endif
        </div>

        <aside class="page-form-layout__sidebar">
            <div class="aqua-panel">
                <div class="aqua-panel__head"><h3>Order summary</h3></div>
                <div class="aqua-panel__body">
                    <p style="margin:0 0 8px"><strong>{{ $order->order_number }}</strong></p>
                    <p class="aqua-field-hint" style="margin:0 0 12px">{{ optional($order->created_at)->format('M j, Y g:i A') }}</p>
                    <div class="aqua-field">
                        <label>Order status</label>
                        <div><span class="btn-soft info">{{ ucfirst($order->status) }}</span></div>
                    </div>
                    <div class="aqua-field" style="margin-top:12px">
                        <label>Payment status</label>
                        <div>
                            @php
                                $payClass = match ($order->payment_status) {
                                    'paid' => 'success',
                                    'failed' => 'danger',
                                    default => 'warning',
                                };
                            @endphp
                            <span class="btn-soft {{ $payClass }}">{{ ucfirst($order->payment_status) }}</span>
                        </div>
                    </div>
                    <div class="aqua-field" style="margin-top:12px">
                        <label>Total</label>
                        <div style="font-size:1.15rem;font-weight:700">{{ number_format((float) $order->subtotal, 2) }}</div>
                    </div>
                </div>
            </div>

            <div class="aqua-panel">
                <div class="aqua-panel__head"><h3>Customer</h3></div>
                <div class="aqua-panel__body">
                    <p style="margin:0 0 6px"><strong>{{ $order->name }}</strong></p>
                    <p class="aqua-field-hint" style="margin:0">{{ $order->email }}</p>
                    @if ($order->phone)
                        <p class="aqua-field-hint" style="margin:6px 0 0">{{ $order->phone }}</p>
                    @endif
                </div>
            </div>

            <div class="aqua-panel">
                <div class="aqua-panel__head"><h3>Delivery</h3></div>
                <div class="aqua-panel__body" style="color:var(--crm-text-2);line-height:1.5">
                    <div>{{ $order->address_line1 ?: '—' }}</div>
                    @if ($order->address_line2)<div>{{ $order->address_line2 }}</div>@endif
                    <div>
                        {{ collect([$order->city, $order->state, $order->postal_code])->filter()->implode(', ') }}
                    </div>
                    @if ($order->country)<div>{{ $order->country }}</div>@endif
                </div>
            </div>
        </aside>
    </div>
@endsection
