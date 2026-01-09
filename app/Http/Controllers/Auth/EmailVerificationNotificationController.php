<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\RedirectResponse;

class EmailVerificationNotificationController extends Controller
{
    /**
     * Send a new email verification notification.
     */
    public function store(Request $request): RedirectResponse
    {
        if (($user = $request
            ->user())
            ->hasVerifiedEmail()
        ) {
            return redirect()->intended(home_path());
        }

        $user->sendEmailVerificationNotification();

        return back()->with(['message' => __('A new verification link has been sent to the email address you provided during registration.')]);
    }
}
