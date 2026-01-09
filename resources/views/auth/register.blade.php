<x-layouts.guest>
    <x-slot:title>
        {{ __('Register') }} | {{ app_name() }}
    </x-slot>

    <x-slot:description>
        {{ app_information() }}
    </x-slot>

    <div>
        <div class="card card-body bg-white">
            <h3 class="mt-2 mb-4 text-center">
                {{ __('Register') }}
            </h3>
            <form action="{{ route('register') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <x-inputs.label class="required" for="name" :value="__('Full Name')" />
                    <x-inputs.text class="mb-1" id="name" name="name" type="text" :value="old('name')" placeholder="i.e: John Doe" :has-error="$errors->has('name')" />
                    <x-inputs.error class="list-unstyled" :messages="$errors->first('name')" />
                </div>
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
                            <input class="form-check-input" name="agreement" type="checkbox" required />
                            <span class="form-check-label">{{ __('I agree to the') }} <a href="#">{{ __('Terms') }}</a>.</span>
                        </label>
                    </div>
                </div>
                <div class="mt-4">
                    <x-button class="btn-primary" type="submit">
                        {{ __('Register') }}
                    </x-button>
                </div>
            </form>
        </div>
        <div class="mt-3 text-center text-secondary">
            <span>{{ __('Already registered?') }} <a href="{{ route('login') }}">{{ __('Login') }}</a></span>
        </div>
    </div>
</x-layouts.guest>

