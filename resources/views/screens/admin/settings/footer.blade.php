@extends('layouts.admin.master')

@section('title', 'Footer Settings')

@include('screens.admin.partials.summernote-assets')

@section('content')
    @if (session('success'))
        <div class="aqua-flash success">{{ session('success') }}</div>
    @endif

    <form
        method="POST"
        action="{{ route('admin.settings.footer.update') }}"
        enctype="multipart/form-data"
        class="aqua-form settings-header-form"
        novalidate
    >
        @csrf
        @method('PUT')

        <div class="aqua-panel settings-block">
            <div class="aqua-panel__body">
                <div class="settings-upload-grid settings-footer-grid">
                    <div class="aqua-field">
                        <label for="footer_logo">Footer Logo</label>
                        <div class="aqua-dropzone aqua-dropzone--header {{ $setting->footerLogoUrl() ? 'has-image' : '' }}" data-file-upload>
                            <input type="hidden" name="remove_footer_logo" value="0" data-remove-flag>
                            <button
                                type="button"
                                class="aqua-dropzone__remove"
                                data-clear-upload
                                title="Delete footer logo"
                                aria-label="Delete footer logo"
                                @if (! $setting->footerLogoUrl()) hidden @endif
                            >
                                <i class="fa-solid fa-trash"></i>
                            </button>
                            <input
                                id="footer_logo"
                                type="file"
                                name="footer_logo"
                                class="aqua-dropzone__input {{ $errors->has('footer_logo') ? 'is-invalid' : '' }}"
                                accept=".jpg,.jpeg,.png,.webp,.gif,.svg,image/png,image/jpeg,image/jpg,image/webp,image/gif,image/svg+xml"
                                data-file-input
                            >
                            <div class="aqua-dropzone__preview" data-file-preview @if (! $setting->footerLogoUrl()) hidden @endif>
                                @if ($setting->footerLogoUrl())
                                    <img src="{{ $setting->footerLogoUrl() }}" alt="Footer logo" data-file-preview-img>
                                @endif
                            </div>
                            <div class="aqua-dropzone__content" data-file-placeholder @if ($setting->footerLogoUrl()) hidden @endif>
                                <div class="aqua-dropzone__icon"><i class="fa-solid fa-cloud-arrow-up"></i></div>
                                <strong>Drag & drop footer logo here</strong>
                                <span>or click to browse</span>
                                <small data-file-name>JPG, PNG, WEBP, GIF or SVG · max 5MB</small>
                            </div>
                        </div>
                        @error('footer_logo')
                            <p class="aqua-field-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="aqua-field">
                        <div class="summernote-field-head">
                            <label for="footer_description">Footer Description</label>
                            <button type="button" class="btn-aqua-media" data-open-media-picker data-editor="#footer_description">
                                <i class="fa-solid fa-image"></i>
                                Media
                            </button>
                        </div>
                        <textarea
                            id="footer_description"
                            name="footer_description"
                            class="aqua-input {{ $errors->has('footer_description') ? 'is-invalid' : '' }}"
                            rows="8"
                            placeholder="Footer description"
                            data-summernote
                            data-height="200"
                        >{{ old('footer_description', $setting->footer_description) }}</textarea>
                        @error('footer_description')
                            <p class="aqua-field-error">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        <div class="aqua-panel settings-block">
            <div class="aqua-panel__body">
                <div class="aqua-form-grid settings-contact-grid">
                    <div class="aqua-field aqua-field--full">
                        <label for="footer_copyright">Copyright Text</label>
                        <input
                            id="footer_copyright"
                            type="text"
                            name="footer_copyright"
                            value="{{ old('footer_copyright', $setting->footer_copyright) }}"
                            class="aqua-input {{ $errors->has('footer_copyright') ? 'is-invalid' : '' }}"
                            placeholder="e.g. © 2026 Company Name. All rights reserved."
                        >
                        @error('footer_copyright')
                            <p class="aqua-field-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="aqua-field">
                        <label for="footer_email">Email Address</label>
                        <input
                            id="footer_email"
                            type="email"
                            name="footer_email"
                            value="{{ old('footer_email', $setting->footer_email) }}"
                            class="aqua-input {{ $errors->has('footer_email') ? 'is-invalid' : '' }}"
                            placeholder="e.g. info@example.com"
                        >
                        @error('footer_email')
                            <p class="aqua-field-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="aqua-field">
                        <label for="footer_phone">Contact Number</label>
                        <input
                            id="footer_phone"
                            type="text"
                            name="footer_phone"
                            value="{{ old('footer_phone', $setting->footer_phone) }}"
                            class="aqua-input {{ $errors->has('footer_phone') ? 'is-invalid' : '' }}"
                            placeholder="e.g. (555) 123-4567"
                        >
                        @error('footer_phone')
                            <p class="aqua-field-error">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        <div class="aqua-panel settings-block">
            <div class="aqua-panel__body">
                <div
                    id="footer-social-links"
                    class="social-links"
                    data-social-links
                    data-social-field="footer_social_links"
                    data-social-data="#footer-social-links-data"
                ></div>
                <div class="social-links__actions">
                    <button type="button" class="btn-aqua-outline" data-add-social-link>
                        <i class="fa-solid fa-plus"></i>
                        Add New Social Icon
                    </button>
                </div>
            </div>
        </div>

        <div class="settings-header-actions">
            <button type="submit" class="btn-aqua">
                <i class="fa-solid fa-floppy-disk"></i>
                Update footer
            </button>
        </div>
    </form>
@endsection

@push('scripts')
    <script type="application/json" id="footer-social-links-data">@json(old('footer_social_links', $socialLinks ?? []))</script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.16/jquery.mask.min.js"></script>
    <script src="{{ asset('js/admin/file-upload.js') }}?v=4"></script>
    <script src="{{ asset('js/admin/social-links.js') }}?v=2"></script>
    <script>
        jQuery(function ($) {
            $('#footer_phone').mask('(000) 000-0000');
        });
    </script>
@endpush
