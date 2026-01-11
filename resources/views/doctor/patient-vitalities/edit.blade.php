<x-layouts.sidenav>
    <x-slot:title>
        {{ __('Patient') }} / {{ __('Medical History') }} / {{ __('Edit :data', ['data' => 'Data']) }} | {{ app_name() }}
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
            <li class="breadcrumb-item">
                <a href="{{ route('doctor.patients.vitalities.show', [$patient, $vitality]) }}">{{ __('Medical History') }}</a>
            </li>
            <li class="breadcrumb-item active">
                <span>{{ __('Edit :data', ['data' => 'Data']) }}</span>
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
                    {{ __('Edit :data data', ['data' => Str::lower(__('Medical History'))]) }}.
                </p>
            </div>
            <div>
                <a class="icon-link" href="{{ route('doctor.patients.vitalities.show', [$patient, $vitality]) }}">
                    <i class="bi bi-arrow-left"></i> {{ __('Back to :page page', ['page' => __('Medical History')]) }}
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
                <form action="{{ route('doctor.patients.vitalities.update', [$patient, $vitality]) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <div class="mb-3 card card-body bg-white">
                        <div class="mb-3">
                            <x-inputs.label class="required" for="temperature" :value="__('Temperature')" />
                            <div class="input-group mb-1">
                                <x-inputs.text id="temperature" name="temperature" type="text" :value="old('temperature', $vitality->temperature)" placeholder="i.e: 37.5" :has-error="$errors->has('temperature')" />
                                <span class="input-group-text">&#8451;</span>
                            </div>
                            <x-inputs.error class="list-unstyled" :messages="$errors->first('temperature')" />
                        </div>
                        <div class="mb-3">
                            <x-inputs.label class="required" for="blood_preassure" :value="__('Blood Preassure')" />
                            <div class="row g-0" id="blood_preassure">
                                <div class="col">
                                    <x-inputs.text class="mb-1 rounded-end-0" id="blood_preassure_systole" name="blood_preassure_systole" type="text" :value="old('blood_preassure_systole', $vitality->blood_preassure->systole)" placeholder="{{ __('Blood Preassure Systole') }}" :has-error="$errors->has('blood_preassure_systole')" />
                                    <x-inputs.error class="list-unstyled" :messages="$errors->first('blood_preassure_systole')" />
                                </div>
                                <div class="col">
                                    <div class="input-group mb-1">
                                        <x-inputs.text class="rounded-start-0 border-start-0" id="blood_preassure_diastole" name="blood_preassure_diastole" type="text" :value="old('blood_preassure_diastole', $vitality->blood_preassure->diastole)" placeholder="{{ __('Blood Preassure Diastole') }}" :has-error="$errors->has('blood_preassure_diastole')" />
                                        <span class="input-group-text">mmHg</span>
                                    </div>
                                    <x-inputs.error class="list-unstyled" :messages="$errors->first('blood_preassure_diastole')" />
                                </div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <x-inputs.label class="required" for="heart_rate" :value="__('Heart Rate')" />
                            <div class="input-group mb-1">
                                <x-inputs.text id="heart_rate" name="heart_rate" type="text" :value="old('heart_rate', $vitality->heart_rate)" placeholder="i.e: 105" :has-error="$errors->has('heart_rate')" />
                                <span class="input-group-text">bpm</span>
                            </div>
                            <x-inputs.error class="list-unstyled" :messages="$errors->first('heart_rate')" />
                        </div>
                        <div class="mb-3">
                            <x-inputs.label class="required" for="respiration_rate" :value="__('Respiration Rate')" />
                            <div class="input-group mb-1">
                                <x-inputs.text id="respiration_rate" name="respiration_rate" type="text" :value="old('respiration_rate', $vitality->respiration_rate)" placeholder="i.e: 20" :has-error="$errors->has('respiration_rate')" />
                                <span class="input-group-text">BPM</span>
                            </div>
                            <x-inputs.error class="list-unstyled" :messages="$errors->first('respiration_rate')" />
                        </div>
                        <div class="mb-3">
                            <x-inputs.label class="required" for="body_count" :value="__('Body Count')" />
                            <div class="row g-3" id="body_count">
                                <div class="col">
                                    <div class="input-group mb-1">
                                        <x-inputs.text id="body_count_height" name="body_count_height" type="text" :value="old('body_count_height', $vitality->body_count->height)" placeholder="{{ __('Body Count Height') }}" :has-error="$errors->has('body_count_height')" />
                                        <span class="input-group-text">cm</span>
                                    </div>
                                    <x-inputs.error class="list-unstyled" :messages="$errors->first('body_count_height')" />
                                </div>
                                <div class="col">
                                    <div class="input-group mb-1">
                                        <x-inputs.text id="body_count_weight" name="body_count_weight" type="text" :value="old('body_count_weight', $vitality->body_count->weight)" placeholder="{{ __('Body Count Weight') }}" :has-error="$errors->has('body_count_weight')" />
                                        <span class="input-group-text">kg</span>
                                    </div>
                                    <x-inputs.error class="list-unstyled" :messages="$errors->first('body_count_weight')" />
                                </div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <x-inputs.label for="notes" :value="__('Notes')" />
                            <x-inputs.textarea class="mb-1" id="notes" name="notes" placeholder="..." rows="3" :has-error="$errors->has('notes')">{{ old('notes', $vitality->notes) }}</x-inputs.textarea>
                            <x-inputs.error class="list-unstyled" :messages="$errors->first('notes')" />
                        </div>
                    </div>
                    <div class="row g-2">
                        <div class="col-auto">
                            <x-button class="btn-sm btn-primary" type="submit">
                                {{ __('Save & Back') }}
                            </x-button>
                        </div>
                        <div class="col-auto">
                            <x-button class="btn-sm btn-secondary" type="button" onclick="window.location.href='{{ route('doctor.patients.vitalities.show', [$patient, $vitality]) }}'">
                                {{ __('Cancel') }}
                            </x-button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-layouts.sidenav>
