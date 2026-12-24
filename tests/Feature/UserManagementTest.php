<?php

use App\Enums\UserRole;
use App\Mail\AccountCreated;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use Livewire\Livewire;

/*
 * The Users page (/fr/users, /en/users): Leaders and Admins see the accounts, only Admins manage them, and a
 * suspended account cannot sign in. See docs/features/08-admin-dashboard.md.
 */

test('leaders and admins can open the users page, and guests and members cannot', function (string $role, bool $allowed) {
    $this->actingAs(User::factory()->state(['role' => $role])->create());

    $response = $this->get('/en/users');

    $allowed ? $response->assertOk()->assertSee('Users') : $response->assertForbidden();
})->with([
    'guest' => ['guest', false],
    'member' => ['member', false],
    'leader' => ['leader', true],
    'admin' => ['admin', true],
]);

test('the sidebar links to the users page only for leaders and admins', function (string $role, bool $shown) {
    $this->actingAs(User::factory()->state(['role' => $role])->create());

    $response = $this->get('/en/dashboard');

    $response->assertOk();
    $shown ? $response->assertSee('href="'.url('/en/users').'"', false) : $response->assertDontSee('href="'.url('/en/users').'"', false);
})->with([
    'member' => ['member', false],
    'leader' => ['leader', true],
    'admin' => ['admin', true],
]);

test('the list shows every account with its profile and status, and can be searched by name or email', function () {
    $this->actingAs(User::factory()->admin()->create(['name' => 'Ada Admin']));
    User::factory()->create(['name' => 'Ben Guest', 'email' => 'ben@example.com']);
    User::factory()->suspended()->state(['role' => 'member'])->create(['name' => 'Cleo Member', 'email' => 'cleo@example.com']);
    app()->setLocale('en_CA');

    $component = Livewire::test('pages::admin.users');

    $component->assertSeeInOrder(['Ada Admin', 'Ben Guest', 'Cleo Member'])
        ->assertSeeInOrder(['Cleo Member', 'cleo@example.com', 'Suspended'])
        ->set('search', 'CLEO@')
        ->assertSee('Cleo Member')
        ->assertDontSee('Ben Guest');
});

test('leaders see the list without any of the admin controls', function () {
    $this->actingAs(User::factory()->state(['role' => 'leader'])->create());
    User::factory()->create(['name' => 'Ben Guest']);

    $component = Livewire::test('pages::admin.users');

    $component->assertSee('Ben Guest')
        ->assertDontSeeHtml('data-test="add-user"')
        ->assertDontSeeHtml('data-test="change-role"')
        ->assertDontSeeHtml('data-test="suspend"')
        ->assertDontSeeHtml('data-test="delete-user"')
        ->assertDontSeeHtml('data-test="send-link"');
});

test('leaders cannot use the admin actions, even by calling them directly', function (string $method, array $arguments) {
    Mail::fake();
    $this->actingAs(User::factory()->state(['role' => 'leader'])->create());
    $other = User::factory()->create();

    Livewire::test('pages::admin.users')
        ->call($method, ...array_map(fn ($argument) => $argument === 'other' ? $other->id : $argument, $arguments))
        ->assertForbidden();

    expect($other->fresh())->not->toBeNull()
        ->role->toBe(UserRole::Guest)
        ->isSuspended()->toBeFalse();
    Mail::assertNothingSent();
})->with([
    'change profile' => ['changeRole', ['other', 'admin']],
    'suspend' => ['toggleSuspension', ['other']],
    'delete' => ['delete', ['other']],
    'send link' => ['sendSetPasswordLink', ['other']],
    'add user' => ['startAddingUser', []],
]);

test('an admin changes an account\'s profile', function () {
    $this->actingAs(User::factory()->admin()->create());
    $other = User::factory()->create();

    Livewire::test('pages::admin.users')->call('changeRole', $other->id, 'leader');

    expect($other->fresh()->role)->toBe(UserRole::Leader);
});

test('an admin suspends and reactivates an account', function () {
    $this->actingAs(User::factory()->admin()->create());
    $other = User::factory()->create();

    $component = Livewire::test('pages::admin.users')->call('toggleSuspension', $other->id);

    expect($other->fresh()->isSuspended())->toBeTrue();
    $component->call('toggleSuspension', $other->id);
    expect($other->fresh()->isSuspended())->toBeFalse();
});

