<div
    id="media-picker-modal"
    class="media-picker-modal"
    aria-hidden="true"
    hidden
>
    <button type="button" class="media-picker-modal__backdrop" data-close-media-picker aria-label="Close media library"></button>

    <div
        role="dialog"
        aria-modal="true"
        aria-labelledby="media-picker-title"
        class="media-picker-modal__panel"
    >
        <div class="media-picker-modal__header">
            <h2 id="media-picker-title">Media library</h2>
            <button type="button" data-close-media-picker class="media-picker-modal__close" aria-label="Close">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <div class="media-picker-modal__upload">
            <div id="media-picker-drop" role="button" tabindex="0" class="media-picker-modal__drop">
                <input id="media-picker-file" type="file" accept="image/*" class="media-picker-modal__file">
                <div class="media-picker-modal__drop-icon"><i class="fa-solid fa-cloud-arrow-up"></i></div>
                <p><strong>Drop image here</strong>, or click to upload</p>
                <small>JPG, PNG, WEBP or GIF · max 5MB</small>
                <p id="media-picker-upload-status" class="media-picker-modal__status" hidden></p>
            </div>
            <p id="media-picker-error" class="media-picker-modal__error" hidden></p>
        </div>

        <div id="media-picker-grid" class="media-picker-modal__grid">
            <p class="media-picker-modal__empty">Loading media…</p>
        </div>
    </div>
</div>
