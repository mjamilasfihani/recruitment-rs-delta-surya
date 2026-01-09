<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisteredUserStoreRequest;
use App\Repositories\UserRepository;
use Illuminate\Auth\Events\Registered;
use Illuminate\Contracts\View\View as ViewContract;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\RedirectResponse;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): ViewContract
    {
        return $this->render('auth.register');
    }

    /**
     * Handle an incoming registration request.
     */
    public function store(RegisteredUserStoreRequest $request, UserRepository $users): RedirectResponse
    {
        $user = $users->store($request->validated());

        event(new Registered($user));

        Auth::login($user);

        return redirect()->to(home_path());
    }
}
