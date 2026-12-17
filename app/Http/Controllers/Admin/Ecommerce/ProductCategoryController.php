<?php

namespace App\Http\Controllers\Admin\Ecommerce;

use App\Http\Controllers\Controller;
use App\Models\ProductCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProductCategoryController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->get('q', ''));

        $categories = ProductCategory::query()
            ->with(['parent'])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('slug', 'like', "%{$search}%")
                        ->orWhere('tagline', 'like', "%{$search}%")
                        ->orWhereHas('parent', fn ($pq) => $pq->where('name', 'like', "%{$search}%"));
                });
            })
            ->orderByRaw('CASE WHEN parent_id IS NULL THEN 0 ELSE 1 END')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('screens.admin.ecommerce.categories.index', [
            'categories' => $categories,
            'search' => $search,
            'pageTitle' => 'Product Categories',
            'breadcrumbs' => ['E-Commerce Management', 'Product Category'],
        ]);
    }

    public function create(): View
    {
        return view('screens.admin.ecommerce.categories.create', [
            'parents' => $this->parentOptions(),
            'pageTitle' => 'Add Product Category',
            'breadcrumbs' => ['E-Commerce Management', 'Product Category', 'Create'],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products/categories', 'public');
        }

        ProductCategory::query()->create($data);

        return redirect()
            ->route('admin.ecommerce.categories.index')
            ->with('success', 'Category created.');
    }

    public function edit(ProductCategory $category): View
    {
        return view('screens.admin.ecommerce.categories.edit', [
            'category' => $category,
            'parents' => $this->parentOptions($category->id),
            'pageTitle' => 'Edit Product Category',
            'breadcrumbs' => ['E-Commerce Management', 'Product Category', 'Edit'],
        ]);
    }

    public function update(Request $request, ProductCategory $category): RedirectResponse
    {
        $data = $this->validated($request, $category);

        if ($request->boolean('remove_image')) {
            $this->deleteStored($category->image);
            $data['image'] = null;
        }

        if ($request->hasFile('image')) {
            $this->deleteStored($category->image);
            $data['image'] = $request->file('image')->store('products/categories', 'public');
        }

        $category->update($data);

        return redirect()
            ->route('admin.ecommerce.categories.edit', $category)
            ->with('success', 'Category updated.');
    }

    public function destroy(ProductCategory $category): RedirectResponse
    {
        $this->deleteStored($category->image);
        $category->children()->update(['parent_id' => null]);
        $category->delete();

        return redirect()
            ->route('admin.ecommerce.categories.index')
            ->with('success', 'Category deleted.');
    }

    private function parentOptions(?int $excludeId = null)
    {
        return ProductCategory::query()
            ->whereNull('parent_id')
            ->when($excludeId, fn ($q) => $q->where('id', '!=', $excludeId))
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request, ?ProductCategory $category = null): array
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'parent_id' => [
                'nullable',
                'integer',
                Rule::exists('product_categories', 'id')->whereNull('parent_id'),
                Rule::notIn([$category?->id]),
            ],
            'tagline' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp,gif', 'max:5120'],
            'remove_image' => ['nullable', 'boolean'],
            'seo_title' => ['nullable', 'string', 'max:255'],
            'seo_description' => ['nullable', 'string', 'max:500'],
            'is_active' => ['required', 'in:0,1'],
        ], [
            'name.required' => 'Please enter a category name.',
            'is_active.required' => 'Please select a status.',
        ]);

        $validated['slug'] = ProductCategory::uniqueSlug($validated['name'], $category?->id);
        $validated['sort_order'] = $category?->sort_order ?? 0;
        $validated['is_active'] = (string) $request->input('is_active', '1') === '1';
        $validated['show_on_home'] = blank($validated['parent_id'] ?? null);
        $validated['parent_id'] = $validated['parent_id'] ?? null;

        unset($validated['image'], $validated['remove_image']);

        return $validated;
    }

    private function deleteStored(?string $path): void
    {
        if (! filled($path) || str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return;
        }

        Storage::disk('public')->delete($path);
    }
}
