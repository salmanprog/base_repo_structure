<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Page extends Model
{
    use SoftDeletes;

    public const STATUS_DRAFT = 'draft';

    public const STATUS_PUBLISHED = 'published';

    public const TEMPLATE_DEFAULT = 'default';

    public const TEMPLATE_FULL_WIDTH = 'full-width';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'title',
        'slug',
        'template',
        'image_url',
        'description',
        'seo_title',
        'seo_description',
        'status',
    ];

    protected static function booted(): void
    {
        static::saving(function (Page $page): void {
            if (blank($page->slug) && filled($page->title)) {
                $page->slug = static::uniqueSlugFrom($page->title, $page->id);
            }
        });
    }

    /**
     * @return HasMany<PageMeta, $this>
     */
    public function metas(): HasMany
    {
        return $this->hasMany(PageMeta::class);
    }

    public function getMeta(string $key, mixed $default = null): mixed
    {
        $meta = $this->relationLoaded('metas')
            ? $this->metas->firstWhere('meta_key', $key)
            : $this->metas()->where('meta_key', $key)->first();

        return $meta?->meta_value ?? $default;
    }

    /**
     * @return array<string, string|null>
     */
    public function customFields(): array
    {
        $this->loadMissing('metas');

        return $this->metas
            ->mapWithKeys(fn (PageMeta $meta) => [$meta->meta_key => $meta->meta_value])
            ->all();
    }

    /**
     * @param  array<int, array{key?: string, meta_key?: string, value?: string|null, meta_value?: string|null, type?: string, meta_type?: string}>  $fields
     */
    public function syncCustomFields(array $fields): void
    {
        $keptKeys = [];

        foreach ($fields as $field) {
            $key = trim((string) ($field['key'] ?? $field['meta_key'] ?? ''));
            if ($key === '') {
                continue;
            }

            $value = $field['value'] ?? $field['meta_value'] ?? null;
            $type = $field['type'] ?? $field['meta_type'] ?? 'text';

            $this->metas()->updateOrCreate(
                ['meta_key' => $key],
                [
                    'meta_value' => $value,
                    'meta_type' => $type,
                ],
            );

            $keptKeys[] = $key;
        }

        if ($keptKeys === []) {
            $this->metas()->delete();
        } else {
            $this->metas()->whereNotIn('meta_key', $keptKeys)->delete();
        }
    }

    public static function uniqueSlugFrom(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'page';
        $slug = $base;
        $i = 1;

        while (
            static::withTrashed()
                ->where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $base.'-'.$i;
            $i++;
        }

        return $slug;
    }

    /**
     * @return list<string>
     */
    public static function statuses(): array
    {
        return [
            self::STATUS_DRAFT,
            self::STATUS_PUBLISHED,
        ];
    }

    /**
     * @return list<string>
     */
    public static function templates(): array
    {
        return array_keys(config('page_templates', [
            self::TEMPLATE_DEFAULT => [],
            self::TEMPLATE_FULL_WIDTH => [],
        ]));
    }

    /**
     * @param  Builder<Page>  $query
     * @return Builder<Page>
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_PUBLISHED);
    }
}
