@php
    /** @var \App\Models\Product|null $product */
    $product = $product ?? null;
    $categories = $categories ?? collect();
    $type = old('type', $product?->type ?? 'simple');
    $imageUrl = filled($product?->image_url) ? $product->image_url : null;

    $oldAttributes = old('attributes');
    if ($oldAttributes === null && $product) {
        $oldAttributes = $product->attributes->map(fn ($a) => [
            'name' => $a->name,
            'options' => $a->options->pluck('value')->implode(', '),
        ])->values()->all();
    }
    $oldAttributes = $oldAttributes ?: [
        ['name' => 'Size', 'options' => 'Small, Medium'],
        ['name' => 'Color', 'options' => 'Red, Blue'],
    ];

    $oldVariations = old('variations');
    if ($oldVariations === null && $product) {
        $oldVariations = $product->variations->map(function ($v) {
            $opts = [];
            foreach ($v->options as $opt) {
                $opts[$opt->attribute->name] = $opt->value;
            }

            return [
                'sku' => $v->sku,
                'price' => $v->price,
                'stock' => $v->stock,
                'image' => $v->image,
                'is_active' => $v->is_active,
                'options' => $opts,
            ];
        })->values()->all();
    }
    $oldVariations = $oldVariations ?: [];

    $galleryImages = $product?->images ?? collect();
    $galleryCount = $galleryImages->count();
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
                            value="{{ old('name', $product->name ?? '') }}"
                            class="aqua-input {{ $errors->has('name') ? 'is-invalid' : '' }}"
                            placeholder="Product name"
                        >
                        @error('name')
                            <p class="aqua-field-error">{{ $message }}</p>
                        @enderror
                    </div>

                    @php
                        $shortDescription = old('short_description', $product->short_description ?? '');
                        $shortMax = 250;
                        $shortPlainLen = mb_strlen(trim(strip_tags((string) $shortDescription)));
                    @endphp
                    <div class="aqua-field aqua-field--full">
                        <div class="summernote-field-head">
                            <label for="short_description">Short Description</label>
                            <div class="summernote-field-head__actions">
                                <span class="aqua-char-count" data-char-count data-for="short_description">
                                    <span data-char-current>{{ min($shortPlainLen, $shortMax) }}</span>/{{ $shortMax }}
                                </span>
                                <button type="button" class="btn-aqua-media" data-open-media-picker data-editor="#short_description">
                                    <i class="fa-solid fa-image"></i>
                                    Media
                                </button>
                            </div>
                        </div>
                        <textarea
                            id="short_description"
                            name="short_description"
                            class="aqua-input {{ $errors->has('short_description') ? 'is-invalid' : '' }}"
                            rows="4"
                            placeholder="Short summary shown on listings (max {{ $shortMax }} characters)"
                            data-summernote
                            data-height="160"
                            data-maxlength="{{ $shortMax }}"
                        >{{ $shortDescription }}</textarea>
                        @error('short_description')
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
                            placeholder="Full product description"
                            data-summernote
                            data-height="240"
                        >{{ old('description', $product->description ?? '') }}</textarea>
                        @error('description')
                            <p class="aqua-field-error">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- Simple product fields --}}
                <div id="simple-fields" class="product-simple-fields {{ $type === 'variable' ? 'is-hidden' : '' }}">
                    <div class="aqua-form-grid aqua-form-grid--3">
                        <div class="aqua-field">
                            <label for="price">Price <span>*</span></label>
                            <input
                                id="price"
                                type="number"
                                step="0.01"
                                min="0"
                                name="price"
                                value="{{ old('price', $product->price ?? '') }}"
                                class="aqua-input {{ $errors->has('price') ? 'is-invalid' : '' }}"
                                placeholder="0.00"
                            >
                            @error('price')
                                <p class="aqua-field-error">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="aqua-field">
                            <label for="sku">SKU</label>
                            <input
                                id="sku"
                                type="text"
                                name="sku"
                                value="{{ old('sku', $product->sku ?? '') }}"
                                class="aqua-input {{ $errors->has('sku') ? 'is-invalid' : '' }}"
                            >
                            @error('sku')
                                <p class="aqua-field-error">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="aqua-field">
                            <label for="stock">Stock</label>
                            <input
                                id="stock"
                                type="number"
                                min="0"
                                name="stock"
                                value="{{ old('stock', $product->stock ?? '') }}"
                                class="aqua-input {{ $errors->has('stock') ? 'is-invalid' : '' }}"
                            >
                            @error('stock')
                                <p class="aqua-field-error">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Gallery --}}
        <div class="aqua-panel" style="margin-top:16px">
            <div class="aqua-panel__head">
                <h3>Gallery images</h3>
            </div>
            <div class="aqua-panel__body">
                <div class="aqua-field">
                    <div
                        id="product-gallery-upload"
                        class="aqua-dropzone aqua-dropzone--gallery {{ $galleryCount ? 'has-image' : '' }}"
                    >
                        <input
                            id="product-gallery"
                            type="file"
                            name="gallery[]"
                            class="aqua-dropzone__input {{ $errors->has('gallery') || $errors->has('gallery.*') ? 'is-invalid' : '' }}"
                            accept=".jpg,.jpeg,.png,.webp,.gif,image/png,image/jpeg,image/jpg,image/webp,image/gif"
                            multiple
                        >
                        <div class="aqua-dropzone__content">
                            <div class="aqua-dropzone__icon"><i class="fa-solid fa-images"></i></div>
                            <strong>Drag & drop gallery images here</strong>
                            <span>or click to browse (multiple allowed)</span>
                            <small id="product-gallery-hint">JPG, PNG, WEBP or GIF · max 5MB each</small>
                        </div>
                    </div>

                    <div class="aqua-gallery-grid" id="product-gallery-previews">
                        @foreach ($galleryImages as $img)
                            <div class="aqua-gallery-grid__item" data-existing-id="{{ $img->id }}">
                                <img src="{{ $img->url }}" alt="">
                                <button type="button" class="aqua-gallery-grid__remove" title="Remove image" aria-label="Remove image">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </div>
                        @endforeach
                    </div>
                    <div id="product-gallery-removals"></div>

                    @error('gallery')
                        <p class="aqua-field-error">{{ $message }}</p>
                    @enderror
                    @foreach ($errors->get('gallery.*') as $messages)
                        @foreach ($messages as $message)
                            <p class="aqua-field-error">{{ $message }}</p>
                        @endforeach
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Variable product fields --}}
        <div id="variable-fields" class="{{ $type === 'simple' ? 'is-hidden' : '' }}">
            <div class="aqua-panel" style="margin-top:16px">
                <div class="aqua-panel__head aqua-panel__head--split">
                    <h3>Attributes</h3>
                    <button type="button" class="btn-aqua-outline" id="add-attribute">
                        <i class="fa-solid fa-plus"></i> Add Attribute
                    </button>
                </div>
                <div class="aqua-panel__body">
                    <div id="attributes-list" class="product-attributes">
                        @foreach ($oldAttributes as $i => $attr)
                            <div class="attribute-row">
                                <input
                                    type="text"
                                    name="attributes[{{ $i }}][name]"
                                    class="aqua-input attr-name"
                                    value="{{ $attr['name'] ?? '' }}"
                                    placeholder="e.g. Size"
                                >
                                <input
                                    type="text"
                                    name="attributes[{{ $i }}][options]"
                                    class="aqua-input attr-options"
                                    value="{{ $attr['options'] ?? '' }}"
                                    placeholder="Comma separated: Small, Medium"
                                >
                                <button type="button" class="crm-action-btn is-danger remove-attribute" title="Remove attribute" aria-label="Remove attribute">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </div>
                        @endforeach
                    </div>
                    <div class="page-form-sidebar-actions">
                        <button type="button" class="btn-aqua" id="generate-variations">
                            <i class="fa-solid fa-wand-magic-sparkles"></i> Generate Variations
                        </button>
                    </div>
                </div>
            </div>

            <div class="aqua-panel" style="margin-top:16px">
                <div class="aqua-panel__head">
                    <h3>Variations</h3>
                </div>
                <div class="aqua-panel__body">
                    <div class="aqua-table-wrap">
                        <table class="aqua-table product-variations-table">
                            <thead>
                                <tr>
                                    <th style="width:110px">Image</th>
                                    <th>Combination</th>
                                    <th style="width:150px">SKU</th>
                                    <th style="width:120px">Price</th>
                                    <th style="width:100px">Stock</th>
                                    <th style="width:80px">Active</th>
                                </tr>
                            </thead>
                            <tbody id="variations-body">
                                @foreach ($oldVariations as $i => $variation)
                                    @php
                                        $label = collect($variation['options'] ?? [])->map(fn ($v, $k) => $k.': '.$v)->implode(' / ');
                                        $variationImage = (string) ($variation['image'] ?? '');
                                        $variationImageUrl = $variationImage === ''
                                            ? ''
                                            : (\Illuminate\Support\Str::startsWith($variationImage, ['http://', 'https://', '//'])
                                                ? $variationImage
                                                : \Illuminate\Support\Facades\Storage::disk('public')->url($variationImage));
                                    @endphp
                                    <tr class="variation-row" data-key="{{ $label }}">
                                        <td>
                                            <div class="variation-image {{ $variationImageUrl ? 'has-image' : '' }}">
                                                <label class="variation-image__thumb" title="Upload image">
                                                    @if ($variationImageUrl)
                                                        <img src="{{ $variationImageUrl }}" alt="{{ $label }}">
                                                    @else
                                                        <span class="variation-image__placeholder"><i class="fa-solid fa-plus"></i></span>
                                                    @endif
                                                    <input type="file" name="variations[{{ $i }}][image_file]" accept="image/*" class="variation-image__input">
                                                </label>
                                                <input type="hidden" name="variations[{{ $i }}][remove_image]" value="0" class="variation-image__remove-flag">
                                                <button type="button" class="variation-image__remove" title="Remove image" aria-label="Remove image">
                                                    <i class="fa-solid fa-trash"></i>
                                                </button>
                                            </div>
                                            @error("variations.$i.image_file")
                                                <p class="aqua-field-error">{{ $message }}</p>
                                            @enderror
                                        </td>
                                        <td>
                                            <strong class="variation-label">{{ $label ?: 'Variation' }}</strong>
                                            @foreach (($variation['options'] ?? []) as $attrName => $optValue)
                                                <input type="hidden" name="variations[{{ $i }}][options][{{ $attrName }}]" value="{{ $optValue }}">
                                            @endforeach
                                            <input type="hidden" name="variations[{{ $i }}][image]" value="{{ $variation['image'] ?? '' }}">
                                        </td>
                                        <td><input type="text" name="variations[{{ $i }}][sku]" class="aqua-input" value="{{ $variation['sku'] ?? '' }}"></td>
                                        <td><input type="number" step="0.01" min="0" name="variations[{{ $i }}][price]" class="aqua-input" value="{{ $variation['price'] ?? '' }}"></td>
                                        <td><input type="number" min="0" name="variations[{{ $i }}][stock]" class="aqua-input" value="{{ $variation['stock'] ?? '' }}"></td>
                                        <td>
                                            <input type="hidden" name="variations[{{ $i }}][is_active]" value="0">
                                            <input type="checkbox" name="variations[{{ $i }}][is_active]" value="1" class="aqua-checkbox" @checked((bool) ($variation['is_active'] ?? true))>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <p class="aqua-field-hint {{ empty($oldVariations) ? '' : 'is-hidden' }}" id="variations-empty">
                        No variations yet. Add attributes and click Generate Variations.
                    </p>
                </div>
            </div>
        </div>

        {{-- SEO --}}
        <div class="aqua-panel" style="margin-top:16px">
            <div class="aqua-panel__body">
                <div class="aqua-form-grid">
                    <div class="aqua-field aqua-field--full">
                        <label for="seo_title">Meta Title</label>
                        <input
                            id="seo_title"
                            type="text"
                            name="seo_title"
                            value="{{ old('seo_title', $product->seo_title ?? '') }}"
                            class="aqua-input {{ $errors->has('seo_title') ? 'is-invalid' : '' }}"
                            placeholder="Optional meta title"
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
                            placeholder="Optional meta description"
                        >{{ old('seo_description', $product->seo_description ?? '') }}</textarea>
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
                    <label for="product-type">Product Type <span>*</span></label>
                    <select id="product-type" name="type" class="aqua-input {{ $errors->has('type') ? 'is-invalid' : '' }}">
                        <option value="simple" @selected($type === 'simple')>Simple Product</option>
                        <option value="variable" @selected($type === 'variable')>Variable Product</option>
                    </select>
                    @error('type')
                        <p class="aqua-field-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="aqua-field" style="margin-top:12px">
                    <label for="category_id">Category <span>*</span></label>
                    <select id="category_id" name="category_id" class="aqua-input {{ $errors->has('category_id') ? 'is-invalid' : '' }}">
                        <option value="">Select category</option>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->id }}" @selected((string) old('category_id', $product->category_id ?? '') === (string) $cat->id)>
                                {{ $cat->display_name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')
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
                                <img src="{{ $imageUrl }}" alt="{{ $product->name ?? 'Product' }}" data-file-preview-img>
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
                        <option value="1" @selected((string) old('is_active', ($product->is_active ?? true) ? '1' : '0') === '1')>Active</option>
                        <option value="0" @selected((string) old('is_active', ($product->is_active ?? true) ? '1' : '0') === '0')>De-Active</option>
                    </select>
                    @error('is_active')
                        <p class="aqua-field-error">{{ $message }}</p>
                    @enderror
                </div>
                <div class="page-form-sidebar-actions">
                    <button type="submit" class="btn-aqua page-form-sidebar-actions__btn">
                        <i class="fa-solid fa-floppy-disk"></i>
                        {{ $product ? 'Update product' : 'Create product' }}
                    </button>
                </div>
            </div>
        </div>
    </aside>
</div>
