<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class SiteSetting extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'logo',
        'favicon',
        'email',
        'phone',
        'address',
        'social_links',
        'footer_logo',
        'footer_description',
        'footer_copyright',
        'footer_email',
        'footer_phone',
        'footer_social_links',
    ];

    protected function casts(): array
    {
        return [
            'social_links' => 'array',
            'footer_social_links' => 'array',
        ];
    }

    public static function current(): self
    {
        return static::query()->first() ?? static::query()->create([]);
    }

    public function mediaUrl(?string $path): ?string
    {
        if (! filled($path)) {
            return null;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://') || str_starts_with($path, '/')) {
            return $path;
        }

        return Storage::disk('public')->url($path);
    }

    public function logoUrl(): ?string
    {
        return $this->mediaUrl($this->logo);
    }

    public function faviconUrl(): ?string
    {
        return $this->mediaUrl($this->favicon);
    }

    public function footerLogoUrl(): ?string
    {
        return $this->mediaUrl($this->footer_logo);
    }
}
