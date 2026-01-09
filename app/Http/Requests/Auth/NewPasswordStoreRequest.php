<?php

namespace App\Http\Requests\Auth;

use App\Repositories\BaseRepository;
use Illuminate\Contracts\Auth\Authenticatable as AuthenticatableContract;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;

class NewPasswordStoreRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'token' => [
                'required',
                'string',
            ],
            'email' => [
                'required',
                'string',
                'email',
            ],
            'password' => [
                'required',
                'string',
                'confirmed',
                Password::defaults(),
            ],
        ];
    }

    /**
     * Attempt to recover the user's password.
     */
    public function recoverPassword(BaseRepository $users, object $user, string $password): AuthenticatableContract
    {
        $input = ['password' => Hash::make($password), 'remember_token' => Str::random(60)];

        $users->update($user, $input);

        return $user->refresh();
    }
}
