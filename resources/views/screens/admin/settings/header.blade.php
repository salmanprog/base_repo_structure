@extends('layouts.admin.master')

@section('title', 'Header Settings')

@section('content')
    @if (session('success'))
        <div class="aqua-flash success">{{ session('success') }}</div>
    @endif

    <form
        method="POST"
        action="{{ route('admin.settings.header.update') }}"
        enctype="multipart/form-data"
        class="aqua-form settings-header-form"
        novalidate
    >
        @csrf
        @method('PUT')

        <div class="aqua-panel settings-block">
            <div class="aqua-panel__body">
                <div class="settings-upload-grid">
                    <div class="aqua-field">
                        <label for="logo">Logo</label>
                        <div class="aqua-dropzone aqua-dropzone--header {{ $setting->logoUrl() ? 'has-image' : '' }}" data-file-upload>
                            <input type="hidden" name="remove_logo" value="0" data-remove-flag>
                            <button
                                type="button"
                                class="aqua-dropzone__remove"
                                data-clear-upload
                                title="Delete logo"
                                aria-label="Delete logo"
                                @if (! $setting->logoUrl()) hidden @endif
                            >
                                <i class="fa-solid fa-trash"></i>
                            </button>
                            <input
                                id="logo"
                                type="file"
                                name="logo"
                                class="aqua-dropzone__input {{ $errors->has('logo') ? 'is-invalid' : '' }}"
                                accept=".jpg,.jpeg,.png,.webp,.gif,.svg,image/png,image/jpeg,image/jpg,image/webp,image/gif,image/svg+xml"
                                data-file-input
                            >
                            <div class="aqua-dropzone__preview" data-file-preview @if (! $setting->logoUrl()) hidden @endif>
                                @if ($setting->logoUrl())
                                    <img src="{{ $setting->logoUrl() }}" alt="Site logo" data-file-preview-img>
                                @endif
                            </div>
                            <div class="aqua-dropzone__content" data-file-placeholder @if ($setting->logoUrl()) hidden @endif>
                                <div class="aqua-dropzone__icon"><i class="fa-solid fa-cloud-arrow-up"></i></div>
                                <strong>Drag & drop logo here</strong>
                                <span>or click to browse</span>
                                <small data-file-name>JPG, PNG, WEBP, GIF or SVG · max 5MB</small>
                            </div>
                        </div>
                        @error('logo')
                            <p class="aqua-field-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="aqua-field">
                        <label for="favicon">Favicon</label>
                        <div class="aqua-dropzone aqua-dropzone--header {{ $setting->faviconUrl() ? 'has-image' : '' }}" data-file-upload>
                            <input type="hidden" name="remove_favicon" value="0" data-remove-flag>
                            <button
                                type="button"
                                class="aqua-dropzone__remove"
                                data-clear-upload
                                title="Delete favicon"
                                aria-label="Delete favicon"
                                @if (! $setting->faviconUrl()) hidden @endif
                            >
                                <i class="fa-solid fa-trash"></i>
                            </button>
                            <input
                                id="favicon"
                                type="file"
                                name="favicon"
                                class="aqua-dropzone__input {{ $errors->has('favicon') ? 'is-invalid' : '' }}"
                                accept=".ico,.png,.jpg,.jpeg,.webp,.gif,.svg,image/png,image/x-icon,image/vnd.microsoft.icon,image/svg+xml"
                                data-file-input
                            >
                            <div class="aqua-dropzone__preview" data-file-preview @if (! $setting->faviconUrl()) hidden @endif>
                                @if ($setting->faviconUrl())
                                    <img src="{{ $setting->faviconUrl() }}" alt="Site favicon" data-file-preview-img>
                                @endif
                            </div>
                            <div class="aqua-dropzone__content" data-file-placeholder @if ($setting->faviconUrl()) hidden @endif>
                                <div class="aqua-dropzone__icon"><i class="fa-solid fa-icons"></i></div>
                                <strong>Drag & drop favicon here</strong>
                                <span>or click to browse</span>
                                <small data-file-name>ICO, PNG, SVG · max 2MB</small>
                            </div>
                        </div>
                        @error('favicon')
                            <p class="aqua-field-error">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        <div class="aqua-panel settings-block">
            <div class="aqua-panel__body">
                <div class="aqua-form-grid settings-contact-grid">
                    <div class="aqua-field">
                        <label for="email">Email Address</label>
                        <input
                            id="email"
                            type="email"
                            name="email"
                            value="{{ old('email', $setting->email) }}"
                            class="aqua-input {{ $errors->has('email') ? 'is-invalid' : '' }}"
                            placeholder="e.g. info@example.com"
                        >
                        @error('email')
                            <p class="aqua-field-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="aqua-field">
                        <label for="phone">Contact Number</label>
                        <input
                            id="phone"
                            type="text"
                            name="phone"
                            value="{{ old('phone', $setting->phone) }}"
                            class="aqua-input {{ $errors->has('phone') ? 'is-invalid' : '' }}"
                            placeholder="e.g. (555) 123-4567"
                        >
                        @error('phone')
                            <p class="aqua-field-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="aqua-field aqua-field--full">
                        <label for="address">Address</label>
                        <textarea
                            id="address"
                            name="address"
                            rows="3"
                            class="aqua-input {{ $errors->has('address') ? 'is-invalid' : '' }}"
                            placeholder="Street, city, state, zip"
                        >{{ old('address', $setting->address) }}</textarea>
                        @error('address')
                            <p class="aqua-field-error">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        <div class="aqua-panel settings-block">
            <div class="aqua-panel__body">
                <div id="social-links" class="social-links" data-social-links></div>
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
                Update header
            </button>
        </div>
    </form>
@endsection

@push('scripts')
    <script type="application/json" id="social-links-data">@json(old('social_links', $socialLinks ?? []))</script>
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.16/jquery.mask.min.js"></script>
    <script src="{{ asset('js/admin/file-upload.js') }}?v=4"></script>
    <script src="{{ asset('js/admin/social-links.js') }}?v=2"></script>
    <script>
        jQuery(function ($) {
            $('#phone').mask('(000) 000-0000');
        });
    </script>
@endpush

