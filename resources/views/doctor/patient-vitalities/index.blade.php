<x-layouts.app>
    <x-slot:title>
        {{ __('Loading...') }} | {{ app_name() }}
    </x-slot>

    <x-slot:description>
        {{ app_information() }}
    </x-slot>

    @push('before-styles')
        <meta http-equiv="refresh" content="1; url={{ $patient->vitality()->exists() ? route('doctor.patients.vitalities.show', [$patient, $patient->vitality]) : route('doctor.patients.vitalities.create', [$patient]) }}">
    @endpush

    <div>
        <section class="min-vh-100 d-flex align-items-center justify-content-center">
            <div class="container-fluid">
                <div class="row justify-content-center">
                    <div class="col-auto text-center">
                        <div class="spinner-border text-dark" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <p class="mt-3">Please Wait...</p>
                    </div>
                </div>
            </div>
        </section>
    </div>
</x-layouts.app>
