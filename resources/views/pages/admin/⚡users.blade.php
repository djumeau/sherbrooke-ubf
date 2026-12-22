<?php

use App\Actions\InviteUser;
use App\Enums\UserRole;
use App\Models\User;
use App\Support\Locales;
use Flux\Flux;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

/*
 * The accounts on the site. Leaders and Admins see the list (the view-users gate); only Admins can add an account
 * directly, change its profile, send a set-password link, suspend or reactivate it, or delete it (manage-users),
 * and Leaders see none of those controls. An Admin cannot change, suspend or delete their own account here, so the
 * site always keeps an Admin.
 * See docs/features/08-admin-dashboard.md.
 */
new #[Title('usersLabel')] class extends Component {
    use WithPagination;

    /**
     * Filters the list by name or email address.
     */
    public string $search = '';

    /**
     * Whether the Add User modal is open.
     */
    public bool $addingUser = false;

    public string $newUserName = '';

    public string $newUserEmail = '';

    public string $newUserRole = 'guest';

    /**
     * The language of the set-password email and of later emails to the account.
     */
    public string $newUserLocale = 'fr_CA';

    public function mount(): void
    {
        Gate::authorize('view-users');
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function startAddingUser(): void
    {
        Gate::authorize('manage-users');

        $this->reset('newUserName', 'newUserEmail', 'newUserRole');
        $this->newUserLocale = app()->getLocale();
        $this->resetValidation();
        $this->addingUser = true;
    }

    public function cancelAddingUser(): void
    {
        $this->reset('addingUser', 'newUserName', 'newUserEmail', 'newUserRole');
    }

    /**
     * Creates an account without a registration request, then emails the new user a link to choose their password.
     */
    public function createUser(InviteUser $inviteUser): void
    {
        Gate::authorize('manage-users');

        $this->newUserEmail = Str::lower(trim($this->newUserEmail));

        $validated = $this->validate([
            'newUserName' => ['required', 'string', 'max:255'],
            'newUserEmail' => ['required', 'string', 'email', 'max:255', Rule::unique(User::class, 'email')],
            'newUserRole' => ['required', Rule::enum(UserRole::class)],
            'newUserLocale' => ['required', Rule::in(Locales::supported())],
        ]);

        $user = $inviteUser->create($validated['newUserName'], $validated['newUserEmail'], UserRole::from($validated['newUserRole']), $validated['newUserLocale']);

        $inviteUser->sendSetPasswordLink($user)
            ? Flux::toast(variant: 'success', text: __('userCreatedLabel', ['email' => $user->email]))
            : Flux::toast(variant: 'warning', text: __('userCreatedEmailFailedLabel', ['email' => $user->email]));

        $this->cancelAddingUser();
    }

    public function changeRole(int $userId, string $role): void
    {
        Gate::authorize('manage-users');

        $user = $this->otherUser($userId);
        $newRole = UserRole::tryFrom($role);

        if ($newRole === null || $newRole === $user->role) {
            return;
        }

        $user->forceFill(['role' => $newRole])->save();

        Flux::toast(variant: 'success', text: __('pages/admin/users.profileChangedLabel', ['name' => $user->name, 'profile' => $newRole->label()]));
    }

    /**
     * Suspends an active account, or reactivates a suspended one. A suspended account is signed out at its next
     * request and cannot sign in (App\Http\Middleware\EnsureAccountIsActive); nothing else about it changes.
     */
    public function toggleSuspension(int $userId): void
    {
        Gate::authorize('manage-users');

        $user = $this->otherUser($userId);
        $user->forceFill(['suspended_at' => $user->isSuspended() ? null : now()])->save();

        Flux::toast(
            variant: 'success',
            text: __($user->isSuspended() ? 'pages/admin/users.suspendedToastLabel' : 'pages/admin/users.reactivatedToastLabel', ['name' => $user->name]),
        );
    }

    /**
     * For a user who lost the set-password email, or whose link expired.
     */
    public function sendSetPasswordLink(int $userId, InviteUser $inviteUser): void
    {
        Gate::authorize('manage-users');

        $user = $this->otherUser($userId);

        $inviteUser->sendSetPasswordLink($user)
            ? Flux::toast(variant: 'success', text: __('pages/admin/users.linkSentLabel', ['email' => $user->email]))
            : Flux::toast(variant: 'danger', text: __('pages/admin/users.linkFailedLabel', ['email' => $user->email]));
    }

    public function delete(int $userId): void
    {
        Gate::authorize('manage-users');

        $user = $this->otherUser($userId);
        $user->delete();

        Flux::toast(variant: 'success', text: __('pages/admin/users.deletedToastLabel', ['name' => $user->name]));
    }

    /**
     * An account other than the Admin's own: their own is managed from their settings, which keeps the site's
     * last Admin from removing themselves.
     */
    private function otherUser(int $userId): User
    {
        $user = User::findOrFail($userId);

        abort_if($user->is(auth()->user()), 403);

        return $user;
    }

    /**
     * @return array{users: LengthAwarePaginator<int, User>, canManageUsers: bool, languages: array<string, string>}
     */
    public function with(): array
    {
        $search = Str::lower(trim($this->search));

        return [
            'users' => User::query()
                ->when($search !== '', fn ($query) => $query->where(fn ($query) => $query
                    ->whereRaw('lower(name) like ?', ["%{$search}%"])
                    ->orWhereRaw('lower(email) like ?', ["%{$search}%"])))
                ->orderBy('name')
                ->orderBy('id')
                ->paginate(25),
            'canManageUsers' => Gate::allows('manage-users'),
            // Each language named in its own language, as in the language switch.
            'languages' => collect(Locales::supported())
                ->mapWithKeys(fn (string $locale): array => [$locale => Str::ucfirst(Locale::getDisplayLanguage($locale, $locale) ?: $locale)])
                ->all(),
        ];
    }
}; ?>

