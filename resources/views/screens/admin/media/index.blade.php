@extends('layouts.admin.master')

@section('title', 'Media')

@push('styles')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
@endpush

@section('content')
    @php
        $total = $media->total();
        $shown = $media->count();
    @endphp

    <div class="crm-listing">
        @if (session('success'))
            <div class="aqua-flash success">{{ session('success') }}</div>
        @endif

        <div class="crm-listing__toolbar">
            <form method="GET" action="{{ route('admin.media.index') }}" class="crm-listing__filters">
                <div class="crm-search">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input
                        type="text"
                        name="q"
                        value="{{ $search }}"
                        placeholder="Search media..."
                        class="aqua-input"
                    >
                </div>
            </form>
            <div class="crm-listing__actions">
                <a href="{{ route('admin.media.create') }}" class="btn-aqua">
                    <i class="fa-solid fa-plus"></i> New Media
                </a>
            </div>
        </div>

        <div class="crm-listing__table">
            <div class="aqua-table-wrap">
                <table class="aqua-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Image</th>
                            <th>Title</th>
                            <th>Slug</th>
                            <th>Permalink</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($media as $item)
                            <tr>
                                <td>{{ $media->firstItem() + $loop->index }}</td>
                                <td>
                                    @if ($item->image_url)
                                        <button
                                            type="button"
                                            class="media-thumb-btn"
                                            title="Preview image"
                                            data-image-preview
                                            data-image-url="{{ $item->image_url }}"
                                            data-image-title="{{ $item->title }}"
                                        >
                                            <img src="{{ $item->image_url }}" alt="{{ $item->title }}">
                                        </button>
                                    @else
                                        <span class="btn-soft info">No image</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('admin.media.edit', $item) }}" class="crm-title-link">
                                        <strong>{{ $item->title }}</strong>
                                    </a>
                                </td>
                                <td>{{ $item->slug }}</td>
                                <td>
                                    @if ($item->image_url)
                                        <button
                                            type="button"
                                            class="crm-action-btn"
                                            title="Copy image URL"
                                            data-copy-url="{{ $item->image_url }}"
                                        >
                                            <i class="fa-regular fa-copy"></i>
                                        </button>
                                    @else
                                        <span class="btn-soft info">N/A</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="btn-soft {{ $item->status === 'active' ? 'success' : 'warning' }}">
                                        {{ ucfirst($item->status) }}
                                    </span>
                                </td>
                                <td>
                                    <div class="tank-actions">
                                        <a href="{{ route('admin.media.edit', $item) }}" class="crm-action-btn" title="Edit">
                                            <i class="fa-solid fa-pen"></i>
                                        </a>
                                        <form method="POST" action="{{ route('admin.media.destroy', $item) }}" data-media-delete data-media-name="{{ $item->title }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" class="crm-action-btn is-danger" data-media-delete-btn title="Delete">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7">
                                    <div class="crm-empty">No media</div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="crm-listing__footer">
                <div class="crm-listing__count">{{ $shown }} of {{ $total }} shown</div>
                @if ($media->hasPages())
                    <div class="crm-listing__pager">
                        {{ $media->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="media-preview-modal" id="media-preview-modal" hidden aria-hidden="true">
        <div class="media-preview-modal__backdrop" data-preview-close></div>
        <div class="media-preview-modal__dialog" role="dialog" aria-modal="true" aria-labelledby="media-preview-title">
            <div class="media-preview-modal__head">
                <h3 id="media-preview-title">Image preview</h3>
                <button type="button" class="media-preview-modal__close" data-preview-close aria-label="Close">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
            <div class="media-preview-modal__body">
                <img src="" alt="Preview" id="media-preview-img">
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        .crm-title-link {
            color: var(--crm-text);
            text-decoration: none;
        }
        .crm-title-link:hover {
            color: var(--crm-purple);
        }
        .media-thumb-btn {
            display: inline-flex;
            padding: 0;
            border: 1px solid var(--crm-border);
            border-radius: 8px;
            overflow: hidden;
            background: transparent;
            cursor: pointer;
            transition: transform 0.15s, box-shadow 0.15s;
        }
        .media-thumb-btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.18);
        }
        .media-thumb-btn img {
            width: 44px;
            height: 44px;
            object-fit: cover;
            display: block;
        }
        .media-preview-modal {
            position: fixed;
            inset: 0;
            z-index: 1200;
            display: grid;
            place-items: center;
            padding: 20px;
        }
        .media-preview-modal[hidden] {
            display: none !important;
        }
        .media-preview-modal__backdrop {
            position: absolute;
            inset: 0;
            background: rgba(5, 8, 18, 0.72);
            backdrop-filter: blur(3px);
        }
        .media-preview-modal__dialog {
            position: relative;
            z-index: 1;
            width: min(920px, 100%);
            max-height: min(88vh, 860px);
            display: flex;
            flex-direction: column;
            border-radius: 16px;
            border: 1px solid var(--crm-border);
            background: var(--crm-surface);
            box-shadow: 0 24px 60px rgba(0, 0, 0, 0.45);
            overflow: hidden;
        }
        .media-preview-modal__head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 14px 16px;
            border-bottom: 1px solid var(--crm-border);
        }
        .media-preview-modal__head h3 {
            margin: 0;
            font-size: 1rem;
            color: var(--crm-text);
        }
        .media-preview-modal__close {
            width: 34px;
            height: 34px;
            border: 0;
            border-radius: 8px;
            background: var(--crm-surface-2);
            color: var(--crm-text-2);
            cursor: pointer;
        }
        .media-preview-modal__close:hover {
            color: var(--crm-text);
        }
        .media-preview-modal__body {
            padding: 16px;
            overflow: auto;
            display: grid;
            place-items: center;
            background: #0b1020;
        }
        .media-preview-modal__body img {
            max-width: 100%;
            max-height: calc(88vh - 110px);
            width: auto;
            height: auto;
            object-fit: contain;
            border-radius: 10px;
            display: block;
        }
    </style>
