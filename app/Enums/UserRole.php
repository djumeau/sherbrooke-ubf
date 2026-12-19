<?php

namespace App\Enums;

/**
 * What an account may do on the site, from least to most access. Every new account is a Guest;
 * other roles are given by hand, never through a form. Only Admin grants anything so far.
 */
enum UserRole: string
{
    case Guest = 'guest';
    case Member = 'member';
    case Leader = 'leader';
    case Admin = 'admin';

    /**
     * The role's name in the page language, e.g. on the profile page.
     */
    public function label(): string
    {
        return match ($this) {
            self::Guest => __('guestLabel'),
            self::Member => __('memberLabel'),
            self::Leader => __('leaderLabel'),
            self::Admin => __('adminLabel'),
        };
    }
}
