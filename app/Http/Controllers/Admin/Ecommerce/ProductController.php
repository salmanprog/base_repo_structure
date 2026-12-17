<?php

namespace App\Http\Controllers\Admin\Ecommerce;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductAttribute;
use App\Models\ProductAttributeOption;
use App\Models\ProductCategory;
use App\Models\ProductImage;
use App\Models\ProductVariation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->get('q', ''));

        $products = Product::query()
            ->with(['productCategory.parent', 'variations'])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('slug', 'like', "%{$search}%")
                        ->orWhere('sku', 'like', "%{$search}%")
                        ->orWhereHas('productCategory', fn ($cq) => $cq->where('name', 'like', "%{$search}%"));
                });
            })
            ->orderBy('sort_order')
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('screens.admin.ecommerce.products.index', [
            'products' => $products,
            'search' => $search,
            'pageTitle' => 'Products',
            'breadcrumbs' => ['E-Commerce Management', 'Product'],
        ]);
    }

    public function create(): View
    {
        return view('screens.admin.ecommerce.products.create', [
            'categories' => $this->categoryOptions(),
            'pageTitle' => 'Add Product',
            'breadcrumbs' => ['E-Commerce Management', 'Product', 'Create'],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);

        DB::transaction(function () use ($request, $data) {
            if ($request->hasFile('image')) {
                $data['image'] = $request->file('image')->store('products', 'public');
            }

            $product = Product::query()->create($data);
            $this->syncGallery($request, $product);
            $this->syncVariableData($request, $product);
        });

        return redirect()
            ->route('admin.ecommerce.products.index')
            ->with('success', 'Product created.');
    }

    public function edit(Product $product): View
    {
        $product->load(['images', 'attributes.options', 'variations.options.attribute']);

        return view('screens.admin.ecommerce.products.edit', [
            'product' => $product,
            'categories' => $this->categoryOptions(),
            'pageTitle' => 'Edit Product',
            'breadcrumbs' => ['E-Commerce Management', 'Product', 'Edit'],
        ]);
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $data = $this->validated($request, $product);

        DB::transaction(function () use ($request, $product, $data) {
            if ($request->boolean('remove_image')) {
                $this->deleteStoredPath($product->image);
                $data['image'] = null;
            }

            if ($request->hasFile('image')) {
                $this->deleteStoredPath($product->image);
                $data['image'] = $request->file('image')->store('products', 'public');
            }

            $product->update($data);
            $this->syncGallery($request, $product);
            $this->syncVariableData($request, $product);
        });

        return redirect()
            ->route('admin.ecommerce.products.edit', $product)
            ->with('success', 'Product updated.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $this->deleteStoredPath($product->image);
        foreach ($product->images as $image) {
            $this->deleteStoredPath($image->path);
        }
        foreach ($product->variations as $variation) {
            $this->deleteStoredPath($variation->image);
        }

        $product->delete();

        return redirect()
            ->route('admin.ecommerce.products.index')
            ->with('success', 'Product deleted.');
    }

    private function categoryOptions()
    {
        return ProductCategory::query()
            ->with('parent')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request, ?Product $product = null): array
    {
        $type = $request->input('type', Product::TYPE_SIMPLE);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'type' => ['required', Rule::in([Product::TYPE_SIMPLE, Product::TYPE_VARIABLE])],
            'category_id' => ['required', 'exists:product_categories,id'],
            'sku' => ['nullable', 'string', 'max:100'],
            'stock' => ['nullable', 'integer', 'min:0'],
            'price' => [$type === Product::TYPE_SIMPLE ? 'required' : 'nullable', 'numeric', 'min:0'],
            'image' => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp,gif', 'max:5120'],
            'remove_image' => ['nullable', 'boolean'],
            'gallery.*' => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp,gif', 'max:5120'],
            'remove_gallery' => ['nullable', 'array'],
            'remove_gallery.*' => ['nullable', 'integer', 'exists:product_images,id'],
            'short_description' => [
                'nullable',
                'string',
                function (string $attribute, mixed $value, \Closure $fail): void {
                    if (mb_strlen(trim(strip_tags((string) $value))) > 250) {
                        $fail('Short description may not be longer than 250 characters.');
                    }
                },
            ],
            'description' => ['nullable', 'string'],
            'seo_title' => ['nullable', 'string', 'max:255'],
            'seo_description' => ['nullable', 'string', 'max:500'],
            'is_active' => ['required', 'in:0,1'],
            'attributes' => ['nullable', 'array'],
            'attributes.*.name' => ['nullable', 'string', 'max:100'],
            'attributes.*.options' => ['nullable', 'string'],
            'variations' => ['nullable', 'array'],
            'variations.*.sku' => ['nullable', 'string', 'max:100'],
            'variations.*.price' => ['nullable', 'numeric', 'min:0'],
            'variations.*.stock' => ['nullable', 'integer', 'min:0'],
            'variations.*.image' => ['nullable', 'string', 'max:2048'],
            'variations.*.image_file' => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp,gif', 'max:5120'],
            'variations.*.remove_image' => ['nullable', 'boolean'],
            'variations.*.is_active' => ['nullable', 'boolean'],
            'variations.*.options' => ['nullable', 'array'],
            'variations.*.options.*' => ['nullable', 'string', 'max:100'],
        ], [
            'name.required' => 'Please enter a product name.',
            'type.required' => 'Please select a product type.',
            'category_id.required' => 'Please select a category.',
            'price.required' => 'Please enter a price.',
            'is_active.required' => 'Please select a status.',
        ]);

        $validated['slug'] = Product::uniqueSlug($validated['name'], $product?->id);
        $validated['sort_order'] = $product?->sort_order ?? 0;
        $validated['is_featured'] = false;
        $validated['is_additional_service'] = false;
        $validated['is_active'] = (string) $request->input('is_active', '1') === '1';
        $shortHtml = trim((string) ($validated['short_description'] ?? ''));
        $validated['short_description'] = $shortHtml === '' || trim(strip_tags($shortHtml)) === ''
            ? null
            : $shortHtml;

        if ($validated['type'] === Product::TYPE_VARIABLE) {
            $validated['price'] = $validated['price'] ?? 0;
            $validated['sku'] = null;
            $validated['stock'] = null;
        }

        unset(
            $validated['image'],
            $validated['remove_image'],
            $validated['gallery'],
            $validated['remove_gallery'],
            $validated['attributes'],
            $validated['variations'],
        );

        return $validated;
    }

    private function syncGallery(Request $request, Product $product): void
    {
        $removeIds = collect($request->input('remove_gallery', []))
            ->filter()
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values();

        if ($removeIds->isNotEmpty()) {
            $product->images()
                ->whereIn('id', $removeIds)
                ->get()
                ->each(function (ProductImage $image) {
                    $this->deleteStoredPath($image->path);
                    $image->delete();
                });
        }

        if (! $request->hasFile('gallery')) {
            return;
        }

        $sort = (int) $product->images()->max('sort_order');

        foreach ($request->file('gallery') as $file) {
            $sort++;
            ProductImage::query()->create([
                'product_id' => $product->id,
                'path' => $file->store('products/gallery', 'public'),
                'sort_order' => $sort,
                'is_primary' => false,
            ]);
        }
    }

    private function syncVariableData(Request $request, Product $product): void
    {
        if ($product->type !== Product::TYPE_VARIABLE) {
            $product->variations()->each(function (ProductVariation $variation) {
                $this->deleteStoredPath($variation->image);
                $variation->delete();
            });
            $product->attributes()->each(function (ProductAttribute $attribute) {
                $attribute->options()->delete();
                $attribute->delete();
            });

            return;
        }

        $previousImages = $product->variations()
            ->whereNotNull('image')
            ->pluck('image')
            ->filter()
            ->unique()
            ->values()
            ->all();

        $product->variations()->each(function (ProductVariation $variation) {
            $variation->options()->detach();
            $variation->delete();
        });
        $product->attributes()->each(function (ProductAttribute $attribute) {
            $attribute->options()->delete();
            $attribute->delete();
        });

        $attributeMap = [];
        $attrRows = $request->input('attributes', []);

        foreach (array_values($attrRows) as $i => $row) {
            $name = trim((string) ($row['name'] ?? ''));
            if ($name === '') {
                continue;
            }

            $attribute = ProductAttribute::query()->create([
                'product_id' => $product->id,
                'name' => $name,
                'sort_order' => $i,
            ]);

            $optionsRaw = preg_split('/\s*,\s*/', (string) ($row['options'] ?? ''), -1, PREG_SPLIT_NO_EMPTY) ?: [];
            $attributeMap[$name] = [];

            foreach (array_values($optionsRaw) as $j => $value) {
                $option = ProductAttributeOption::query()->create([
                    'product_attribute_id' => $attribute->id,
                    'value' => $value,
                    'sort_order' => $j,
                ]);
                $attributeMap[$name][$value] = $option;
            }
        }

        $keptImages = [];
        $sort = 0;

        foreach ($request->input('variations', []) as $key => $row) {
            $image = $row['image'] ?? null;
            if ($image !== null && ! in_array($image, $previousImages, true)) {
                $image = null;
            }
            if (! empty($row['remove_image'])) {
                $image = null;
            }
            $file = $request->file("variations.{$key}.image_file");
            if ($file) {
                $image = $file->store('products/variations', 'public');
            }
            if ($image) {
                $keptImages[] = $image;
            }

            $variation = ProductVariation::query()->create([
                'product_id' => $product->id,
                'sku' => $row['sku'] ?? null,
                'price' => $row['price'] ?? null,
                'stock' => $row['stock'] ?? null,
                'image' => $image,
                'is_active' => (bool) ($row['is_active'] ?? true),
                'sort_order' => $sort++,
            ]);

            $optionIds = [];
            foreach (($row['options'] ?? []) as $attrName => $optionValue) {
                if (isset($attributeMap[$attrName][$optionValue])) {
                    $optionIds[] = $attributeMap[$attrName][$optionValue]->id;
                }
            }

            if ($optionIds !== []) {
                $variation->options()->sync($optionIds);
            }
        }

        foreach (array_diff($previousImages, $keptImages) as $orphan) {
            $this->deleteStoredPath($orphan);
        }
    }

    private function deleteStoredPath(?string $path): void
    {
        if (! $path || str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return;
        }

        Storage::disk('public')->delete($path);
    }
}
