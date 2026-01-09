<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View as ViewContract;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\RedirectResponse;

class EmailVerificationPromptController extends Controller
{
    /**
     * Display the email verification prompt.
     */
    public function __invoke(Request $request): ViewContract|RedirectResponse
    {
        if (! $request
            ->user()
            ->hasVerifiedEmail()
        ) {
            return $this->render('auth.verify-email');
        }

        return redirect()->intended(home_path());
    }
}
