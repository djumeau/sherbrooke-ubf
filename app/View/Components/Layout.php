<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

/**
 * The page shell every layout builds on: <x-layout>. Its view is resources/views/layout.blade.php.
 */
class Layout extends Component
{
    /**
     * @param  string|null  $title  The page title, already translated; the site name is added after it.
     * @param  bool  $followsAppearanceSetting  False on public pages, which always show the paper look; account pages follow the Light / Dark / System setting.
     */
    public function __construct(
        public ?string $title = null,
        public bool $followsAppearanceSetting = true,
    ) {}

    public function render(): View|Closure|string
    {
        return view('layout');
    }
}
