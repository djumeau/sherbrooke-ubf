<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

/**
 * A site setting an admin changes on the dashboard, stored as a key and a text value.
 *
 * @property int $id
 * @property string $key
 * @property string|null $value
 */
#[Fillable(['key', 'value'])]
class Setting extends Model
{
    /**
     * Email address that receives a copy of each new inquiry.
     */
    public const INQUIRY_COPY_EMAIL = 'inquiry_copy_email';

    /**
     * The setting's value, or null when it has never been saved or is empty.
     */
    public static function get(string $key): ?string
    {
        $value = static::query()->where('key', $key)->value('value');

        return filled($value) ? (string) $value : null;
    }

    /**
     * Save the setting's value; an empty value clears it.
     */
    public static function put(string $key, ?string $value): void
    {
        static::query()->updateOrCreate(['key' => $key], ['value' => filled($value) ? $value : null]);
    }
}
