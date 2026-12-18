<nav {{ $attributes }} aria-label="{{ __('Language') }}">
    @foreach ($links as $link)
        <a href="{{ $link['url'] }}" hreflang="{{ $link['hreflang'] }}" lang="{{ $link['hreflang'] }}">{{ $link['name'] }}</a>
    @endforeach
</nav>
