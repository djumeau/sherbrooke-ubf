<?php

namespace App\Http\Responses;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Laravel\Fortify\Contracts\FailedTwoFactorLoginResponse as FailedTwoFactorLoginResponseContract;

/**
 * Fortify's answer when the code typed on the two-factor sign-in page is wrong, bound in
 * App\Providers\FortifyServiceProvider. Same as Fortify's own, but its messages use the site's keys
 * (recoveryCodeInvalid, authenticationCodeInvalid) instead of Fortify's English text.
 */
class FailedTwoFactorLoginResponse implements FailedTwoFactorLoginResponseContract
{
    /**
     * @param  Request  $request
     *
     * @throws ValidationException
     */
    public function toResponse($request): RedirectResponse
    {
        [$field, $message] = $request->filled('recovery_code')
            ? ['recovery_code', __('recoveryCodeInvalidLabel')]
            : ['code', __('authenticationCodeInvalidLabel')];

        if ($request->wantsJson()) {
            throw ValidationException::withMessages([
                $field => [$message],
            ]);
        }

        return redirect()->route('two-factor.login')->withErrors([$field => $message]);
    }
}
