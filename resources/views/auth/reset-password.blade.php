<x-layouts.guest>
    <x-slot:title>
        {{ __('Reset Password') }} | {{ app_name() }}
    </x-slot>

    <x-slot:description>
        {{ app_information() }}
    </x-slot>

    <div>
        <div class="card card-body bg-white">
            <h3 class="mt-2 mb-4 text-center">
                {{ __('Reset Password') }}
            </h3>
            <form action="{{ route('password.store') }}" method="POST">
                @csrf
                <input name="token" type="hidden" value="{{ $request->route('token') }}">
                <div class="mb-3">
                    <x-inputs.label class="required" for="email" :value="__('Email')" />
                    <x-inputs.text class="mb-1" id="email" name="email" type="email" :value="old('email')" placeholder="i.e: john@example.com" :has-error="$errors->has('email')" />
                    <x-inputs.error class="list-unstyled" :messages="$errors->first('email')" />
                </div>
                <div class="mb-3">
                    <x-inputs.label class="required" for="password" :value="__('Password')" />
                    <x-inputs.text class="mb-1" id="password" name="password" type="password" placeholder="********" :has-error="$errors->has('password')" />
                    <x-inputs.error class="list-unstyled" :messages="$errors->first('password')" />
                </div>
                <div class="mb-3">
                    <x-inputs.label class="required" for="password_confirmation" :value="__('Confirm Password')" />
                    <x-inputs.text class="mb-1" id="password_confirmation" name="password_confirmation" type="password" placeholder="********" :has-error="$errors->has('password_confirmation')" />
                    <x-inputs.error class="list-unstyled" :messages="$errors->first('password_confirmation')" />
                </div>
                <div class="mt-4">
                    <x-button class="btn-primary" type="submit">
                        {{ __('Reset Password') }}
                    </x-button>
                </div>
            </form>
        </div>
        <div class="mt-3 text-center text-secondary">
            <span><a href="{{ route('login') }}"><i class="bi bi-arrow-left me-1"></i> {{ __('Back to :page page', ['page' => __('Login')]) }}</a></span>
        </div>
    </div>
</x-layouts.guest>