@endpush

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        const previewModal = document.getElementById('media-preview-modal');
        const previewImg = document.getElementById('media-preview-img');
        const previewTitle = document.getElementById('media-preview-title');

        function openImagePreview(url, title) {
            if (!previewModal || !previewImg) return;
            previewImg.src = url;
            previewImg.alt = title || 'Preview';
            if (previewTitle) previewTitle.textContent = title || 'Image preview';
            previewModal.hidden = false;
            previewModal.setAttribute('aria-hidden', 'false');
            document.body.style.overflow = 'hidden';
        }

        function closeImagePreview() {
            if (!previewModal || !previewImg) return;
            previewModal.hidden = true;
            previewModal.setAttribute('aria-hidden', 'true');
            previewImg.src = '';
            document.body.style.overflow = '';
        }

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && previewModal && !previewModal.hidden) {
                closeImagePreview();
            }
        });

        document.addEventListener('click', async (event) => {
            const previewBtn = event.target.closest('[data-image-preview]');
            if (previewBtn) {
                openImagePreview(
                    previewBtn.getAttribute('data-image-url') || '',
                    previewBtn.getAttribute('data-image-title') || 'Image preview'
                );
                return;
            }

            if (event.target.closest('[data-preview-close]')) {
                closeImagePreview();
                return;
            }

            const copyBtn = event.target.closest('[data-copy-url]');
            if (copyBtn) {
                const url = copyBtn.getAttribute('data-copy-url') || '';
                if (!url) return;

                try {
                    await navigator.clipboard.writeText(url);
                    const icon = copyBtn.querySelector('i');
                    if (icon) {
                        icon.className = 'fa-solid fa-check';
                        setTimeout(() => {
                            icon.className = 'fa-regular fa-copy';
                        }, 1200);
                    }
                    await Swal.fire({
                        toast: true,
                        position: 'top-end',
                        icon: 'success',
                        title: 'Image URL copied',
                        showConfirmButton: false,
                        timer: 1400,
                        customClass: { popup: 'aqua-swal' },
                    });
                } catch (_) {
                    await Swal.fire({
                        title: 'Copy failed',
                        text: 'Could not copy the image URL.',
                        icon: 'error',
                        buttonsStyling: false,
                        customClass: {
                            popup: 'aqua-swal',
                            confirmButton: 'btn-aqua',
                        },
                    });
                }
                return;
            }

            const button = event.target.closest('[data-media-delete-btn]');
            if (!button) return;

            const form = button.closest('[data-media-delete]');
            if (!form) return;

            const name = form.dataset.mediaName || 'this media';
            const result = await Swal.fire({
                title: 'Delete media?',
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
