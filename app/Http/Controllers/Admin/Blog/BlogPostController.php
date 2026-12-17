<?php

namespace App\Http\Controllers\Admin\Blog;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreBlogPostRequest;
use App\Http\Requests\Admin\UpdateBlogPostRequest;
use App\Models\BlogCategory;
use App\Models\BlogPost;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class BlogPostController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->get('q', ''));

        $posts = BlogPost::query()
            ->with('category')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                        ->orWhereHas('category', fn ($c) => $c->where('title', 'like', "%{$search}%"));
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('screens.admin.blog.posts.index', [
            'posts' => $posts,
            'search' => $search,
            'pageTitle' => 'Blog Posts',
            'breadcrumbs' => ['Blog Management', 'Post'],
        ]);
    }

    public function create(): View
    {
        return view('screens.admin.blog.posts.create', [
            'categories' => BlogCategory::query()->orderBy('title')->get(['id', 'title']),
            'statuses' => BlogPost::statuses(),
            'pageTitle' => 'Add Post',
            'breadcrumbs' => ['Blog Management', 'Post', 'Create'],
        ]);
    }

    public function store(StoreBlogPostRequest $request): RedirectResponse
    {
        $data = $request->safe()->only([
            'title',
            'blog_category',
            'description',
            'seo_title',
            'seo_description',
            'status',
        ]);

        if ($request->hasFile('image')) {
            $data['image_url'] = $this->storeImage($request->file('image'));
        }

        BlogPost::query()->create($data);

        return redirect()
            ->route('admin.blog.posts.index')
            ->with('success', 'Post created.');
    }

    public function edit(BlogPost $post): View
    {
        return view('screens.admin.blog.posts.edit', [
            'post' => $post,
            'categories' => BlogCategory::query()->orderBy('title')->get(['id', 'title']),
            'statuses' => BlogPost::statuses(),
            'pageTitle' => 'Edit Post',
            'breadcrumbs' => ['Blog Management', 'Post', 'Edit'],
        ]);
    }

    public function update(UpdateBlogPostRequest $request, BlogPost $post): RedirectResponse
    {
        $data = $request->safe()->only([
            'title',
            'blog_category',
            'description',
            'seo_title',
            'seo_description',
            'status',
        ]);

        if ($request->boolean('remove_image')) {
            $this->deleteStored($post->image_url);
            $data['image_url'] = null;
        }

        if ($request->hasFile('image')) {
            $this->deleteStored($post->image_url);
            $data['image_url'] = $this->storeImage($request->file('image'));
        }

        $post->update($data);

        return redirect()
            ->route('admin.blog.posts.edit', $post)
            ->with('success', 'Post updated.');
    }

    public function destroy(BlogPost $post): RedirectResponse
    {
        $this->deleteStored($post->image_url);
        $post->delete();

        return redirect()
            ->route('admin.blog.posts.index')
            ->with('success', 'Post deleted.');
    }

    private function storeImage(UploadedFile $file): string
    {
        return $file->store('blog/posts', 'public');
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
