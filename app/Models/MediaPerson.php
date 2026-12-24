<?php

namespace App\Models;

use App\Enums\MediaPermission;
use Database\Factories\MediaPersonFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/**
 * A person who appears in a gallery element, and their permission to use it publicly. Name and email address are
 * shown only to Leaders and Admins. See docs/features/05-media-library.md.
 *
 * @property int $id
 * @property int $media_item_id
 * @property string $name
 * @property string $email
 * @property string $locale The language of the permission request.
 * @property MediaPermission $permission
 * @property string|null $token_hash SHA-256 of the token in the emailed link.
 * @property Carbon|null $requested_at When the request was last emailed.
 * @property Carbon|null $answered_at
 * @property bool $recorded_by_hand Whether a Leader or Admin recorded the answer, rather than the person from the link.
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read MediaItem $item
 */
#[Fillable(['name', 'email', 'locale'])]
#[Hidden(['token_hash'])]
class MediaPerson extends Model
{
    /** @use HasFactory<MediaPersonFactory> */
    use HasFactory;

    /**
     * The model's default attribute values.
     *
     * @var array<string, mixed>
     */
    protected $attributes = [
        'permission' => 'pending',
        'recorded_by_hand' => false,
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'permission' => MediaPermission::class,
            'requested_at' => 'datetime',
            'answered_at' => 'datetime',
            'recorded_by_hand' => 'boolean',
        ];
    }

    /**
     * @return BelongsTo<MediaItem, $this>
     */
    public function item(): BelongsTo
    {
        return $this->belongsTo(MediaItem::class, 'media_item_id');
    }

    /**
     * The person an emailed link belongs to, or null when the link is unknown or was replaced by a newer one.
     */
    public static function findByToken(string $token): ?self
    {
        return static::query()->where('token_hash', hash('sha256', $token))->first();
    }

    /**
     * Gives the person a new link, which replaces the previous one, and returns its token.
     */
    public function issueToken(): string
    {
        $token = Str::random(48);
        $this->forceFill(['token_hash' => hash('sha256', $token)])->save();

        return $token;
    }

    /**
     * Saves the person's answer. Pending clears an answer recorded by mistake.
     */
    public function answer(MediaPermission $permission, bool $byHand): void
    {
        $this->forceFill([
            'permission' => $permission,
            'answered_at' => $permission === MediaPermission::Pending ? null : now(),
            'recorded_by_hand' => $permission !== MediaPermission::Pending && $byHand,
        ])->save();
    }
}
