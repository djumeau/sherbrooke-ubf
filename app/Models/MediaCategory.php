<?php

namespace App\Models;

use App\Models\Concerns\HasBilingualText;
use Database\Factories\MediaCategoryFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * A category of the media gallery, titled in French and English. See docs/features/05-media-library.md.
 *
 * @property int $id
 * @property string $title_en
 * @property string $title_fr
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read Collection<int, MediaTag> $tags
 */
#[Fillable(['title_en', 'title_fr'])]
class MediaCategory extends Model
{
    /** @use HasFactory<MediaCategoryFactory> */
    use HasBilingualText, HasFactory;

    /**
     * @return HasMany<MediaItem, $this>
     */
    public function items(): HasMany
    {
        return $this->hasMany(MediaItem::class);
    }

    /**
     * @return BelongsToMany<MediaTag, $this>
     */
    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(MediaTag::class);
    }
}
