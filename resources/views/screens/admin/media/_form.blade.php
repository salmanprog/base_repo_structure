@php
    /** @var \App\Models\Media|null $mediaItem */
    $mediaItem = $mediaItem ?? null;
    $imageUrl = $mediaItem->image_url ?? null;
@endphp

<div class="aqua-form-grid">
    <div class="aqua-field aqua-field--full">
        <label for="title">Title <span>*</span></label>
        <input
            id="title"
            type="text"
            name="title"
            value="{{ old('title', $mediaItem->title ?? '') }}"
            class="aqua-input"
            placeholder="e.g. Hero banner"
            autocomplete="off"
            required
        >
        <p class="aqua-field-error" data-error="title" hidden></p>
    </div>

    <div class="aqua-field aqua-field--full">
        <label>Image</label>
        <div class="aqua-dropzone {{ $imageUrl ? 'has-image' : '' }}" data-file-upload>
            <input
                id="image"
                type="file"
                name="image"
                class="aqua-dropzone__input"
                accept=".jpg,.jpeg,.png,.webp,.gif,image/png,image/jpeg,image/jpg,image/webp,image/gif"
                data-file-input
            >
            <div class="aqua-dropzone__preview" data-file-preview @if (! $imageUrl) hidden @endif>
                @if ($imageUrl)
                    <img src="{{ $imageUrl }}" alt="{{ $mediaItem->title ?? 'Media' }}" data-file-preview-img>
                @endif
            </div>
            <div class="aqua-dropzone__content" data-file-placeholder @if ($imageUrl) hidden @endif>
                <div class="aqua-dropzone__icon"><i class="fa-solid fa-cloud-arrow-up"></i></div>
                <strong>Drag & drop image here</strong>
                <span>or click to browse</span>
                <small data-file-name>JPG, PNG, WEBP or GIF · max 5MB</small>
            </div>
        </div>
        <p class="aqua-field-error" data-error="image" hidden></p>
    </div>

    <div class="aqua-field aqua-field--full">
        <label for="status">Status <span>*</span></label>
        <select id="status" name="status" class="aqua-input" required>
            @foreach ($statuses as $status)
                <option value="{{ $status }}" @selected(old('status', $mediaItem->status ?? 'active') === $status)>
                    {{ ucfirst($status) }}
                </option>
            @endforeach
        </select>
        <p class="aqua-field-error" data-error="status" hidden></p>
    </div>
</div>
