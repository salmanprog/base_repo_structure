<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StorePageRequest;
use App\Http\Requests\Admin\UpdatePageRequest;
use App\Models\Page;
use App\Services\PageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PageController extends Controller
{
    public function __construct(private PageService $pages) {}

    public function index(Request $request): View
    {
        $search = trim((string) $request->get('q', ''));

        $pages = Page::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                        ->orWhere('slug', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('screens.admin.pages.index', [
            'pages' => $pages,
            'search' => $search,
            'pageTitle' => 'Pages',
            'breadcrumbs' => ['Pages'],
        ]);
    }

    public function create(): View
    {
        return view('screens.admin.pages.create', [
            'statuses' => Page::statuses(),
            'templates' => Page::templates(),
            'templateDefinitions' => $this->pages->templateDefinitions(),
            'pageTitle' => 'Add Page',
            'breadcrumbs' => ['Pages', 'Create'],
        ]);
    }

    public function store(StorePageRequest $request): RedirectResponse
    {
        $data = $request->safe()->only([
            'title',
            'template',
            'description',
            'seo_title',
            'seo_description',
            'status',
        ]);

        if ($request->hasFile('image')) {
            $data['image_url'] = $this->storeImage($request->file('image'));
        }

        $page = Page::query()->create($data);
        $page->syncCustomFields($request->input('custom_fields', []));

        return redirect()
            ->route('admin.pages.index')
            ->with('success', 'Page created.');
    }

    public function edit(Page $page): View
    {
        $page->load('metas');

        $customFields = $page->metas->map(fn ($meta) => [
            'key' => $meta->meta_key,
            'value' => $meta->meta_value,
            'type' => $meta->meta_type,
        ])->values()->all();

        return view('screens.admin.pages.edit', [
            'page' => $page,
            'customFields' => $customFields,
            'statuses' => Page::statuses(),
            'templates' => Page::templates(),
            'templateDefinitions' => $this->pages->templateDefinitions(),
            'pageTitle' => 'Edit Page',
            'breadcrumbs' => ['Pages', 'Edit'],
        ]);
    }

    public function update(UpdatePageRequest $request, Page $page): RedirectResponse
    {
        $data = $request->safe()->only([
            'title',
            'template',
            'description',
            'seo_title',
            'seo_description',
            'status',
        ]);

        if ($request->hasFile('image')) {
            $this->deleteImage($page->image_url);
            $data['image_url'] = $this->storeImage($request->file('image'));
        }

        $page->update($data);
        $page->syncCustomFields($request->input('custom_fields', []));

        return redirect()
            ->route('admin.pages.edit', $page)
            ->with('success', 'Page updated.');
    }

    public function destroy(Page $page): RedirectResponse
    {
        $page->delete();

        return redirect()
            ->route('admin.pages.index')
            ->with('success', 'Page deleted.');
    }

    private function storeImage(UploadedFile $file): string
    {
        $path = $file->store('pages', 'public');

        return Storage::disk('public')->url($path);
    }

    private function deleteImage(?string $imageUrl): void
    {
        if (! $imageUrl || ! str_contains($imageUrl, '/storage/')) {
            return;
        }

        $relative = ltrim(parse_url($imageUrl, PHP_URL_PATH) ?: '', '/');
        $relative = str_starts_with($relative, 'storage/')
            ? substr($relative, strlen('storage/'))
            : $relative;

        if ($relative !== '') {
            Storage::disk('public')->delete($relative);
        }
    }
}
