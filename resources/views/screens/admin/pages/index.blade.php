@extends('layouts.admin.master')

@section('title', 'Pages')

@push('styles')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
@endpush

@section('content')
    @php
        $total = $pages->total();
        $shown = $pages->count();
    @endphp

    <div class="crm-listing">
        @if (session('success'))
            <div class="aqua-flash success">{{ session('success') }}</div>
        @endif

        <div class="crm-listing__toolbar">
            <form method="GET" action="{{ route('admin.pages.index') }}" class="crm-listing__filters">
                <div class="crm-search">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input
                        type="text"
                        name="q"
                        value="{{ $search }}"
                        placeholder="Search pages..."
                        class="aqua-input"
                    >
                </div>
            </form>
            <div class="crm-listing__actions">
                <a href="{{ route('admin.pages.create') }}" class="btn-aqua">
                    <i class="fa-solid fa-plus"></i> New Page
                </a>
            </div>
        </div>

        <div class="crm-listing__table">
            <div class="aqua-table-wrap">
                <table class="aqua-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Title</th>
                            <th>Slug</th>
                            <th>Template</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($pages as $page)
                            <tr>
                                <td>{{ $pages->firstItem() + $loop->index }}</td>
                                <td><strong>{{ $page->title }}</strong></td>
                                <td>{{ $page->slug }}</td>
                                <td>{{ $page->template }}</td>
                                <td>
                                    <span class="btn-soft {{ $page->status === 'published' ? 'success' : 'warning' }}">
                                        {{ ucfirst($page->status) }}
                                    </span>
                                </td>
                                <td>
                                    <div class="tank-actions">
                                        <a href="{{ route('admin.pages.edit', $page) }}" class="crm-action-btn" title="Edit">
                                            <i class="fa-solid fa-pen"></i>
                                        </a>
                                        <form method="POST" action="{{ route('admin.pages.destroy', $page) }}" data-page-delete data-page-name="{{ $page->title }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" class="crm-action-btn is-danger" data-page-delete-btn title="Delete">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6">
                                    <div class="crm-empty">No pages</div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="crm-listing__footer">
                <div class="crm-listing__count">{{ $shown }} of {{ $total }} shown</div>
                @if ($pages->hasPages())
                    <div class="crm-listing__pager">
                        {{ $pages->links() }}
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
            const button = event.target.closest('[data-page-delete-btn]');
            if (!button) return;

            const form = button.closest('[data-page-delete]');
            if (!form) return;

            const name = form.dataset.pageName || 'this page';
            const result = await Swal.fire({
                title: 'Delete page?',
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

            if (result.isConfirmed) {
                form.submit();
            }
        });
    </script>
@endpush
