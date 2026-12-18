{{--
    Row of line-icon feature columns separated by fine vertical dividers, as under "About Our Ministry"
    (docs/features/01-design-system.md, §2). Holds <x-ui.feature-column> items; stacks on phones.
--}}
<div {{ $attributes->class('grid divide-y divide-line sm:auto-cols-fr sm:grid-flow-col sm:divide-x sm:divide-y-0') }}>
    {{ $slot }}
</div>
