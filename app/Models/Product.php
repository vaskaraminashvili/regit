<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Product extends Model implements HasMedia
{
    use InteractsWithMedia;

    // Matches watch, youtu.be, shorts, live and embed links; captures the video id.
    public const YOUTUBE_REGEX = '~^https?://(?:www\.|m\.)?(?:youtube\.com/(?:watch\?(?:[^#]*&)?v=|shorts/|live/|embed/)|youtu\.be/)([\w-]{11})(?![\w-])~';

    protected $guarded = [];

    public function youtubeId(): ?string
    {
        return preg_match(self::YOUTUBE_REGEX, (string) $this->youtube_url, $matches) ? $matches[1] : null;
    }

    protected function casts(): array
    {
        return [
            'in_stock' => 'boolean',
            'status' => 'boolean',
            'price' => 'integer',
        ];
    }

    public function unitPrice(bool $withInstallation = false): int
    {
        return (int) $this->price + ($withInstallation ? (int) config('shop.installation_fee') : 0);
    }

    protected function getMediaCollectionName(): string
    {
        return 'products';
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}
