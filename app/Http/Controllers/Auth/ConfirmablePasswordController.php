<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\ConfirmablePasswordStoreRequest;
use Illuminate\Contracts\View\View as ViewContract;
use Symfony\Component\HttpFoundation\RedirectResponse;

class ConfirmablePasswordController extends Controller
{
    /**
     * Show the confirm password view.
     */
    public function show(): ViewContract
    {
        return $this->render('auth.confirm-password');
    }

    /**
     * Confirm the user's password.
     */
    public function store(ConfirmablePasswordStoreRequest $request): RedirectResponse
    {
        $request->confirmPassword();

        $request->session()->put('auth.password_confirmed_at', time());

        return redirect()->intended(home_path());
    }
}
