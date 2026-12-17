<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MenuLocation extends Model
{
    public const HEADER = 'header';

    public const FOOTER = 'footer';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'location',
        'menu_id',
    ];

    /**
     * @return BelongsTo<Menu, $this>
     */
    public function menu(): BelongsTo
    {
        return $this->belongsTo(Menu::class);
    }

    /**
     * @return array<string, string>
     */
    public static function labels(): array
    {
        return [
            self::HEADER => 'Header menu',
            self::FOOTER => 'Footer menu',
        ];
    }

    public static function ensureDefaults(): void
    {
        foreach (array_keys(static::labels()) as $location) {
            static::query()->firstOrCreate(['location' => $location]);
        }
    }
}
