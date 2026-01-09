<x-layouts.sidenav>
    <x-slot:title>
        {{ __('Dashboard') }} | {{ app_name() }}
    </x-slot>

    <x-slot:description>
        {{ app_information() }}
    </x-slot>

    <x-slot:breadcrumb>
        <ol class="my-0 breadcrumb">
            <li class="breadcrumb-item">
                <a href="{{ route('dashboard') }}">{{ __('Home') }}</a>
            </li>
            <li class="breadcrumb-item active">
                <span>{{ __('Dashboard') }}</span>
            </li>
        </ol>
    </x-slot>

    <div>
        <div class="row g-3">
            <div class="col-lg-6">
                <div class="card card-body bg-white">
                    <h4>{{ __('Hello!') }} {{ $logged_in_user->name }},</h4>
                    <p class="mb-0 text-muted">{{ __('You\'re logged in!') }}</p>
                </div>
            </div>
        </div>
    </div>
</x-layouts.sidenav>

