<x-layouts.guest>
    <x-slot:title>
        {{ __('Confirm Password') }} | {{ app_name() }}
    </x-slot>

    <x-slot:description>
        {{ app_information() }}
    </x-slot>

    <div>
        <div class="card card-body bg-white">
            <h3 class="mt-2 mb-4 text-center">
                {{ __('Confirm Password') }}
            </h3>
            <p class="mb-4 text-secondary">
                {{ __('This is a secure area of the application. Please confirm your password before continuing.') }}
            </p>
            <form action="{{ route('password.confirm') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <x-inputs.label class="required" for="password" :value="__('Password')" />
                    <x-inputs.text class="mb-1" id="password" name="password" type="password" placeholder="********" :has-error="$errors->has('password')" />
                    <x-inputs.error class="list-unstyled" :messages="$errors->first('password')" />
                </div>
                <div class="mt-4">
                    <x-button class="btn-primary" type="submit">
                        {{ __('Confirm') }}
                    </x-button>
                </div>
            </form>
        </div>
        <div class="mt-3 text-center text-secondary">
            <span><a href="{{ home_path() }}"><i class="bi bi-arrow-left me-1"></i> {{ __('Back to :page page', ['page' => __('Dashboard')]) }}</a></span>
        </div>
    </div>
</x-layouts.guest>

