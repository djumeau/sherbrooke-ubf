{{--
    Contact page: how to reach the ministry, in the page language. No street address (owner decision,
    docs/features/01-design-system.md, §12). Worship time and social links come from config/ministry.php
    and are hidden until they are filled in. The contact form itself comes with Feature 07 (inquiries).
--}}
@php
    $worshipTime = config('ministry.sunday_worship_time');
    $formattedWorshipTime = filled($worshipTime)
        ? \Illuminate\Support\Carbon::createFromFormat('H:i', $worshipTime)->isoFormat(__('timeFormat'))
        : null;
    $instagramUrl = config('ministry.instagram_url');
    $whatsAppUrl = config('ministry.whatsapp_url');
@endphp

<x-layouts::public :title="__('contactLabel')" :description="__('pages/contact.descriptionLabel')">
    <div class="mx-auto max-w-4xl px-4 py-16 sm:px-6">
        <x-ui.heading :level="1" underline="line">{{ __('contactLabel') }}</x-ui.heading>

        <x-ui.prose class="mt-8">
            <p>{{ __('pages/contact.introductionLabel') }}</p>
        </x-ui.prose>

        <div class="mt-10 grid gap-6 md:grid-cols-2">
            <x-ui.card>
                <x-ui.heading :level="2" class="text-2xl! sm:text-2xl!">{{ __('pages/contact.whereToFindUsLabel') }}</x-ui.heading>
                <ul class="mt-4 flex flex-col gap-3 text-lg">
                    <li class="flex items-center gap-3">
                        <i class="fa-solid fa-location-dot w-5 text-center text-primary-ink" aria-hidden="true"></i>
                        {{ __('cityAndProvinceLabel') }}
                    </li>
                    @if (filled($formattedWorshipTime))
                        <li class="flex items-center gap-3" data-worship-time>
                            <i class="fa-regular fa-clock w-5 text-center text-primary-ink" aria-hidden="true"></i>
                            {{ __('sundayWorshipTimeLabel', ['time' => $formattedWorshipTime]) }}
                        </li>
                    @endif
                </ul>
            </x-ui.card>

            <x-ui.card>
                <x-ui.heading :level="2" class="text-2xl! sm:text-2xl!">{{ __('pages/contact.writeToUsLabel') }}</x-ui.heading>
                <x-ui.prose class="mt-4">
                    <p>{{ __('pages/contact.formComingSoonLabel') }}</p>
                </x-ui.prose>
                @if (filled($instagramUrl) || filled($whatsAppUrl))
                    <div class="mt-6 flex flex-wrap gap-3">
                        @if (filled($instagramUrl))
                            <x-ui.button variant="secondary" :href="$instagramUrl" icon="fa-brands fa-instagram" rel="noopener">{{ __('followUsOnInstagramLabel') }}</x-ui.button>
                        @endif
                        @if (filled($whatsAppUrl))
                            <x-ui.button variant="secondary" :href="$whatsAppUrl" icon="fa-brands fa-whatsapp" rel="noopener">{{ __('pages/contact.messageUsOnWhatsAppLabel') }}</x-ui.button>
                        @endif
                    </div>
                @endif
            </x-ui.card>
        </div>
    </div>
</x-layouts::public>
