{{--
    The page shell every layout builds on, used as <x-layout> (App\View\Components\Layout): <html> in the
    page language, the shared <head>, and <body> with the toast messages and Flux's scripts.
    Attributes such as class go on <body>.

    Public pages pass :follows-appearance-setting="false": they always show the paper look, and only the
    account pages follow the Light / Dark / System setting (docs/features/01-design-system.md, §7).
--}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />

        <title>
            {{ filled($title) ? __($title).' - '.config('app.name', 'Laravel') : config('app.name', 'Laravel') }}
        </title>

        <x-favicons />

        @fonts

        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @if ($followsAppearanceSetting)
            @fluxAppearance
        @endif
    </head>
    <body {{ $attributes }}>
        {{ $slot }}

        @persist('toast')
            <flux:toast.group>
                <flux:toast />
            </flux:toast.group>
        @endpersist

        @fluxScripts
    </body>
</html>
