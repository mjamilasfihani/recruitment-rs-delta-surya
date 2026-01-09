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
        <section class="min-vh-100 d-flex align-items-center justify-content-center">
            <div class="container-fluid">
                <div class="row justify-content-center">
                    <div class="col-auto text-center">
                        <div class="spinner-border text-dark" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <p class="mt-3">Preparing Application...</p>
                    </div>
                </div>
            </div>
        </section>
    </div>
</x-layouts.app>

