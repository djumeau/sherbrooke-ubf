<?php

namespace App\Models;

use App\Models\Concerns\HasBilingualText;
use Database\Factories\MediaTagFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Carbon;

/**
 * A key word on gallery categories and media, in French and English: "CBU" and "UBF". See docs/features/05-media-library.md.
 *
 * @property int $id
 * @property string $name_en
 * @property string $name_fr
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['name_en', 'name_fr'])]
class MediaTag extends Model
{
    /** @use HasFactory<MediaTagFactory> */
    use HasBilingualText, HasFactory;

    /**
     * @return BelongsToMany<MediaItem, $this>
     */
    public function items(): BelongsToMany
    {
        return $this->belongsToMany(MediaItem::class);
    }
}
