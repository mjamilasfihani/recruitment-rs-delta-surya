<x-layouts.sidenav>
    <x-slot:title>
        {{ __('Medical Records') }} / {{ __('Preview :data', ['data' => 'Data']) }} | {{ app_name() }}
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
                <a href="{{ route('doctor.patients.index') }}">{{ __('Medical Records') }}</a>
            </li>
            <li class="breadcrumb-item active">
                <span>{{ __('Preview :data', ['data' => 'Data']) }}</span>
            </li>
        </ol>
    </x-slot>

    <div>
        <div class="row g-3">
            <div>
                <h3 class="mb-0">
                    {{ __('Medical Records') }}
                </h3>
                <p class="mb-0 text-muted">
                    {{ __('Preview :data data', ['data' => Str::lower(__('Patient'))]) }}.
                </p>
            </div>
            <div>
                <a class="icon-link" href="{{ route('doctor.patients.index') }}">
                    <i class="bi bi-arrow-left"></i> {{ __('Back to all :data page', ['data' => __('Patients')]) }}
                </a>
            </div>
            <div>
                <div class="table-responsive border rounded text-wrap">
                    <table class="table m-0" style="--cui-table-bg: white">
                        <tbody>
                            <tr>
                                <th scope="row">{{ __('Checkup Date') }}</th>
                                <td>:</td>
                                <td>{{ $patient->checkup_date->translatedFormat('d F Y') }}</td>
                            </tr>
                            <tr>
                                <th scope="row">{{ __('Full Name') }}</th>
                                <td>:</td>
                                <td><b>{{ $patient->name->full() }}</b></td>
                            </tr>
                            <tr>
                                <th scope="row">{{ __('Age') }}</th>
                                <td>:</td>
                                <td><i>{{ $patient->age }} {{ __('y.o.') }}</i></td>
                            </tr>
                            <tr>
                                <th scope="row">{{ __('Gender') }}</th>
                                <td>:</td>
                                <td>{{ __(Str::ucfirst($patient->gender->value)) }}</td>
                            </tr>
                            <tr>
                                <th scope="row">{{ __('Date of Birth') }}</th>
                                <td>:</td>
                                <td>{{ $patient->date_of_birth->toDateString() }}</td>
                            </tr>
                            <tr>
                                <th scope="row">{{ __('Address') }}</th>
                                <td>:</td>
                                <td>{{ $patient->address ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th scope="row">{{ __('Phone') }}</th>
                                <td>:</td>
                                <td>{{ $patient->phone ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th scope="row">{{ __('Email') }}</th>
                                <td>:</td>
                                <td>{{ $patient->email ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th scope="row">{{ __('Medical History') }}</th>
                                <td>:</td>
                                <td>
                                    @if (is_object($patient->vitality))
                                        <a class="btn btn-sm btn-success text-white" href="{{ route('doctor.patients.vitalities.index', [$patient]) }}" style="--cui-btn-padding-y: .25rem; --cui-btn-padding-x: .5rem; --cui-btn-font-size: .75rem;">
                                            <i class="me-1 bi bi-eye"></i> {{ __('Preview :data', ['data' => __('Medical History')]) }}
                                        </a>
                                    @else
                                        <a class="btn btn-sm btn-primary" href="{{ route('doctor.patients.vitalities.index', [$patient]) }}" style="--cui-btn-padding-y: .25rem; --cui-btn-padding-x: .5rem; --cui-btn-font-size: .75rem;">
                                            <i class="me-1 bi bi-plus-square"></i> {{ __('Add :data', ['data' => __('Medical History')]) }}
                                        </a>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th scope="row">{{ __('Patient Recipes') }}</th>
                                <td>:</td>
                                <td>
                                    @if (is_object($patient->vitality))
                                        <a class="btn btn-sm {{ $patient->recipe->wasPending() ? 'btn-primary' : 'btn-success text-white' }}" href="{{ route('doctor.patients.recipes.index', [$patient]) }}" style="--cui-btn-padding-y: .25rem; --cui-btn-padding-x: .5rem; --cui-btn-font-size: .75rem;">
                                            <i class="me-1 bi bi-list-ul"></i> {{ __('List of :data', ['data' => __('Recipes')]) }}
                                        </a>
                                    @else
                                        <div class="text-danger">
                                            <b>{{ __('Patient seem don\'t have any Medical Histories yet?') }}</b>
                                        </div>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th scope="row">{{ __('Doctor') }}</th>
                                <td>:</td>
                                <td>
                                    <strong>{{ $patient->doctor->name }}</strong>
                                </td>
                            </tr>
                            <tr>
                                <th scope="row">{{ __('Created') }}</th>
                                <td>:</td>
                                <td>{{ $patient->created_at->translatedFormat('d M Y, H:i') }}</td>
                            </tr>
                            <tr>
                                <th scope="row">{{ __('Updated') }}</th>
                                <td>:</td>
                                <td>{{ $patient->updated_at->translatedFormat('d M Y, H:i') }}</td>
                            </tr>
                            @if ($patient->recipe->wasPending())
                                <tr>
                                    <th scope="row"></th>
                                    <td></td>
                                    <td>
                                        <small>
                                            <div class="d-flex">
                                                <a class="me-3" href="{{ route('doctor.patients.edit', [$patient]) }}" style="text-decoration: none">
                                                    <i class="me-1 bi bi-pencil-square"></i> {{ __('Edit') }}
                                                </a>
                                                <form id="item-{{ $patient->id }}" action="{{ route('doctor.patients.destroy', [$patient]) }}" method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <a href="#delete" style="text-decoration: none" onclick="deleteConfirmation('item-{{ $patient->id }}')">
                                                        <i class="me-1 bi bi-trash3"></i> {{ __('Delete') }}
                                                    </a>
                                                </form>
                                            </div>
                                        </small>
                                    </td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-layouts.sidenav>

