@extends('layouts.admin.master')

@section('title', 'Blog Posts')

@push('styles')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <style>
        .crm-title-link { color: var(--crm-text); text-decoration: none; }
        .crm-title-link:hover { color: var(--crm-purple); }
    </style>
@endpush

@section('content')
    @php
        $total = $posts->total();
        $shown = $posts->count();
    @endphp

    <div class="crm-listing">
        @if (session('success'))
            <div class="aqua-flash success">{{ session('success') }}</div>
        @endif

        <div class="crm-listing__toolbar">
            <form method="GET" action="{{ route('admin.blog.posts.index') }}" class="crm-listing__filters">
                <div class="crm-search">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input
                        type="text"
                        name="q"
                        value="{{ $search }}"
                        placeholder="Search posts..."
                        class="aqua-input"
                    >
                </div>
            </form>
            <div class="crm-listing__actions">
                <a href="{{ route('admin.blog.posts.create') }}" class="btn-aqua">
                    <i class="fa-solid fa-plus"></i> New Post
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
                            <th>Category</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($posts as $post)
                            <tr>
                                <td>{{ $posts->firstItem() + $loop->index }}</td>
                                <td>
                                    <a href="{{ route('admin.blog.posts.edit', $post) }}" class="crm-title-link">
                                        <strong>{{ $post->title }}</strong>
                                    </a>
                                </td>
                                <td>{{ $post->category?->title ?? '—' }}</td>
                                <td>
                                    <span class="btn-soft {{ $post->status === 'published' ? 'success' : 'warning' }}">
                                        {{ ucfirst($post->status) }}
                                    </span>
                                </td>
                                <td>
                                    <div class="tank-actions">
                                        <a href="{{ route('admin.blog.posts.edit', $post) }}" class="crm-action-btn" title="Edit">
                                            <i class="fa-solid fa-pen"></i>
                                        </a>
                                        <form method="POST" action="{{ route('admin.blog.posts.destroy', $post) }}" data-blog-delete data-item-name="{{ $post->title }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" class="crm-action-btn is-danger" data-blog-delete-btn title="Delete">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5">
                                    <div class="crm-empty">No posts</div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="crm-listing__footer">
                <div class="crm-listing__count">{{ $shown }} of {{ $total }} shown</div>
                @if ($posts->hasPages())
                    <div class="crm-listing__pager">
                        {{ $posts->links() }}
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
            const button = event.target.closest('[data-blog-delete-btn]');
            if (!button) return;
            const form = button.closest('[data-blog-delete]');
            if (!form) return;
            const name = form.dataset.itemName || 'this post';
            const result = await Swal.fire({
                title: 'Delete post?',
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
