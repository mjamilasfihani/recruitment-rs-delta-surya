<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\PasswordResetLinkStoreRequest;
use Illuminate\Contracts\View\View as ViewContract;
use Illuminate\Support\Facades\Password;
use Symfony\Component\HttpFoundation\RedirectResponse;

class PasswordResetLinkController extends Controller
{
    /**
     * Display the password reset link request view.
     */
    public function create(): ViewContract
    {
        return $this->render('auth.forgot-password');
    }

    /**
     * Handle an incoming password reset link request.
     */
    public function store(PasswordResetLinkStoreRequest $request): RedirectResponse
    {
        $status = Password::sendResetLink($input = $request->validated());

        if ($status === Password::RESET_LINK_SENT) {
            return back()->with(['message' => __($status)]);
        }

        return back()->withInput($input)->withErrors(['email' => __($status)]);
    }
}
