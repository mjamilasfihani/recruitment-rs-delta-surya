<x-layouts.sidenav>
    <x-slot:title>
        {{ __('Patient') }} / {{ __('List of :data', ['data' => __('Recipes')]) }} | {{ app_name() }}
    </x-slot>

    <x-slot:description>
        {{ app_information() }}
    </x-slot>

    <x-slot:breadcrumb>
        <ol class="my-0 breadcrumb">
            <li class="breadcrumb-item">
                <a href="{{ route('dashboard') }}">{{ __('Home') }}</a>
            </li>
            <li class="breadcrumb-item">
                <a href="{{ route('doctor.patients.show', [$patient]) }}">{{ __('Patient') }}</a>
            </li>
            <li class="breadcrumb-item active">
                <span>{{ __('List of :data', ['data' => __('Recipes')]) }}</span>
            </li>
        </ol>
    </x-slot>

    <div>
        <div class="row g-3">
            <div>
                <h3 class="mb-0">
                    {{ __('Patient Recipes') }}
                </h3>
                <p class="mb-0 text-muted">
                    {{ __('Preview :data', ['data' => Str::lower(__('Details of :item', ['item' => __('Recipe')]))]) }}.
                </p>
            </div>
            <div>
                <a class="icon-link" href="{{ route('doctor.patients.show', [$patient]) }}">
                    <i class="bi bi-arrow-left"></i> {{ __('Back to :page page', ['page' => __('Patient')]) }}
                </a>
            </div>
            @if ($patient->recipe->wasPending())
                <div>
                    @livewire('search-medicines', ['patient' => $patient], key($patient->id))
                </div>
            @endif
            <div>
                <div @class([
                    'card card-body bg-white',
                    'p-0' => $patient->recipe->medicines()->exists(),
                ])>
                    <ul class="list-group list-group-flush">
                        @forelse ($patient->recipe->medicines as $medicine)
                            <li class="list-group-item bg-white">
                                @if ($patient->recipe->wasPending())
                                    <form action="{{ route('doctor.patients.recipes.destroy', [$patient, $medicine]) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <div class="my-auto">
                                            {{ $medicine->data['name'] }}
                                            <button class="ms-1 btn btn-outline-danger btn-sm" type="submit" style="--cui-btn-padding-y: .25rem; --cui-btn-padding-x: .5rem; --cui-btn-font-size: .75rem;">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </div>
                                    </form>
                                @else
                                    {{ $medicine->data['name'] }}
                                @endif
                            </li>
                        @empty
                            <i>{{ __('Sorry we can\'t find any data, to get rid of this message, make at least 1 entry.') }}</i>
                        @endforelse
                    </ul>
                </div>
            </div>
            @if ($patient->recipe->wasPending() && $patient->recipe->medicines()->exists())
                <div class="col-auto">
                    <form action="{{ route('doctor.patients.recipes.confirm', [$patient]) }}" method="POST">
                        @csrf
                        <x-button class="btn-sm btn-primary" type="submit">
                            <i class="me-1 bi bi-upload"></i> {{ __('Finish & Send to Pharmacist') }}
                        </x-button>
                    </form>
                </div>
            @endif
        </div>
    </div>
</x-layouts.sidenav>

