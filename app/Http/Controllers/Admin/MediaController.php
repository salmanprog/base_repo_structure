<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreMediaRequest;
use App\Http\Requests\Admin\UpdateMediaRequest;
use App\Models\Media;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class MediaController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->get('q', ''));

        $media = Media::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                        ->orWhere('slug', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('screens.admin.media.index', [
            'media' => $media,
            'search' => $search,
            'pageTitle' => 'Media',
            'breadcrumbs' => ['Media'],
        ]);
    }

    public function library(): JsonResponse
    {
        $media = Media::query()
            ->latest()
            ->get(['id', 'title', 'slug', 'image_url', 'status']);

        return response()->json(['media' => $media]);
    }

    public function upload(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'image' => ['required', 'image', 'max:5120'],
            'title' => ['nullable', 'string', 'max:255'],
        ], [
            'image.required' => 'Please choose an image to upload.',
            'image.image' => 'Please upload a valid image file (JPG, PNG, GIF, or WebP).',
            'image.max' => 'The image must be 5MB or smaller.',
        ]);

        $file = $request->file('image');
        $title = filled($validated['title'] ?? null)
            ? $validated['title']
            : (pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME) ?: 'Untitled media');

        $item = Media::query()->create([
            'title' => $title,
            'status' => Media::STATUS_ACTIVE,
            'image_url' => $this->storeImage($file),
        ]);

        return response()->json([
            'media' => $item->only(['id', 'title', 'slug', 'image_url', 'status']),
        ]);
    }

    public function create(): View
    {
        return view('screens.admin.media.create', [
            'statuses' => Media::statuses(),
            'pageTitle' => 'Add Media',
            'breadcrumbs' => ['Media', 'Create'],
        ]);
    }

    public function store(StoreMediaRequest $request): RedirectResponse|JsonResponse
    {
        $data = $request->safe()->only(['title', 'status']);

        if ($request->hasFile('image')) {
            $data['image_url'] = $this->storeImage($request->file('image'));
        }

        Media::query()->create($data);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'message' => 'Media created successfully.',
                'redirect' => route('admin.media.index'),
            ]);
        }

        return redirect()
            ->route('admin.media.index')
            ->with('success', 'Media created.');
    }

    public function edit(Media $medium): View
    {
        return view('screens.admin.media.edit', [
            'mediaItem' => $medium,
            'statuses' => Media::statuses(),
            'pageTitle' => 'Edit Media',
            'breadcrumbs' => ['Media', 'Edit'],
        ]);
    }

    public function update(UpdateMediaRequest $request, Media $medium): RedirectResponse|JsonResponse
    {
        $data = $request->safe()->only(['title', 'status']);

        if ($request->hasFile('image')) {
            $this->deleteImage($medium->image_url);
            $data['image_url'] = $this->storeImage($request->file('image'));
        }

        $medium->update($data);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'message' => 'Media updated successfully.',
                'redirect' => route('admin.media.edit', $medium),
            ]);
        }

        return redirect()
            ->route('admin.media.edit', $medium)
            ->with('success', 'Media updated.');
    }

    public function destroy(Media $medium): RedirectResponse
    {
        $medium->delete();

        return redirect()
            ->route('admin.media.index')
            ->with('success', 'Media deleted.');
    }

    private function storeImage(UploadedFile $file): string
    {
        $path = $file->store('media', 'public');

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
