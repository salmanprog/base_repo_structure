@php
    /** @var \App\Models\BlogPost|null $post */
    $post = $post ?? null;
    $imagePath = $post->image_url ?? null;
    $imageUrl = null;
    if (filled($imagePath)) {
        $imageUrl = str_starts_with($imagePath, 'http://') || str_starts_with($imagePath, 'https://') || str_starts_with($imagePath, '/')
            ? $imagePath
            : \Illuminate\Support\Facades\Storage::disk('public')->url($imagePath);
    }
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
                            value="{{ old('title', $post->title ?? '') }}"
                            class="aqua-input {{ $errors->has('title') ? 'is-invalid' : '' }}"
                            placeholder="e.g. Welcome to our blog"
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
                            placeholder="Post content"
                            data-summernote
                            data-height="240"
                        >{{ old('description', $post->description ?? '') }}</textarea>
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
                            value="{{ old('seo_title', $post->seo_title ?? '') }}"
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
                        >{{ old('seo_description', $post->seo_description ?? '') }}</textarea>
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
                    <label for="blog_category">Category <span>*</span></label>
                    <select
                        id="blog_category"
                        name="blog_category"
                        class="aqua-input {{ $errors->has('blog_category') ? 'is-invalid' : '' }}"
                    >
                        <option value="">Select category</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected((string) old('blog_category', $post->blog_category ?? '') === (string) $category->id)>
                                {{ $category->title }}
                            </option>
                        @endforeach
                    </select>
                    @error('blog_category')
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
                                <img src="{{ $imageUrl }}" alt="{{ $post->title ?? 'Post' }}" data-file-preview-img>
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
                    <select id="status" name="status" class="aqua-input {{ $errors->has('status') ? 'is-invalid' : '' }}">
                        @foreach ($statuses as $status)
                            <option value="{{ $status }}" @selected(old('status', $post->status ?? 'draft') === $status)>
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
                        {{ $post ? 'Update post' : 'Create post' }}
                    </button>
                </div>
            </div>
        </div>
    </aside>
</div>
