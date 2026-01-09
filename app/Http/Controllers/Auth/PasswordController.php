<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\PasswordUpdateRequest;
use App\Repositories\UserRepository;
use Illuminate\Support\Facades\Hash;
use Symfony\Component\HttpFoundation\RedirectResponse;

class PasswordController extends Controller
{
    /**
     * Update the user's password.
     */
    public function update(PasswordUpdateRequest $request, UserRepository $users): RedirectResponse
    {
        $input = $request->validated();

        $users->update($request->user(), ['password' => Hash::make($input['password'])]);

        return back()->with(['message' => __('Saved.')]);
    }
}
