{{--
    Public footer: city, Sunday worship (times, venue and address), social links, language switch and a
    discreet sign-in link. The only address shown is the public worship venue, never a private home.
    Worship details and social links come from config/ministry.php and are hidden until they are filled in.
    The top edge is torn paper, like the event cards; on wider screens the columns sit in one row, equally spaced.
--}}
@php
    $hasWorshipDetails = filled(config('ministry.sunday_worship_time'))
        || filled(config('ministry.sunday_worship_venue'))
        || filled(config('ministry.sunday_worship_street_address'));
    /** @var list<array{name: string, url: string, icon: string}> $socialLinks */
    $socialLinks = array_values(array_filter([
        ['name' => 'Instagram', 'url' => config('ministry.instagram_url'), 'icon' => 'fa-instagram'],
        ['name' => 'WhatsApp', 'url' => config('ministry.whatsapp_url'), 'icon' => 'fa-whatsapp'],
    ], fn (array $link): bool => filled($link['url'])));
    $linkClasses = 'rounded-sm text-ink hover:text-primary-ink focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ink';
@endphp
{{-- The mask that tears the top edge would also cut off a box-shadow, so the shadow sits on the <footer>. --}}
<footer class="mt-16 drop-shadow-[0_-1px_3px_rgb(60_48_30_/_0.14)]">
    <div class="paper-torn-top bg-surface pt-2">
        <div class="mx-auto flex max-w-6xl flex-col gap-8 px-4 py-10 text-muted sm:px-6 md:flex-row md:flex-wrap md:justify-between">
            <div class="flex flex-col gap-2">
                <a href="{{ route('home') }}" class="flex items-center gap-3 self-start rounded-sm text-ink focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-ink">
                    <x-brand-logo :decorative="true" class="h-8" />
                    <span class="text-xl font-semibold tracking-wide">Sherbrooke</span>
                </a>
                <p>{{ __('cityAndProvinceLabel') }}</p>
            </div>

            @if ($hasWorshipDetails)
                <div class="flex flex-col gap-2">
                    <h2 class="font-semibold text-ink">{{ __('sundayWorshipLabel') }}</h2>
                    <x-sunday-worship />
                </div>
            @endif

            @if ($socialLinks !== [])
                <div class="flex flex-col gap-2">
                    <h2 class="font-semibold text-ink">{{ __('followUsLabel') }}</h2>
                    <ul class="flex flex-col gap-2">
                        @foreach ($socialLinks as $link)
                            <li>
                                <a href="{{ $link['url'] }}" rel="noopener" class="inline-flex items-center gap-2 {{ $linkClasses }}">
                                    <i class="fa-brands {{ $link['icon'] }} text-lg" aria-hidden="true"></i>
                                    {{ $link['name'] }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- One row: the language button, then the settings cog (or "Log in"), centred on the same line. --}}
            <div class="flex items-center gap-3 self-start">
                <x-language-switch compact class="text-ink" />
                @auth
                    <a href="{{ route('dashboard') }}" class="inline-flex size-10 items-center justify-center {{ $linkClasses }}" title="{{ __('dashboardLabel') }}">
                        <i class="fa-solid fa-gear text-lg" aria-hidden="true"></i>
                        <span class="sr-only">{{ __('dashboardLabel') }}</span>
                    </a>
                @else
                    <a href="{{ route('login') }}" class="{{ $linkClasses }}">{{ __('logInLabel') }}</a>
                @endauth
            </div>
        </div>
    </div>
</footer>
