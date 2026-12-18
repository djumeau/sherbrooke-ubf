<?php

namespace App;

/**
 * What an account may do on the site. Every new account is a Member; an Admin is promoted by hand
 * (locally with Tinker, on production in phpMyAdmin), never through a form.
 */
enum UserRole: string
{
    case Member = 'member';
    case Admin = 'admin';

    /**
     * The role's name in the page language, e.g. on the profile page.
     */
    public function label(): string
    {
        return match ($this) {
            self::Member => __('Member'),
            self::Admin => __('Admin'),
        };
    }
}
