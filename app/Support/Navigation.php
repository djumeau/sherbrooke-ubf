<?php

namespace App\Support;

/**
 * The public site's main navigation, shared by the header and the footer so both always list the same pages.
 */
class Navigation
{
    /**
     * The main pages, in the current language, each marked when it is the page being viewed.
     *
     * @return list<array{label: string, url: string, current: bool}>
     */
    public static function items(): array
    {
        return [
            ['label' => __('homeLabel'), 'url' => route('home'), 'current' => request()->routeIs('home')],
            ['label' => __('contactLabel'), 'url' => route('contact'), 'current' => request()->routeIs('contact')],
        ];
    }
}
