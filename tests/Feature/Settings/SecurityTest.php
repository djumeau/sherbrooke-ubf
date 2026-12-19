<?php

use App\Models\User;
use Illuminate\Contracts\Debug\ExceptionHandler;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Laravel\Fortify\Contracts\TwoFactorAuthenticationProvider;
use Laravel\Fortify\Features;
use Laravel\Passkeys\Exceptions\InvalidPasskeyException;
use Livewire\Livewire;

beforeEach(function () {
    $this->skipUnlessFortifyHas(Features::twoFactorAuthentication());

    Features::twoFactorAuthentication([
        'confirm' => true,
        'confirmPassword' => true,
    ]);
    Features::passkeys([
        'confirmPassword' => true,
    ]);
});

test('security settings page can be rendered', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)
        ->withSession(['auth.password_confirmed_at' => time()])
        ->get(route('security.edit', ['locale' => 'en']));

    $response->assertOk();

    $response->assertSee('Passkeys');
    $response->assertSee('No passkeys yet');
    $response->assertSee('Two-factor authentication');
    $response->assertSee('Enable 2FA');
});

test('security settings page requires password confirmation when enabled', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)
        ->get(route('security.edit'));

    $response->assertRedirect(route('password.confirm'));
});

test('security settings page renders without two factor when feature is disabled', function () {
    config(['fortify.features' => []]);

    $user = User::factory()->create();

    $this->actingAs($user)
        ->withSession(['auth.password_confirmed_at' => time()])
        ->get(route('security.edit', ['locale' => 'en']))
        ->assertOk()
        ->assertSee('Update password')
        ->assertDontSee('Manage your passkeys for passwordless sign-in')
        ->assertDontSee('Add a passkey to sign in without a password')
        ->assertDontSee('Two-factor authentication');
});

test('two factor authentication disabled when confirmation abandoned between requests', function () {
    $user = User::factory()->create();

    $user->forceFill([
        'two_factor_secret' => encrypt('test-secret'),
        'two_factor_recovery_codes' => encrypt(json_encode(['code1', 'code2'])),
        'two_factor_confirmed_at' => null,
    ])->save();

    $this->actingAs($user);

    $component = Livewire::test('pages::settings.security');

    $component->assertSet('twoFactorEnabled', false);

    $this->assertDatabaseHas('users', [
        'id' => $user->id,
        'two_factor_secret' => null,
        'two_factor_recovery_codes' => null,
    ]);
});

test('two factor setup does not reveal the secret when already enabled', function () {
    $user = User::factory()->create();

    $user->forceFill([
        'two_factor_secret' => encrypt('test-secret'),
        'two_factor_recovery_codes' => encrypt(json_encode(['code1', 'code2'])),
        'two_factor_confirmed_at' => now(),
    ])->save();

    $this->actingAs($user);

    Livewire::test('pages::settings.two-factor-setup-modal', ['requiresConfirmation' => true])
        ->call('startTwoFactorSetup')
        ->assertDispatched('two-factor-enabled')
        ->assertSet('manualSetupKey', '')
        ->assertSet('qrCodeSvg', '');

    expect(decrypt($user->refresh()->two_factor_secret))->toBe('test-secret');
});

test('recovery codes are only loaded when requested', function () {
    $user = User::factory()->create();

    $user->forceFill([
        'two_factor_secret' => encrypt('test-secret'),
        'two_factor_recovery_codes' => encrypt(json_encode(['code1', 'code2'])),
        'two_factor_confirmed_at' => now(),
    ])->save();

    $this->actingAs($user);

    Livewire::test('pages::settings.two-factor.recovery-codes')
        ->assertSet('recoveryCodes', [])
        ->call('viewRecoveryCodes')
        ->assertSet('recoveryCodes', ['code1', 'code2']);
});

