<x-layout :title="$title ?? null" noindex class="min-h-screen bg-paper text-ink dark:bg-zinc-800 dark:text-white">
    <flux:sidebar sticky collapsible="mobile" class="border-e border-line bg-surface dark:border-zinc-700 dark:bg-zinc-900">
        <flux:sidebar.header>
            <x-app-logo :sidebar="true" href="{{ route('dashboard') }}" wire:navigate />
            <flux:sidebar.collapse class="lg:hidden" />
        </flux:sidebar.header>

        <flux:sidebar.nav>
            <flux:sidebar.group :heading="__('membersLabel')" class="grid">
                {{-- For Admins the dashboard is the inquiry inbox, so it is named after it; others see the dashboard. --}}
                @can('manage-inquiries')
                    <flux:sidebar.item icon="inbox" :href="route('dashboard')" :current="request()->routeIs('dashboard')" wire:navigate>
                        {{ __('inquiriesLabel') }}
                    </flux:sidebar.item>
                @else
                    <flux:sidebar.item icon="home" :href="route('dashboard')" :current="request()->routeIs('dashboard')" wire:navigate>
                        {{ __('dashboardLabel') }}
                    </flux:sidebar.item>
                @endcan
                <flux:sidebar.item icon="photo" :href="route('gallery')" :current="request()->routeIs('gallery', 'gallery.*')" wire:navigate>
                    {{ __('galleryLabel') }}
                </flux:sidebar.item>
                @can('view-users')
                    <flux:sidebar.item icon="users" :href="route('users')" :current="request()->routeIs('users')" wire:navigate>
                        {{ __('usersLabel') }}
                    </flux:sidebar.item>
                @endcan
            </flux:sidebar.group>

            @can('use-maintenance-routes')
                {{-- The badge counts the live features the privacy policy doesn't describe yet (config/site-features.php) --}}
                @php($privacyUpdatesNeeded = \App\Support\SiteFeatures::privacyUpdatesNeededCount())
                <flux:sidebar.group :heading="__('adminLabel')" class="grid">
                    <flux:sidebar.item icon="wrench-screwdriver" :href="route('maintenance')" :current="request()->routeIs('maintenance')" wire:navigate
                        :badge="$privacyUpdatesNeeded > 0 ? $privacyUpdatesNeeded : null" badge:color="amber"
                        :title="$privacyUpdatesNeeded > 0 ? __('privacyUpdateNeededLabel') : null" data-test="maintenance-link">
                        {{ __('maintenanceLabel') }}
                    </flux:sidebar.item>
                </flux:sidebar.group>
            @endcan
        </flux:sidebar.nav>

        <flux:spacer />

        <x-language-switch compact class="px-3" />

        <x-desktop-user-menu class="hidden lg:block" :name="auth()->user()->name" />
    </flux:sidebar>

    <!-- Mobile User Menu -->
    <flux:header class="border-b border-line bg-surface lg:hidden dark:border-zinc-700 dark:bg-zinc-900">
        <flux:sidebar.toggle class="lg:hidden" icon="bars-2" inset="left" />

        <flux:spacer />

        <flux:dropdown position="top" align="end">
            <flux:profile
                :initials="auth()->user()->initials()"
                icon-trailing="chevron-down"
            />

            <flux:menu>
                <flux:menu.radio.group>
                    <div class="p-0 text-sm font-normal">
                        <div class="flex items-center gap-2 px-1 py-1.5 text-start text-sm">
                            <flux:avatar
                                :name="auth()->user()->name"
                                :initials="auth()->user()->initials()"
                            />

                            <div class="grid flex-1 text-start text-sm leading-tight">
                                <flux:heading class="truncate">{{ auth()->user()->name }}</flux:heading>
                                <flux:text class="truncate">{{ auth()->user()->email }}</flux:text>
                            </div>
                        </div>
                    </div>
                </flux:menu.radio.group>

                <flux:menu.separator />

                <flux:menu.radio.group>
                    <flux:menu.item :href="route('profile.edit')" icon="cog" wire:navigate>
                        {{ __('settingsLabel') }}
                    </flux:menu.item>
                </flux:menu.radio.group>

                <flux:menu.separator />

                <form method="POST" action="{{ route('logout') }}" class="w-full">
                    @csrf
                    <flux:menu.item
                        as="button"
                        type="submit"
                        icon="arrow-right-start-on-rectangle"
                        class="w-full cursor-pointer"
                        data-test="logout-button"
                    >
                        {{ __('logOutLabel') }}
                    </flux:menu.item>
                </form>
            </flux:menu>
        </flux:dropdown>
    </flux:header>

    {{ $slot }}
</x-layout>
