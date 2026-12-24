<?php

namespace App\Enums;

/**
 * A tagged person's answer to the request to use a photo or video of them publicly (Law 25).
 */
enum MediaPermission: string
{
    case Pending = 'pending';
    case Granted = 'granted';
    case Refused = 'refused';

    /**
     * The answer in the page language.
     */
    public function label(): string
    {
        return match ($this) {
            self::Pending => __('permissionPendingLabel'),
            self::Granted => __('permissionGrantedLabel'),
            self::Refused => __('permissionRefusedLabel'),
        };
    }

    /**
     * The answer's Flux badge colour.
     */
    public function color(): string
    {
        return match ($this) {
            self::Pending => 'amber',
            self::Granted => 'green',
            self::Refused => 'red',
        };
    }
}
