<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Menu extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'slug',
    ];

    protected static function booted(): void
    {
        static::saving(function (Menu $menu): void {
            if (blank($menu->slug) && filled($menu->name)) {
                $menu->slug = static::uniqueSlugFrom($menu->name, $menu->id);
            }
        });
    }

    /**
     * @return HasMany<MenuItem, $this>
     */
    public function items(): HasMany
    {
        return $this->hasMany(MenuItem::class)->orderBy('sort_order');
    }

    /**
     * @return HasMany<MenuItem, $this>
     */
    public function rootItems(): HasMany
    {
        return $this->hasMany(MenuItem::class)
            ->whereNull('parent_id')
            ->orderBy('sort_order');
    }

    /**
     * @return HasMany<MenuLocation, $this>
     */
    public function locations(): HasMany
    {
        return $this->hasMany(MenuLocation::class);
    }

    public static function uniqueSlugFrom(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name) ?: 'menu';
        $slug = $base;
        $i = 1;

        while (
            static::query()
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
     * Nested tree for the menu builder UI.
     *
     * @return list<array<string, mixed>>
     */
    public function tree(): array
    {
        $this->loadMissing(['items.page']);

        $byParent = $this->items->groupBy(fn (MenuItem $item) => $item->parent_id ?? 0);

        $build = function ($parentId) use (&$build, $byParent): array {
            return ($byParent->get($parentId) ?? collect())
                ->values()
                ->map(function (MenuItem $item) use (&$build) {
                    return [
                        'id' => $item->id,
                        'title' => $item->title,
                        'url' => $item->resolvedUrl(),
                        'type' => $item->type,
                        'page_id' => $item->page_id,
                        'target' => $item->target,
                        'children' => $build($item->id),
                    ];
                })
                ->all();
        };

        return $build(0);
    }
}
