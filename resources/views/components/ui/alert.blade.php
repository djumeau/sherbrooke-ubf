{{--
    Message banner (docs/features/01-design-system.md, §3.5).
    - type: success, error, warning or info. Errors are announced at once (role="alert"); the others politely
      (role="status"). Pass role="note" for a message that is part of the page, such as the untranslated notice.
--}}
@props([
    'type' => 'info',
])

@php
    [$accentClasses, $icon, $role] = match ($type) {
        'success' => ['border-success text-success', 'fa-circle-check', 'status'],
        'error' => ['border-error text-error', 'fa-circle-exclamation', 'alert'],
        'warning' => ['border-warning text-warning', 'fa-triangle-exclamation', 'status'],
        'info' => ['border-primary-ink text-primary-ink', 'fa-circle-info', 'status'],
        default => throw new InvalidArgumentException("Unknown alert type [{$type}]."),
    };
@endphp

<div {{ $attributes->merge(['role' => $role])->class("flex items-start gap-3 rounded-sm border-s-4 bg-surface px-4 py-3 shadow-paper {$accentClasses}") }}>
    <i class="fa-solid {{ $icon }} mt-1" aria-hidden="true"></i>
    <div class="text-ink">{{ $slot }}</div>
</div>
