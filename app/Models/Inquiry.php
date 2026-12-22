<?php

namespace App\Models;

use App\Enums\InquiryCategory;
use Database\Factories\InquiryFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * A message sent through the contact form, managed by admins on the dashboard. Only what the visitor
 * fills in is fillable; read and reply fields are set by the dashboard with forceFill().
 * See docs/features/07-inquiries.md.
 *
 * @property int $id
 * @property string $name
 * @property string $email
 * @property InquiryCategory $category
 * @property string $message
 * @property bool $wants_account Whether the visitor asked for an account ("I would like to register").
 * @property string $locale
 * @property Carbon|null $read_at
 * @property bool $responded
 * @property Carbon|null $responded_at
 * @property string|null $response
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['name', 'email', 'category', 'message', 'wants_account', 'locale'])]
class Inquiry extends Model
{
    /** @use HasFactory<InquiryFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'category' => InquiryCategory::class,
            'wants_account' => 'boolean',
            'read_at' => 'datetime',
            'responded' => 'boolean',
            'responded_at' => 'datetime',
        ];
    }

    /**
     * Whether an admin has opened the inquiry on the dashboard.
     */
    public function isRead(): bool
    {
        return $this->read_at !== null;
    }
}
