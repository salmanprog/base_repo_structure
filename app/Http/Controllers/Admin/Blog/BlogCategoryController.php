<?php

namespace App\Http\Controllers\Admin\Blog;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreBlogCategoryRequest;
use App\Http\Requests\Admin\UpdateBlogCategoryRequest;
use App\Models\BlogCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class BlogCategoryController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->get('q', ''));

        $categories = BlogCategory::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                        ->orWhere('slug', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('screens.admin.blog.categories.index', [
            'categories' => $categories,
            'search' => $search,
            'pageTitle' => 'Blog Categories',
            'breadcrumbs' => ['Blog Management', 'Category'],
        ]);
    }

    public function create(): View
    {
        return view('screens.admin.blog.categories.create', [
            'statuses' => BlogCategory::statuses(),
            'pageTitle' => 'Add Category',
            'breadcrumbs' => ['Blog Management', 'Category', 'Create'],
        ]);
    }

    public function store(StoreBlogCategoryRequest $request): RedirectResponse
    {
        $data = $request->safe()->only([
            'title',
            'description',
            'seo_title',
            'seo_description',
            'status',
        ]);

        if ($request->hasFile('image')) {
            $data['image_url'] = $this->storeImage($request->file('image'));
        }

        BlogCategory::query()->create($data);

        return redirect()
            ->route('admin.blog.categories.index')
            ->with('success', 'Category created.');
    }

    public function edit(BlogCategory $category): View
    {
        return view('screens.admin.blog.categories.edit', [
            'category' => $category,
            'statuses' => BlogCategory::statuses(),
            'pageTitle' => 'Edit Category',
            'breadcrumbs' => ['Blog Management', 'Category', 'Edit'],
        ]);
    }

    public function update(UpdateBlogCategoryRequest $request, BlogCategory $category): RedirectResponse
    {
        $data = $request->safe()->only([
            'title',
            'description',
            'seo_title',
            'seo_description',
            'status',
        ]);

        if ($request->boolean('remove_image')) {
            $this->deleteStored($category->image_url);
            $data['image_url'] = null;
        }

        if ($request->hasFile('image')) {
            $this->deleteStored($category->image_url);
            $data['image_url'] = $this->storeImage($request->file('image'));
        }

        if ($request->filled('title') && $request->string('title')->toString() !== $category->title) {
            $data['slug'] = BlogCategory::uniqueSlugFrom($request->string('title')->toString(), $category->id);
        }

        $category->update($data);

        return redirect()
            ->route('admin.blog.categories.edit', $category)
            ->with('success', 'Category updated.');
    }

    public function destroy(BlogCategory $category): RedirectResponse
    {
        $this->deleteStored($category->image_url);
        $category->delete();

        return redirect()
            ->route('admin.blog.categories.index')
            ->with('success', 'Category deleted.');
    }

    private function storeImage(UploadedFile $file): string
    {
        return $file->store('blog/categories', 'public');
    }

    private function deleteStored(?string $path): void
    {
        if (! filled($path)) {
            return;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return;
        }

        Storage::disk('public')->delete($path);
    }
}
