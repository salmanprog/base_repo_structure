@php
    /** @var \App\Models\Page|null $page */
    $page = $page ?? null;
    $customFields = old('custom_fields', $customFields ?? []);
    $selectedTemplate = old('template', $page->template ?? 'default');
    $imageUrl = $page->image_url ?? null;

    $pageSections = [];
    foreach ($customFields as $field) {
        $key = (string) ($field['key'] ?? $field['meta_key'] ?? '');
        if (! preg_match('/^section_(\d+)_(name|title|image|description)$/', $key, $matches)) {
            continue;
        }
        $index = (int) $matches[1];
        $pageSections[$index][$matches[2]] = $field['value'] ?? $field['meta_value'] ?? '';
    }
    ksort($pageSections);
    $pageSections = array_values($pageSections);
@endphp

<div class="page-form-layout">
    <div class="page-form-layout__main">
        <div class="aqua-panel">
            <div class="aqua-panel__body">
                <div class="aqua-form-grid">
                    <div class="aqua-field aqua-field--full">
                        <label for="title">Title <span>*</span></label>
                        <input
                            id="title"
                            type="text"
                            name="title"
                            value="{{ old('title', $page->title ?? '') }}"
                            class="aqua-input {{ $errors->has('title') ? 'is-invalid' : '' }}"
                            placeholder="e.g. About Us"
                            required
                        >
                        @error('title')
                            <p class="aqua-field-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="aqua-field aqua-field--full">
                        <div class="summernote-field-head">
                            <label for="description">Description</label>
                            <button type="button" class="btn-aqua-media" data-open-media-picker data-editor="#description">
                                <i class="fa-solid fa-image"></i>
                                Media
                            </button>
                        </div>
                        <textarea
                            id="description"
                            name="description"
                            class="aqua-input {{ $errors->has('description') ? 'is-invalid' : '' }}"
                            rows="8"
                            placeholder="Main page content"
                            data-summernote
                            data-height="240"
                        >{{ old('description', $page->description ?? '') }}</textarea>
                        @error('description')
                            <p class="aqua-field-error">{{ $message }}</p>
                        @enderror
                    </div>

                </div>
            </div>
        </div>

        <div class="aqua-panel" style="margin-top:16px">
            <div class="aqua-panel__body">
                <div id="page-sections" class="page-sections" data-page-sections></div>
                <div class="page-sections__actions">
                    <button type="button" class="btn-aqua-outline page-sections__add" data-add-page-section>
                        <i class="fa-solid fa-plus"></i>
                        Add New Section
                    </button>
                </div>
            </div>
        </div>

        <div class="aqua-panel" style="margin-top:16px">
            <div class="aqua-panel__body">
                <div class="aqua-form-grid">
                    <div class="aqua-field aqua-field--full">
                        <label for="seo_title">Meta Title</label>
                        <input
                            id="seo_title"
                            type="text"
                            name="seo_title"
                            value="{{ old('seo_title', $page->seo_title ?? '') }}"
                            class="aqua-input {{ $errors->has('seo_title') ? 'is-invalid' : '' }}"
                        >
                        @error('seo_title')
                            <p class="aqua-field-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="aqua-field aqua-field--full">
                        <label for="seo_description">Meta Description</label>
                        <textarea
                            id="seo_description"
                            name="seo_description"
                            class="aqua-input {{ $errors->has('seo_description') ? 'is-invalid' : '' }}"
                            rows="3"
                        >{{ old('seo_description', $page->seo_description ?? '') }}</textarea>
                        @error('seo_description')
                            <p class="aqua-field-error">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>
        </div>
    </div>

    <aside class="page-form-layout__sidebar">
        <div class="aqua-panel">
            <div class="aqua-panel__body">
                <div class="aqua-field">
                    <label for="template">Template <span>*</span></label>
                    <select id="template" name="template" class="aqua-input {{ $errors->has('template') ? 'is-invalid' : '' }}" required>
                        @foreach ($templates as $template)
                            @php
                                $label = $templateDefinitions[$template]['label'] ?? ucfirst(str_replace('-', ' ', $template));
                            @endphp
                            <option value="{{ $template }}" @selected($selectedTemplate === $template)>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('template')
                        <p class="aqua-field-error">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        <div class="aqua-panel">
            <div class="aqua-panel__head">
                <h3>Featured image</h3>
            </div>
            <div class="aqua-panel__body">
                <div class="aqua-field">
                    <div class="aqua-dropzone aqua-dropzone--sidebar {{ $imageUrl ? 'has-image' : '' }}" data-file-upload>
                        <input
                            id="image"
                            type="file"
                            name="image"
                            class="aqua-dropzone__input {{ $errors->has('image') ? 'is-invalid' : '' }}"
                            accept=".jpg,.jpeg,.png,.webp,.gif,image/png,image/jpeg,image/jpg,image/webp,image/gif"
                            data-file-input
                        >
                        <div class="aqua-dropzone__preview" data-file-preview @if (! $imageUrl) hidden @endif>
                            @if ($imageUrl)
                                <img src="{{ $imageUrl }}" alt="{{ $page->title ?? 'Page' }}" data-file-preview-img>
                            @endif
                        </div>
                        <div class="aqua-dropzone__content" data-file-placeholder @if ($imageUrl) hidden @endif>
                            <div class="aqua-dropzone__icon"><i class="fa-solid fa-cloud-arrow-up"></i></div>
                            <strong>Drag & drop image here</strong>
                            <span>or click to browse</span>
                            <small data-file-name>JPG, PNG, WEBP or GIF · max 5MB</small>
                        </div>
                    </div>
                    @error('image')
                        <p class="aqua-field-error">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        <div class="aqua-panel">
            <div class="aqua-panel__body">
                <div class="aqua-field">
                    <label for="status">Status <span>*</span></label>
                    <select id="status" name="status" class="aqua-input {{ $errors->has('status') ? 'is-invalid' : '' }}" required>
                        @foreach ($statuses as $status)
                            <option value="{{ $status }}" @selected(old('status', $page->status ?? 'draft') === $status)>
                                {{ ucfirst($status) }}
                            </option>
                        @endforeach
                    </select>
                    @error('status')
                        <p class="aqua-field-error">{{ $message }}</p>
                    @enderror
                </div>
                <div class="page-form-sidebar-actions">
                    <button type="submit" class="btn-aqua page-form-sidebar-actions__btn">
                        <i class="fa-solid fa-floppy-disk"></i>
                        {{ $page ? 'Update page' : 'Create page' }}
                    </button>
                </div>
            </div>
        </div>
    </aside>
</div>

<script type="application/json" id="page-sections-data">@json($pageSections)</script>
<script type="text/plain" id="page-sections-upload-url">{{ route('admin.media.upload') }}</script>

<div
    id="section-name-modal"
    class="section-name-modal"
    aria-hidden="true"
    hidden
>
    <button type="button" class="section-name-modal__backdrop" data-close-section-name aria-label="Close"></button>
    <div class="section-name-modal__panel" role="dialog" aria-modal="true" aria-labelledby="section-name-title">
        <div class="section-name-modal__head">
            <h3 id="section-name-title">Add New Section</h3>
            <button type="button" class="section-name-modal__close" data-close-section-name aria-label="Close">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        <div class="section-name-modal__body">
            <label for="section-name-input">Section name <span>*</span></label>
            <input
                id="section-name-input"
                type="text"
                class="aqua-input"
                placeholder="e.g. Features"
                autocomplete="off"
            >
            <p id="section-name-error" class="aqua-field-error" hidden></p>
        </div>
        <div class="section-name-modal__actions">
            <button type="button" class="btn-aqua-outline" data-close-section-name>Cancel</button>
            <button type="button" id="section-name-confirm" class="btn-aqua">Add section</button>
        </div>
    </div>
</div>
