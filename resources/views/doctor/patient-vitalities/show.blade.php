<x-layouts.sidenav>
    <x-slot:title>
        {{ __('Patient') }} / {{ __('Preview :data', ['data' => __('Medical History')]) }} | {{ app_name() }}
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
                <span>{{ __('Preview :data', ['data' => __('Medical History')]) }}</span>
            </li>
        </ol>
    </x-slot>

    <div>
        <div class="row g-3">
            <div>
                <h3 class="mb-0">
                    {{ __('Patient Medical History') }}
                </h3>
                <p class="mb-0 text-muted">
                    {{ __('Preview :data data', ['data' => Str::lower(__('Medical History'))]) }}.
                </p>
            </div>
            <div>
                <a class="icon-link" href="{{ route('doctor.patients.show', [$patient]) }}">
                    <i class="bi bi-arrow-left"></i> {{ __('Back to :page page', ['page' => __('Patient')]) }}
                </a>
            </div>
            <div>
                <div class="table-responsive border rounded text-wrap">
                    <table class="table m-0" style="--cui-table-bg: white">
                        <tbody>
                            <tr>
                                <td colspan="3">
                                    <h5 class="my-1">[{{ __('Patient') }}]</h5>
                                </td>
                            </tr>
                            <tr>
                                <th scope="row">{{ __('Checkup Date') }}</th>
                                <td>:</td>
                                <td>{{ $patient->checkup_date->translatedFormat('d F Y') }}</td>
                            </tr>
                            <tr>
                                <th scope="row">{{ __('Formal Name') }}</th>
                                <td>:</td>
                                <td><b>{{ __('Mr/Mrs/Miss.') }} {{ $patient->name->sorted() }}</b></td>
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
                        </tbody>
                    </table>
                </div>
            </div>
            <div>
                <div class="table-responsive border rounded text-wrap">
                    <table class="table m-0" style="--cui-table-bg: white">
                        <tbody>
                            <tr>
                                <th scope="row">{{ __('Temperature') }}</th>
                                <td>:</td>
                                <td><b>{{ $vitality->temperature }} &#8451;</b></td>
                            </tr>
                            <tr>
                                <th scope="row">{{ __('Blood Preassure') }}</th>
                                <td>:</td>
                                <td><b>{{ $vitality->blood_preassure->systole }}/{{ $vitality->blood_preassure->diastole }} mmHg</b></td>
                            </tr>
                            <tr>
                                <th scope="row">{{ __('Heart Rate') }}</th>
                                <td>:</td>
                                <td><b>{{ $vitality->heart_rate }} bpm</b></td>
                            </tr>
                            <tr>
                                <th scope="row">{{ __('Respiration Rate') }}</th>
                                <td>:</td>
                                <td><b>{{ $vitality->respiration_rate }} BPM</b></td>
                            </tr>
                            <tr>
                                <th scope="row">{{ __('Body Count') }}</th>
                                <td>:</td>
                                <td><b>{{ $vitality->body_count->height }} cm / {{ $vitality->body_count->weight }} kg</b></td>
                            </tr>
                            <tr>
                                <th scope="row">{{ __('Notes') }}</th>
                                <td>:</td>
                                <td>{{ $vitality->notes ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th scope="row">{{ __('Attachments') }}</th>
                                <td>:</td>
                                <td>...</td>
                            </tr>
                            <tr>
                                <th scope="row">{{ __('Created') }}</th>
                                <td>:</td>
                                <td>{{ $vitality->created_at->translatedFormat('d M Y, H:i') }}</td>
                            </tr>
                            <tr>
                                <th scope="row">{{ __('Updated') }}</th>
                                <td>:</td>
                                <td>{{ $vitality->updated_at->translatedFormat('d M Y, H:i') }}</td>
                            </tr>
                            <tr>
                                <th scope="row"></th>
                                <td></td>
                                <td>
                                    <small>
                                        <div class="d-flex">
                                            <a class="me-3" href="{{ route('doctor.patients.vitalities.edit', [$patient, $vitality]) }}" style="text-decoration: none">
                                                <i class="me-1 bi bi-pencil-square"></i> {{ __('Edit') }}
                                            </a>
                                            <form id="item-{{ $vitality->id }}" action="{{ route('doctor.patients.vitalities.destroy', [$patient, $vitality]) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <a href="#delete" style="text-decoration: none" onclick="deleteConfirmation('item-{{ $vitality->id }}')">
                                                    <i class="me-1 bi bi-trash3"></i> {{ __('Delete') }}
                                                </a>
                                            </form>
                                        </div>
                                    </small>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-layouts.sidenav>
