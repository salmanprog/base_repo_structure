@extends('layouts.admin.master')

@section('title', 'Products')

@push('styles')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <style>
        .crm-title-link { color: var(--crm-text); text-decoration: none; }
        .crm-title-link:hover { color: var(--crm-purple); }
    </style>
@endpush

@section('content')
    @php
        $total = $products->total();
        $shown = $products->count();
    @endphp

    <div class="crm-listing">
        @if (session('success'))
            <div class="aqua-flash success">{{ session('success') }}</div>
        @endif

        <div class="crm-listing__toolbar">
            <form method="GET" action="{{ route('admin.ecommerce.products.index') }}" class="crm-listing__filters">
                <div class="crm-search">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input
                        type="text"
                        name="q"
                        value="{{ $search }}"
                        placeholder="Search products..."
                        class="aqua-input"
                    >
                </div>
            </form>
            <div class="crm-listing__actions">
                <a href="{{ route('admin.ecommerce.products.create') }}" class="btn-aqua">
                    <i class="fa-solid fa-plus"></i> New Product
                </a>
            </div>
        </div>

        <div class="crm-listing__table">
            <div class="aqua-table-wrap">
                <table class="aqua-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Type</th>
                            <th>Category</th>
                            <th>Price</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($products as $product)
                            <tr>
                                <td>{{ $products->firstItem() + $loop->index }}</td>
                                <td>
                                    <a href="{{ route('admin.ecommerce.products.edit', $product) }}" class="crm-title-link">
                                        <strong>{{ $product->name }}</strong>
                                    </a>
                                </td>
                                <td>
                                    <span class="btn-soft {{ $product->isVariable() ? 'info' : 'success' }}">
                                        {{ $product->isVariable() ? 'Variable' : 'Simple' }}
                                    </span>
                                </td>
                                <td>{{ $product->productCategory?->display_name ?? '—' }}</td>
                                <td>
                                    @if ($product->isVariable())
                                        {{ $product->variations->count() }} {{ \Illuminate\Support\Str::plural('variation', $product->variations->count()) }}
                                    @else
                                        {{ number_format((float) ($product->price ?? 0), 2) }}
                                    @endif
                                </td>
                                <td>
                                    <span class="btn-soft {{ $product->is_active ? 'success' : 'warning' }}">
                                        {{ $product->is_active ? 'Active' : 'De-Active' }}
                                    </span>
                                </td>
                                <td>
                                    <div class="tank-actions">
                                        <a href="{{ route('admin.ecommerce.products.edit', $product) }}" class="crm-action-btn" title="Edit">
                                            <i class="fa-solid fa-pen"></i>
                                        </a>
                                        <form method="POST" action="{{ route('admin.ecommerce.products.destroy', $product) }}" data-ecommerce-delete data-item-name="{{ $product->name }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" class="crm-action-btn is-danger" data-ecommerce-delete-btn title="Delete">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7">
                                    <div class="crm-empty">No products</div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="crm-listing__footer">
                <div class="crm-listing__count">{{ $shown }} of {{ $total }} shown</div>
                @if ($products->hasPages())
                    <div class="crm-listing__pager">
                        {{ $products->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener('click', async (event) => {
            const button = event.target.closest('[data-ecommerce-delete-btn]');
            if (!button) return;
            const form = button.closest('[data-ecommerce-delete]');
            if (!form) return;
            const name = form.dataset.itemName || 'this product';
            const result = await Swal.fire({
                title: 'Delete product?',
                html: `Are you sure you want to delete <strong>${name}</strong>?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, delete',
                cancelButtonText: 'Cancel',
                reverseButtons: true,
                focusCancel: true,
                buttonsStyling: false,
                customClass: {
                    popup: 'aqua-swal',
                    confirmButton: 'btn-aqua',
                    cancelButton: 'btn-aqua-outline',
                },
            });
            if (result.isConfirmed) form.submit();
        });
    </script>
@endpush
