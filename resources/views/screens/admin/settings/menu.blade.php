@extends('layouts.admin.master')

@section('title', 'Menu Settings')

@section('content')
    @if (session('success'))
        <div class="aqua-flash success">{{ session('success') }}</div>
    @endif

    <div class="menu-builder-top aqua-panel settings-block">
        <div class="aqua-panel__body menu-builder-top__body">
            <form method="GET" action="{{ route('admin.settings.menu') }}" class="menu-builder-select">
                <div class="aqua-field">
                    <label for="menu-select">Select a menu to edit</label>
                    <div class="menu-builder-select__row">
                        <select id="menu-select" name="menu" class="aqua-input" onchange="this.form.submit()" @disabled($menus->isEmpty())>
                            @forelse ($menus as $option)
                                <option value="{{ $option->id }}" @selected($menu && $menu->id === $option->id)>
                                    {{ $option->name }}
                                </option>
                            @empty
                                <option value="">No menus yet</option>
                            @endforelse
                        </select>
                        @if ($menus->isNotEmpty())
                            <noscript><button type="submit" class="btn-aqua-outline">Select</button></noscript>
                        @endif
                    </div>
                </div>
            </form>

            <form
                method="POST"
                action="{{ route('admin.settings.menu.store') }}"
                class="menu-builder-create"
                data-menu-create
                novalidate
            >
                @csrf
                <div class="aqua-field">
                    <label for="new-menu-name">Or create a new menu</label>
                    <div class="menu-builder-create__row">
                        <input
                            id="new-menu-name"
                            type="text"
                            name="new_name"
                            value="{{ old('new_name') }}"
                            class="aqua-input {{ $errors->has('new_name') ? 'is-invalid' : '' }}"
                            placeholder="Menu name"
                        >
                        <button type="submit" class="btn-aqua" id="menu-create-btn">
                            <span class="btn-label">
                                <i class="fa-solid fa-plus"></i>
                                Create menu
                            </span>
                            <span class="btn-loading" hidden>Creating…</span>
                        </button>
                    </div>
                    <p class="aqua-field-error" data-error="new_name" @if (! $errors->has('new_name')) hidden @endif>
                        {{ $errors->first('new_name') }}
                    </p>
                </div>
            </form>
        </div>
    </div>

    @if ($menu)
        <form
            method="POST"
            action="{{ route('admin.settings.menu.update', $menu) }}"
            class="menu-builder aqua-form"
            data-menu-builder
            novalidate
        >
            @csrf
            @method('PUT')
            <input type="hidden" name="items_json" id="menu-items-json" value="">

            <div class="menu-builder__grid">
                <aside class="menu-builder__sidebar">
                    <div class="aqua-panel settings-block menu-add-box" data-menu-accordion>
                        <button type="button" class="menu-add-box__toggle is-open" data-accordion-toggle>
                            <span>Pages</span>
                            <i class="fa-solid fa-chevron-down"></i>
                        </button>
                        <div class="menu-add-box__body" data-accordion-body>
                            <div class="menu-pages-list">
                                @forelse ($pages as $page)
                                    <label class="menu-pages-list__item">
                                        <input
                                            type="checkbox"
                                            value="{{ $page->id }}"
                                            data-page-id="{{ $page->id }}"
                                            data-page-title="{{ $page->title }}"
                                            data-page-url="/{{ ltrim($page->slug, '/') }}"
                                        >
                                        <span>{{ $page->title }}</span>
                                    </label>
                                @empty
                                    <p class="aqua-field-hint" style="margin:0">No pages found.</p>
                                @endforelse
                            </div>
                            @if ($pages->isNotEmpty())
                                <button type="button" class="btn-aqua-outline menu-add-box__action" data-add-pages>
                                    Add to Menu
                                </button>
                            @endif
                        </div>
                    </div>

                    <div class="aqua-panel settings-block menu-add-box" data-menu-accordion>
                        <button type="button" class="menu-add-box__toggle is-open" data-accordion-toggle>
                            <span>Custom Links</span>
                            <i class="fa-solid fa-chevron-down"></i>
                        </button>
                        <div class="menu-add-box__body" data-accordion-body>
                            <div class="aqua-field">
                                <label for="custom-url">URL</label>
                                <input id="custom-url" type="url" class="aqua-input" placeholder="https://" data-custom-url>
                            </div>
                            <div class="aqua-field">
                                <label for="custom-label">Link Text</label>
                                <input id="custom-label" type="text" class="aqua-input" placeholder="Menu label" data-custom-label>
                            </div>
                            <button type="button" class="btn-aqua-outline menu-add-box__action" data-add-custom>
                                Add to Menu
                            </button>
                        </div>
                    </div>
                </aside>

                <section class="menu-builder__main">
                    <div class="aqua-panel settings-block">
                        <div class="aqua-panel__body">
                            <div class="menu-structure-head">
                                <div class="aqua-field" style="margin:0;flex:1">
                                    <label for="menu-name">Menu Name</label>
                                    <input
                                        id="menu-name"
                                        type="text"
                                        name="name"
                                        value="{{ old('name', $menu->name) }}"
                                        class="aqua-input {{ $errors->has('name') ? 'is-invalid' : '' }}"
                                    >
                                    @error('name')
                                        <p class="aqua-field-error">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            <div class="menu-structure">
                                <div class="menu-structure__label">Menu Structure</div>
                                <p class="aqua-field-hint">Drag items to reorder. Drag slightly right to nest as a sub-item.</p>
                                <div class="menu-structure__list" data-menu-list></div>
                                <p class="menu-structure__empty aqua-field-hint" data-menu-empty hidden>Add pages or custom links from the left.</p>
                            </div>

                            <div class="menu-structure-actions">
                                <button type="button" class="btn-aqua-outline menu-structure-actions__delete" data-delete-menu>
                                    <i class="fa-solid fa-trash"></i>
                                    Delete menu
                                </button>
                                <button type="submit" class="btn-aqua" data-save-menu>
                                    <i class="fa-solid fa-floppy-disk"></i>
                                    Save menu
                                </button>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </form>

        <form
            id="menu-delete-form"
            method="POST"
            action="{{ route('admin.settings.menu.destroy', $menu) }}"
            hidden
        >
            @csrf
            @method('DELETE')
        </form>
    @else
        <div class="aqua-panel settings-block">
            <div class="aqua-panel__body">
                <p class="aqua-field-hint" style="margin:0">Create a menu above to start building your navigation.</p>
            </div>
        </div>
    @endif
@endsection

@push('scripts')
    <script src="{{ asset('js/admin/menu-create.js') }}?v=1"></script>
    @if ($menu)
        <script type="application/json" id="menu-tree-data">@json(old('menu_tree', $menuTree))</script>
        <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.2/Sortable.min.js"></script>
        <script src="{{ asset('js/admin/menu-builder.js') }}?v=2"></script>
    @endif
@endpush
