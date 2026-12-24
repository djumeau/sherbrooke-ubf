<?php

namespace App\Models;

use App\Enums\MediaPermission;
use App\Enums\MediaType;
use App\Models\Concerns\HasBilingualText;
use App\Support\Locales;
use App\Support\MediaFiles;
use Database\Factories\MediaItemFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * An element of the media gallery: a photo, an SVG illustration, a video or a PDF document. Its files never change
 * once added, because the permission of the people in it is given for them. See docs/features/05-media-library.md.
 *
 * @property int $id
 * @property int $media_category_id
 * @property MediaType $type
 * @property string $path
 * @property string $thumbnail_path
 * @property int|null $width
 * @property int|null $height
 * @property string|null $video_url
 * @property string|null $document_path_en The PDF in each language; null for other types.
 * @property string|null $document_path_fr
 * @property string $alt_en
 * @property string $alt_fr
 * @property string $credit
 * @property Carbon|null $featured_at When it was chosen for the homepage.
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read Collection<int, MediaPerson> $people
 * @property-read Collection<int, MediaTag> $tags
 */
#[Fillable(['type', 'path', 'thumbnail_path', 'width', 'height', 'video_url', 'document_path_en', 'document_path_fr', 'alt_en', 'alt_fr', 'credit'])]
class MediaItem extends Model
{
    /** @use HasFactory<MediaItemFactory> */
    use HasBilingualText, HasFactory;

    /**
     * The files go with the element.
     */
    protected static function booted(): void
    {
        static::deleted(fn (MediaItem $item) => MediaFiles::delete(...array_filter([
            $item->path,
            $item->thumbnail_path,
            $item->document_path_en,
            $item->document_path_fr,
        ])));
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'type' => MediaType::class,
            'featured_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<MediaCategory, $this>
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(MediaCategory::class, 'media_category_id');
    }

    /**
     * @return BelongsToMany<MediaTag, $this>
     */
    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(MediaTag::class);
    }

    /**
     * @return HasMany<MediaPerson, $this>
     */
    public function people(): HasMany
    {
        return $this->hasMany(MediaPerson::class);
    }

    /**
     * Only media every tagged person allows (or that show no one).
     *
     * @param  Builder<MediaItem>  $query
     */
    public function scopePermitted(Builder $query): void
    {
        $query->whereDoesntHave('people', fn (Builder $people) => $people->where('permission', '!=', MediaPermission::Granted));
    }

    /**
     * What an account sees in the gallery: Leaders and Admins everything, others only permitted media.
     *
     * @param  Builder<MediaItem>  $query
     */
    public function scopeVisibleTo(Builder $query, User $user): void
    {
        if ($user->cannot('manage-media')) {
            $query->permitted();
        }
    }

    /**
     * What the homepage shows: featured media, as long as every tagged person allows it. A withdrawn permission
     * takes the element off the homepage at once.
     *
     * @param  Builder<MediaItem>  $query
     */
    public function scopeOnHomepage(Builder $query): void
    {
        $query->whereNotNull('featured_at')->permitted();
    }

    public function isFeatured(): bool
    {
        return $this->featured_at !== null;
    }

    /**
     * Whether every tagged person allows public use.
     */
    public function isPermitted(): bool
    {
        return $this->people->every(fn (MediaPerson $person): bool => $person->permission === MediaPermission::Granted);
    }

    /**
     * Where the video is hosted, to name the site its link leads to.
     */
    public function videoProvider(): string
    {
        return str_contains((string) parse_url((string) $this->video_url, PHP_URL_HOST), 'vimeo') ? 'Vimeo' : 'YouTube';
    }

    /**
     * The address of the full picture; a video's or document's is its thumbnail in full size.
     */
    public function fileUrl(): string
    {
        return route('media.file', ['mediaItem' => $this, 'size' => 'full']);
    }

    /**
     * The address of a document's PDF in the page language.
     */
    public function documentUrl(): string
    {
        return route('media.file', ['mediaItem' => $this, 'size' => 'document-'.Locales::segmentForLocale(app()->getLocale())]);
    }

    /**
     * The thumbnail's width in pixels, for srcset; null for an SVG illustration.
     */
    public function thumbnailWidth(): ?int
    {
        return $this->width === null || $this->height === null ? null : MediaFiles::thumbnailWidth($this->width, $this->height);
    }

    public function thumbnailUrl(): string
    {
        return route('media.file', ['mediaItem' => $this, 'size' => 'thumbnail']);
    }
}