test('an admin deletes an account', function () {
    $this->actingAs(User::factory()->admin()->create());
    $other = User::factory()->create();

    Livewire::test('pages::admin.users')->call('delete', $other->id);

    $this->assertModelMissing($other);
});

test('an admin cannot change, suspend or delete their own account here, so the site keeps an admin', function (string $method, array $arguments) {
    $admin = User::factory()->admin()->create();
    $this->actingAs($admin);

    Livewire::test('pages::admin.users')
        ->assertDontSeeHtml('wire:click="delete('.$admin->id.')"')
        ->call($method, $admin->id, ...$arguments)
        ->assertForbidden();

    expect($admin->fresh())->not->toBeNull()
        ->isAdmin()->toBeTrue()
        ->isSuspended()->toBeFalse();
})->with([
    'change profile' => ['changeRole', ['guest']],
    'suspend' => ['toggleSuspension', []],
    'delete' => ['delete', []],
]);

test('an admin adds an account directly, and the new user is emailed a set-password link', function () {
    Mail::fake();
    $this->actingAs(User::factory()->admin()->create());
    app()->setLocale('en_CA');

    Livewire::test('pages::admin.users')
        ->call('startAddingUser')
        ->set('newUserName', 'Jane Doe')
        ->set('newUserEmail', ' Jane@Example.com ')
        ->set('newUserRole', 'leader')
        ->call('createUser')
        ->assertHasNoErrors()
        ->assertSet('addingUser', false);

    $user = User::where('email', 'jane@example.com')->sole();
    expect($user)
        ->name->toBe('Jane Doe')
        ->role->toBe(UserRole::Leader)
        ->locale->toBe('en_CA')
        ->hasVerifiedEmail()->toBeTrue();
    Mail::assertSent(AccountCreated::class, fn (AccountCreated $mail): bool => $mail->hasTo('jane@example.com')
        && str_starts_with($mail->setPasswordUrls['fr_CA'], url('/fr/reset-password/'))
        && str_starts_with($mail->setPasswordUrls['en_CA'], url('/en/reset-password/')));
});

test('an account added directly must have a valid, unused email address', function () {
    Mail::fake();
    $this->actingAs(User::factory()->admin()->create());
    User::factory()->create(['email' => 'taken@example.com']);

    Livewire::test('pages::admin.users')
        ->call('startAddingUser')
        ->set('newUserName', 'Jane Doe')
        ->set('newUserEmail', 'Taken@example.com')
        ->call('createUser')
        ->assertHasErrors(['newUserEmail' => 'unique']);

    expect(User::count())->toBe(2);
    Mail::assertNothingSent();
});

test('an admin sends a new set-password link, in French then English', function () {
    Mail::fake();
    $this->actingAs(User::factory()->admin()->create());
    $other = User::factory()->create(['locale' => 'en_CA']);

    Livewire::test('pages::admin.users')->call('sendSetPasswordLink', $other->id);

    Mail::assertSent(AccountCreated::class, function (AccountCreated $mail) use ($other): bool {
        $mail->assertHasSubject('Votre compte CBU Sherbrooke / Your Sherbrooke UBF account')
            ->assertSeeInOrderInHtml(['/fr/reset-password/', 'Choisir mon mot de passe', '/en/reset-password/', 'Choose my password']);

        return $mail->hasTo($other->email);
    });
});

test('a suspended account is signed out at its next request and sent to the sign-in page with a message', function () {
    $user = User::factory()->suspended()->create();
    $this->actingAs($user);

    $response = $this->get('/fr/dashboard');

    $response->assertRedirect(route('login', ['locale' => 'fr']))
        ->assertSessionHasErrors(['email' => __('accountSuspendedLabel', locale: 'fr_CA')]);
    $this->assertGuest();
});

test('a suspended account cannot sign in with its password', function () {
    $user = User::factory()->suspended()->create(['email' => 'jane@example.com']);

    $this->post('/fr/login', ['email' => 'jane@example.com', 'password' => 'password']);
    $this->get('/fr/dashboard');

    $this->assertGuest();
});

test('a reactivated account can sign in again', function () {
    $user = User::factory()->create(['email' => 'jane@example.com']);

    $this->post('/fr/login', ['email' => 'jane@example.com', 'password' => 'password']);

    $this->get('/fr/dashboard')->assertOk();
    $this->assertAuthenticatedAs($user);
});
