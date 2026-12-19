<?php

namespace App\Support;

use Illuminate\Validation\ValidationException;

/**
 * The passkeys package looks up its error messages by their English text. Those keys are
 * not in the language files, so the English text comes back unchanged; this swaps it for
 * the site's short key, translated into the page language.
 */
class PasskeyMessages
{
    /**
     * Package English text => translation key.
     *
     * @var array<string, string>
     */
    public const KEYS = [
        'Unable to register passkey. Please try again.' => 'unableRegisterPasskeyLabel',
        'Unable to verify passkey. Please try again.' => 'unableVerifyPasskeyLabel',
        'Passkey registration session expired. Please try again.' => 'passkeyRegistrationExpiredLabel',
        'Passkey verification session expired. Please try again.' => 'passkeyVerificationExpiredLabel',
        'Passkey not recognized. It may have been removed from your account.' => 'passkeyNotRecognizedLabel',
        'Unable to register this passkey.' => 'unableRegisterThisPasskeyLabel',
        'Unable to sign in with this account.' => 'unableSignInAccountLabel',
        'Invalid credential format.' => 'invalidCredentialFormatLabel',
    ];

    /**
     * Return the exception with its passkey message translated, or unchanged if it carries none.
     */
    public static function translate(ValidationException $exception): ValidationException
    {
        $key = self::KEYS[$exception->errors()['credential'][0] ?? ''] ?? null;

        return $key === null ? $exception : $exception::withMessages(['credential' => __($key)]);
    }
}
