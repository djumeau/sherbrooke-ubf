<?php

namespace App\Http\Responses;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Laravel\Fortify\Contracts\FailedPasswordConfirmationResponse as FailedPasswordConfirmationResponseContract;

/**
 * Fortify's answer when the password typed on the confirm-password page is wrong, bound in
 * App\Providers\FortifyServiceProvider. Same as Fortify's own, but its message uses the site's key
 * (passwordIncorrect) instead of Fortify's English text.
 */
class FailedPasswordConfirmationResponse implements FailedPasswordConfirmationResponseContract
{
    /**
     * @param  Request  $request
     *
     * @throws ValidationException
     */
    public function toResponse($request): RedirectResponse
    {
        $message = __('passwordIncorrectLabel');

        if ($request->wantsJson()) {
            throw ValidationException::withMessages([
                'password' => [$message],
            ]);
        }

        return back()->withErrors(['password' => $message]);
    }
}