<section class="flex w-full flex-col gap-8" data-test="users-page">
    <div class="flex flex-wrap items-start justify-between gap-4">
        <div>
            <flux:heading size="xl" level="1">{{ __('usersLabel') }}</flux:heading>
            <flux:subheading>{{ __('pages/admin/users.descriptionLabel') }}</flux:subheading>
        </div>
        @can('manage-users')
            <flux:button variant="primary" icon="user-plus" wire:click="startAddingUser" data-test="add-user">{{ __('addUserLabel') }}</flux:button>
        @endcan
    </div>

    <flux:input wire:model.live.debounce.300ms="search" icon="magnifying-glass" :placeholder="__('pages/admin/users.searchLabel')" :aria-label="__('pages/admin/users.searchLabel')" class="max-w-md" />

    @if ($users->isEmpty())
        <flux:text data-test="no-users">{{ __('pages/admin/users.noUsersLabel') }}</flux:text>
    @else
        <flux:table :paginate="$users">
            <flux:table.columns>
                <flux:table.column>{{ __('nameLabel') }}</flux:table.column>
                <flux:table.column>{{ __('emailLabel') }}</flux:table.column>
                <flux:table.column>{{ __('profileLabel') }}</flux:table.column>
                <flux:table.column>{{ __('statusLabel') }}</flux:table.column>
                <flux:table.column>{{ __('pages/admin/users.createdLabel') }}</flux:table.column>
                @if ($canManageUsers)
                    <flux:table.column><span class="sr-only">{{ __('actionsLabel') }}</span></flux:table.column>
                @endif
            </flux:table.columns>

            <flux:table.rows>
                @foreach ($users as $user)
                    @php($isCurrentUser = $user->is(auth()->user()))
                    @php($canManage = ! $isCurrentUser && $canManageUsers)
                    <flux:table.row :key="$user->id" data-test="user-row">
                        <flux:table.cell>
                            <div class="flex items-center gap-2">
                                {{ $user->name }}
                                @if ($isCurrentUser)
                                    <flux:badge size="sm">{{ __('pages/admin/users.youLabel') }}</flux:badge>
                                @endif
                            </div>
                        </flux:table.cell>
                        <flux:table.cell>{{ $user->email }}</flux:table.cell>
                        <flux:table.cell>
                            @unless ($canManage)
                                {{ $user->role->label() }}
                            @else
                                <flux:select
                                    size="sm"
                                    x-on:change="$wire.changeRole({{ $user->id }}, $event.target.value)"
                                    :aria-label="__('pages/admin/users.profileOfLabel', ['name' => $user->name])"
                                    data-test="change-role"
                                >
                                    @foreach (UserRole::cases() as $role)
                                        <flux:select.option :value="$role->value" :selected="$user->role === $role" wire:key="role-{{ $user->id }}-{{ $role->value }}">{{ $role->label() }}</flux:select.option>
                                    @endforeach
                                </flux:select>
                            @endunless
                        </flux:table.cell>
                        <flux:table.cell>
                            @if ($user->isSuspended())
                                <flux:badge size="sm" color="red" icon="pause-circle" data-test="suspended">{{ __('pages/admin/users.suspendedLabel') }}</flux:badge>
                            @else
                                <flux:badge size="sm" color="green">{{ __('pages/admin/users.activeLabel') }}</flux:badge>
                            @endif
                        </flux:table.cell>
                        <flux:table.cell class="whitespace-nowrap">{{ $user->created_at?->timezone('America/Toronto')->isoFormat('ll') }}</flux:table.cell>
                        @if ($canManageUsers)
                            <flux:table.cell>
                                @if ($canManage)
                                    <div class="flex justify-end gap-2">
                                        <flux:button size="sm" icon="key" wire:click="sendSetPasswordLink({{ $user->id }})" data-test="send-link">{{ __('pages/admin/users.sendSetPasswordLinkLabel') }}</flux:button>
                                        @if ($user->isSuspended())
                                            <flux:button size="sm" icon="play-circle" wire:click="toggleSuspension({{ $user->id }})" data-test="reactivate">{{ __('pages/admin/users.reactivateLabel') }}</flux:button>
                                        @else
                                            <flux:button
                                                size="sm"
                                                icon="pause-circle"
                                                wire:click="toggleSuspension({{ $user->id }})"
                                                wire:confirm="{{ __('pages/admin/users.confirmSuspendLabel', ['name' => $user->name]) }}"
                                                data-test="suspend"
                                            >
                                                {{ __('pages/admin/users.suspendLabel') }}
                                            </flux:button>
                                        @endif
                                        <flux:button
                                            size="sm"
                                            variant="danger"
                                            icon="trash"
                                            wire:click="delete({{ $user->id }})"
                                            wire:confirm="{{ __('pages/admin/users.confirmDeleteLabel', ['name' => $user->name]) }}"
                                            data-test="delete-user"
                                        >
                                            {{ __('deleteLabel') }}
                                        </flux:button>
                                    </div>
                                @endif
                            </flux:table.cell>
                        @endif
                    </flux:table.row>
                @endforeach
            </flux:table.rows>
        </flux:table>
    @endif

    {{-- Add User modal; Escape, Cancel or a click outside closes it. --}}
    <div
        x-data
        x-show="$wire.addingUser"
        x-cloak
        x-transition.opacity
        x-on:keydown.escape.window="$wire.addingUser && $wire.cancelAddingUser()"
        x-on:click.self="$wire.cancelAddingUser()"
        class="fixed inset-0 z-50 flex items-center justify-center bg-zinc-900/60 p-4"
    >
        <div
            role="dialog"
            aria-modal="true"
            aria-labelledby="add-user-modal-heading"
            x-trap.noscroll="$wire.addingUser"
            class="max-h-full w-full max-w-lg overflow-y-auto rounded-xl bg-white p-6 shadow-xl dark:bg-zinc-800"
        >
            @if ($addingUser)
                <form wire:submit="createUser" class="flex flex-col gap-6" data-test="add-user-form">
                    <div>
                        <flux:heading size="lg" level="2" id="add-user-modal-heading">{{ __('addUserHeadingLabel') }}</flux:heading>
                        <flux:text class="mt-2">{{ __('pages/admin/users.addUserDescriptionLabel') }}</flux:text>
                    </div>

                    <flux:input wire:model="newUserName" :label="__('nameLabel')" required />
                    <flux:input wire:model="newUserEmail" :label="__('emailLabel')" type="email" required />

                    <flux:select wire:model="newUserRole" :label="__('profileLabel')">
                        @foreach (UserRole::cases() as $role)
                            <flux:select.option :value="$role->value" wire:key="new-role-{{ $role->value }}">{{ $role->label() }}</flux:select.option>
                        @endforeach
                    </flux:select>

                    <flux:select wire:model="newUserLocale" :label="__('languageLabel')">
                        @foreach ($languages as $locale => $languageName)
                            <flux:select.option :value="$locale" wire:key="language-{{ $locale }}">{{ $languageName }}</flux:select.option>
                        @endforeach
                    </flux:select>

                    <div class="flex justify-end gap-2">
                        <flux:button variant="ghost" wire:click="cancelAddingUser">{{ __('cancelLabel') }}</flux:button>
                        <flux:button type="submit" variant="primary" icon="user-plus" data-test="create-user">{{ __('createAccountLabel') }}</flux:button>
                    </div>
                </form>
            @endif
        </div>
    </div>
</section>
