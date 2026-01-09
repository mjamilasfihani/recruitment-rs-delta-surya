<?php

namespace App\Http\Controllers;

use App\Http\Requests\Profile\ProfileDestroyRequest;
use App\Http\Requests\Profile\ProfileUpdateRequest;
use App\Repositories\UserRepository;
use Illuminate\Contracts\View\View as ViewContract;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\RedirectResponse;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(): ViewContract
    {
        return $this->render('profile.edit');
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request, UserRepository $users): RedirectResponse
    {
        $options = fn (Model $model) => $model->isDirty('email') ? ['email_verified_at' => null] : [];

        $users->update($request->user(), $request->validated(), $options);

        return redirect()->route('profile.edit')->with(['message' => __('Saved.')]);
    }

    /**
     * Delete the user's account.
     */
    public function destroy(ProfileDestroyRequest $request): RedirectResponse
    {
        $request->validated();

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('index');
    }
}
