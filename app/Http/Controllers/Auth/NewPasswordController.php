<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\NewPasswordStoreRequest;
use App\Repositories\UserRepository;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Contracts\Auth\CanResetPassword;
use Illuminate\Contracts\View\View as ViewContract;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Symfony\Component\HttpFoundation\RedirectResponse;

class NewPasswordController extends Controller
{
    /**
     * Display the password reset view.
     */
    public function create(Request $request): ViewContract
    {
        return $this->render('auth.reset-password', ['request' => $request]);
    }

    /**
     * Handle an incoming new password request.
     */
    public function store(NewPasswordStoreRequest $request): RedirectResponse
    {
        $status = Password::reset($request->validated(), fn (CanResetPassword $user, string $password) => event(
            new PasswordReset($request->recoverPassword(app(UserRepository::class), $user, $password))
        ));

        if ($status === Password::PASSWORD_RESET) {
            return redirect()->route('login')->with(['message' => __($status)]);
        }

        return back()->withInput($request->only('email'))->withErrors(['email' => __($status)]);
    }
}
