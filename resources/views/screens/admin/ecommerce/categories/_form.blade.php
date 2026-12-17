@php
    /** @var \App\Models\ProductCategory|null $category */
    $category = $category ?? null;
    $parents = $parents ?? collect();
    $imageUrl = filled($category?->image_url) ? $category->image_url : null;
@endphp

<div class="page-form-layout">
    <div class="page-form-layout__main">
        <div class="aqua-panel">
            <div class="aqua-panel__body">
                <div class="aqua-form-grid">
                    <div class="aqua-field aqua-field--full">
                        <label for="name">Name <span>*</span></label>
                        <input
                            id="name"
                            type="text"
                            name="name"
                            value="{{ old('name', $category->name ?? '') }}"
                            class="aqua-input {{ $errors->has('name') ? 'is-invalid' : '' }}"
                            placeholder="e.g. Skincare"
                        >
                        @error('name')
                            <p class="aqua-field-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="aqua-field aqua-field--full">
                        <label for="parent_id">Parent Category</label>
                        <select id="parent_id" name="parent_id" class="aqua-input {{ $errors->has('parent_id') ? 'is-invalid' : '' }}">
                            <option value="">None (Parent category)</option>
                            @foreach ($parents as $parent)
                                <option value="{{ $parent->id }}" @selected((string) old('parent_id', $category->parent_id ?? '') === (string) $parent->id)>
                                    {{ $parent->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('parent_id')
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
                            placeholder="Category description"
                            data-summernote
                            data-height="240"
                        >{{ old('description', $category->description ?? '') }}</textarea>
                        @error('description')
                            <p class="aqua-field-error">{{ $message }}</p>
                        @enderror
                    </div>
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
                            value="{{ old('seo_title', $category->seo_title ?? '') }}"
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
                        >{{ old('seo_description', $category->seo_description ?? '') }}</textarea>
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
            <div class="aqua-panel__head">
                <h3>Featured image</h3>
            </div>
            <div class="aqua-panel__body">
                <div class="aqua-field">
                    <div class="aqua-dropzone aqua-dropzone--sidebar {{ $imageUrl ? 'has-image' : '' }}" data-file-upload>
                        <input type="hidden" name="remove_image" value="0" data-remove-flag>
                        <button
                            type="button"
                            class="aqua-dropzone__remove"
                            data-clear-upload
                            title="Delete image"
                            aria-label="Delete image"
                            @if (! $imageUrl) hidden @endif
                        >
                            <i class="fa-solid fa-trash"></i>
                        </button>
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
                                <img src="{{ $imageUrl }}" alt="{{ $category->name ?? 'Category' }}" data-file-preview-img>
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
                    <label for="is_active">Status <span>*</span></label>
                    <select id="is_active" name="is_active" class="aqua-input {{ $errors->has('is_active') ? 'is-invalid' : '' }}">
                        <option value="1" @selected((string) old('is_active', ($category->is_active ?? true) ? '1' : '0') === '1')>Active</option>
                        <option value="0" @selected((string) old('is_active', ($category->is_active ?? true) ? '1' : '0') === '0')>De-Active</option>
                    </select>
                    @error('is_active')
                        <p class="aqua-field-error">{{ $message }}</p>
                    @enderror
                </div>
                <div class="page-form-sidebar-actions">
                    <button type="submit" class="btn-aqua page-form-sidebar-actions__btn">
                        <i class="fa-solid fa-floppy-disk"></i>
                        {{ $category ? 'Update category' : 'Create category' }}
                    </button>
                </div>
            </div>
        </div>
    </aside>
</div>