test('password can be updated', function () {
    $user = User::factory()->create([
        'password' => Hash::make('password'),
    ]);

    $this->actingAs($user);

    $response = Livewire::test('pages::settings.security')
        ->set('current_password', 'password')
        ->set('password', 'new-password')
        ->set('password_confirmation', 'new-password')
        ->call('updatePassword');

    $response->assertHasNoErrors();

    expect(Hash::check('new-password', $user->refresh()->password))->toBeTrue();
});

test('correct password must be provided to update password', function () {
    $user = User::factory()->create([
        'password' => Hash::make('password'),
    ]);

    $this->actingAs($user);

    $response = Livewire::test('pages::settings.security')
        ->set('current_password', 'wrong-password')
        ->set('password', 'new-password')
        ->set('password_confirmation', 'new-password')
        ->call('updatePassword');

    $response->assertHasErrors(['current_password']);
});

test('a wrong code when confirming two factor setup is reported in the page language', function () {
    $user = User::factory()->create();
    $user->forceFill([
        'two_factor_secret' => encrypt(app(TwoFactorAuthenticationProvider::class)->generateSecretKey()),
        'two_factor_recovery_codes' => encrypt(json_encode(['code1'])),
    ])->save();

    app()->setLocale('fr_CA');
    $this->actingAs($user);

    Livewire::test('pages::settings.two-factor-setup-modal', ['requiresConfirmation' => true])
        ->set('code', '000000')
        ->call('confirmTwoFactor')
        ->assertHasErrors(['code' => __('authenticationCodeInvalidLabel', locale: 'fr_CA')]);

    expect($user->refresh()->two_factor_confirmed_at)->toBeNull();
});

// The passkeys package looks these messages up by their English text; App\Support\PasskeyMessages swaps them for short keys.
test('passkey errors are reported in the page language', function (string $packageFile, string $packageMessage, string $key, string $exceptionClass) {
    expect(file_get_contents(base_path("vendor/laravel/passkeys/src/{$packageFile}")))
        ->toContain("__('{$packageMessage}')");

    app()->setLocale('fr_CA');
    $request = Request::create('/fr/user/passkeys', 'POST', server: ['HTTP_ACCEPT' => 'application/json']);

    $response = app(ExceptionHandler::class)->render($request, $exceptionClass::withMessages(['credential' => __($packageMessage)]));

    expect($response->getStatusCode())->toBe(422)
        ->and(json_decode($response->getContent(), true)['errors']['credential'][0])->toBe(__($key, locale: 'fr_CA'));
})->with([
    'registration failed' => ['Actions/StorePasskey.php', 'Unable to register passkey. Please try again.', 'unableRegisterPasskeyLabel', InvalidPasskeyException::class],
    'verification failed' => ['Actions/VerifyPasskey.php', 'Unable to verify passkey. Please try again.', 'unableVerifyPasskeyLabel', InvalidPasskeyException::class],
    'registration session expired' => ['Http/Requests/PasskeyRegistrationRequest.php', 'Passkey registration session expired. Please try again.', 'passkeyRegistrationExpiredLabel', ValidationException::class],
    'verification session expired' => ['Http/Requests/PasskeyVerificationRequest.php', 'Passkey verification session expired. Please try again.', 'passkeyVerificationExpiredLabel', ValidationException::class],
    'passkey not recognized' => ['Actions/VerifyPasskey.php', 'Passkey not recognized. It may have been removed from your account.', 'passkeyNotRecognizedLabel', InvalidPasskeyException::class],
    'passkey already registered' => ['Actions/StorePasskey.php', 'Unable to register this passkey.', 'unableRegisterThisPasskeyLabel', InvalidPasskeyException::class],
    'account cannot sign in' => ['Http/Controllers/PasskeyLoginController.php', 'Unable to sign in with this account.', 'unableSignInAccountLabel', InvalidPasskeyException::class],
    'invalid credential format' => ['Http/Requests/PasskeyRegistrationRequest.php', 'Invalid credential format.', 'invalidCredentialFormatLabel', ValidationException::class],
]);
