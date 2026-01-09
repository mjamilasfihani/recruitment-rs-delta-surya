<x-layouts.guest>
    <x-slot:title>
        {{ __('Forgot Password') }} | {{ app_name() }}
    </x-slot>

    <x-slot:description>
        {{ app_information() }}
    </x-slot>

    <div>
        <div class="card card-body bg-white">
            <h3 class="mt-2 mb-4 text-center">
                {{ __('Forgot Password') }}
            </h3>
            <p class="mb-4 text-secondary">
                {{ __('Forgot your password? No problem. Just let us know your email address and we will email you a password reset link that will allow you to choose a new one.') }}
            </p>
            <form action="{{ route('password.email') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <x-inputs.label class="required" for="email" :value="__('Email')" />
                    <x-inputs.text class="mb-1" id="email" name="email" type="email" :value="old('email')" placeholder="i.e: john@example.com" :has-error="$errors->has('email')" />
                    <x-inputs.error class="list-unstyled" :messages="$errors->first('email')" />
                </div>
                <div class="mt-4">
                    <x-button class="btn-primary" type="submit">
                        {{ __('Email Password Reset Link') }}
                    </x-button>
                </div>
            </form>
        </div>
        <div class="mt-3 text-center text-secondary">
            <span><a href="{{ route('login') }}"><i class="bi bi-arrow-left me-1"></i> {{ __('Back to :page page', ['page' => __('Login')]) }}</a></span>
        </div>
    </div>
</x-layouts.guest>

