@extends('layouts.admin.master')

@section('title', 'Edit Media')

@push('styles')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
@endpush

@section('content')
    <div class="aqua-panel">
        <div class="aqua-panel__head">
            <h3>Edit media</h3>
        </div>
        <div class="aqua-panel__body">
            <div class="aqua-flash" id="media-alert" hidden></div>

            <form
                id="media-form"
                method="POST"
                action="{{ route('admin.media.update', $mediaItem) }}"
                enctype="multipart/form-data"
                class="aqua-form"
                novalidate
            >
                @csrf
                @method('PUT')
                @include('screens.admin.media._form', ['mediaItem' => $mediaItem])
                <div class="aqua-form-actions" style="justify-content:flex-end">
                    <button type="submit" class="btn-aqua" id="media-submit-btn">
                        <span class="btn-label"><i class="fa-solid fa-floppy-disk"></i> Update media</span>
                        <span class="btn-loading" hidden>
                            <i class="fa-solid fa-circle-notch fa-spin"></i> Saving…
                        </span>
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="{{ asset('js/admin/file-upload.js') }}?v=3"></script>
    <script src="{{ asset('js/admin/media-form.js') }}?v=1"></script>
@endpush
