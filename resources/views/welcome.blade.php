<x-layouts.app>
    <x-slot:title>
        {{ __('Index') }} | {{ app_name() }}
    </x-slot>

    <x-slot:description>
        {{ app_information() }}
    </x-slot>

    @push('before-styles')
        <meta http-equiv="refresh" content="2; url={{ Auth::check() ? route('dashboard') : route('login') }}">
    @endpush

    <div>
        <div class="d-flex justify-content-center align-items-center vh-100">
            <div class="row g-3 text-center">
                <div>
                    <div class="spinner-border text-dark" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </div>
                <div>
                    <p>Preparing Application...</p>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>

