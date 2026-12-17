<?php

namespace App\Services;

use App\Models\Page;
use Illuminate\Support\Collection;

class PageService
{
    public function findBySlug(string $slug): ?Page
    {
        return Page::query()
            ->published()
            ->with('metas')
            ->where('slug', $slug)
            ->first();
    }

    public function findByTemplate(string $template): ?Page
    {
        return Page::query()
            ->published()
            ->with('metas')
            ->where('template', $template)
            ->latest()
            ->first();
    }

    /**
     * @return Collection<int, Page>
     */
    public function allByTemplate(string $template): Collection
    {
        return Page::query()
            ->published()
            ->with('metas')
            ->where('template', $template)
            ->latest()
            ->get();
    }

    public function meta(string $slug, string $key, mixed $default = null): mixed
    {
        $page = $this->findBySlug($slug);

        if (! $page) {
            return $default;
        }

        return $page->getMeta($key, $default);
    }

    /**
     * @return array<string, mixed>|null
     */
    public function toArray(?Page $page): ?array
    {
        if (! $page) {
            return null;
        }

        $page->loadMissing('metas');

        return [
            'id' => $page->id,
            'title' => $page->title,
            'slug' => $page->slug,
            'template' => $page->template,
            'image_url' => $page->image_url,
            'description' => $page->description,
            'seo_title' => $page->seo_title,
            'seo_description' => $page->seo_description,
            'status' => $page->status,
            'custom_fields' => $page->customFields(),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function templateDefinitions(): array
    {
        return config('page_templates', []);
    }
}
