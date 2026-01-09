<x-layouts.guest>
    <x-slot:title>
        {{ __('Verify Email') }} | {{ app_name() }}
    </x-slot>

    <x-slot:description>
        {{ app_information() }}
    </x-slot>

    <div>
        <div class="card card-body bg-white">
            <h3 class="mt-2 mb-4 text-center">
                {{ __('Verify Email') }}
            </h3>
            <p class="mb-4 text-secondary">
                {{ __('Thanks for signing up! Before getting started, could you verify your email address by clicking on the link we just emailed to you? If you didn\'t receive the email, we will gladly send you another.') }}
            </p>
            <form action="{{ route('verification.send') }}" method="POST">
                @csrf
                <div class="mt-4">
                    <x-button class="btn-primary" type="submit">
                        {{ __('Resend Verification Email') }}
                    </x-button>
                </div>
            </form>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <div class="mt-3">
                    <x-button class="btn-outline-secondary" type="submit">
                        <i class="bi bi-box-arrow-right me-1"></i> {{ __('Logout') }}
                    </x-button>
                </div>
            </form>
        </div>
    </div>
</x-layouts.guest>

