@extends('layouts.admin.master')

@section('title', 'Product Categories')

@push('styles')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <style>
        .crm-title-link { color: var(--crm-text); text-decoration: none; }
        .crm-title-link:hover { color: var(--crm-purple); }
    </style>
@endpush

@section('content')
    @php
        $total = $categories->total();
        $shown = $categories->count();
    @endphp

    <div class="crm-listing">
        @if (session('success'))
            <div class="aqua-flash success">{{ session('success') }}</div>
        @endif

        <div class="crm-listing__toolbar">
            <form method="GET" action="{{ route('admin.ecommerce.categories.index') }}" class="crm-listing__filters">
                <div class="crm-search">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input
                        type="text"
                        name="q"
                        value="{{ $search }}"
                        placeholder="Search categories..."
                        class="aqua-input"
                    >
                </div>
            </form>
            <div class="crm-listing__actions">
                <a href="{{ route('admin.ecommerce.categories.create') }}" class="btn-aqua">
                    <i class="fa-solid fa-plus"></i> New Category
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
                            <th>Parent</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($categories as $category)
                            <tr>
                                <td>{{ $categories->firstItem() + $loop->index }}</td>
                                <td>
                                    <a href="{{ route('admin.ecommerce.categories.edit', $category) }}" class="crm-title-link">
                                        <strong>{{ $category->name }}</strong>
                                    </a>
                                </td>
                                <td>
                                    <span class="btn-soft {{ $category->parent_id ? 'info' : 'success' }}">
                                        {{ $category->parent_id ? 'Sub' : 'Parent' }}
                                    </span>
                                </td>
                                <td>{{ $category->parent?->name ?? '—' }}</td>
                                <td>
                                    <span class="btn-soft {{ $category->is_active ? 'success' : 'warning' }}">
                                        {{ $category->is_active ? 'Active' : 'De-Active' }}
                                    </span>
                                </td>
                                <td>
                                    <div class="tank-actions">
                                        <a href="{{ route('admin.ecommerce.categories.edit', $category) }}" class="crm-action-btn" title="Edit">
                                            <i class="fa-solid fa-pen"></i>
                                        </a>
                                        <form method="POST" action="{{ route('admin.ecommerce.categories.destroy', $category) }}" data-ecommerce-delete data-item-name="{{ $category->name }}">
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
                                <td colspan="6">
                                    <div class="crm-empty">No categories</div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="crm-listing__footer">
                <div class="crm-listing__count">{{ $shown }} of {{ $total }} shown</div>
                @if ($categories->hasPages())
                    <div class="crm-listing__pager">
                        {{ $categories->links() }}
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
            const name = form.dataset.itemName || 'this category';
            const result = await Swal.fire({
                title: 'Delete category?',
                html: `Are you sure you want to delete <strong>${name}</strong>? Sub-categories will become parent categories.`,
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
