<x-layouts.guest>
    <x-slot:title>
        {{ __('Index') }} | {{ app_name() }}
    </x-slot>

    <x-slot:description>
        {{ app_information() }}
    </x-slot>

    <div>
        <div class="card card-body bg-white">
            <h3 class="mt-2 mb-4 text-center">
                {{ __('Login') }}
            </h3>
            <form action="{{ route('login') }}" method="POST">
                @csrf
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
                <div class="row">
                    <div class="col">
                        <label class="form-check">
                            <input class="form-check-input" name="remember" type="checkbox" />
                            <span class="form-check-label">{{ __('Remember me') }}</span>
                        </label>
                    </div>
                    @if (Route::has('password.request'))
                        <div class="col-auto">
                            <a href="{{ route('password.request') }}">{{ __('Forgot your password?') }}</a>
                        </div>
                    @endif
                </div>
                <div class="mt-4">
                    <x-button class="btn-primary" type="submit">
                        {{ __('Login') }}
                    </x-button>
                </div>
            </form>
        </div>
        @if (Route::has('register'))
            <div class="mt-3 text-center text-secondary">
                <span>{{ __('Don\'t have an account?') }} <a href="{{ route('register') }}">{{ __('Register') }}</a></span>
            </div>
        @endif
    </div>
</x-layouts.guest>

