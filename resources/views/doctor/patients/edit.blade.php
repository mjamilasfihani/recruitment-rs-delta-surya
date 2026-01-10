<x-layouts.sidenav>
    <x-slot:title>
        {{ __('Medical Records') }} / {{ __('Edit :data', ['data' => 'Data']) }} | {{ app_name() }}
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
                <span>{{ __('Edit :data', ['data' => 'Data']) }}</span>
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
                    {{ __('Edit :data data', ['data' => ' : ' . __('Mr/Mrs/Miss.') . ' ' . $patient->name->sorted()]) }}.
                </p>
            </div>
            <div>
                <a class="icon-link" href="{{ route('doctor.patients.index') }}">
                    <i class="bi bi-arrow-left"></i> {{ __('Back to all :data page', ['data' => __('Patients')]) }}
                </a>
            </div>
            <div>
                <form action="{{ route('doctor.patients.update', [$patient]) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <div class="mb-3 card card-body bg-white">
                        <div class="mb-3">
                            <x-inputs.label class="required" for="checkup_date" :value="__('Checkup Date')" />
                            <x-inputs.text class="mb-1" id="checkup_date" name="checkup_date" type="date" :value="old('checkup_date', $patient->checkup_date->toDateString())" :has-error="$errors->has('checkup_date')" />
                            <x-inputs.error class="list-unstyled" :messages="$errors->first('checkup_date')" />
                        </div>
                        <div class="mb-3">
                            <x-inputs.label class="required" for="name" :value="__('Full Name')" />
                            <x-inputs.text class="mb-1" id="name" name="name" type="text" :value="old('name', $patient->name->full())" placeholder="i.e: John Doe" :has-error="$errors->has('name')" />
                            <x-inputs.error class="list-unstyled" :messages="$errors->first('name')" />
                        </div>
                        <div class="mb-3">
                            <x-inputs.label class="required" for="age" :value="__('Age')" />
                            <x-inputs.text class="mb-1" id="age" name="age" type="number" :value="old('age', $patient->age)" placeholder="0" :has-error="$errors->has('age')" />
                            <x-inputs.error class="list-unstyled" :messages="$errors->first('age')" />
                        </div>
                        <div class="mb-3">
                            <x-inputs.label class="required" for="gender" :value="__('Gender')" />
                            <select class="mb-1 form-control @error('gender') is-invalid @enderror" id="gender" name="gender">
                                <option hidden>-</option>
                                @foreach (\App\Enums\TypeGender::cases() as $gender)
                                    <option value="{{ $gender->value }}" @selected($gender->value === old('gender', $patient->gender->value))>{{ __($gender->name) }}</option>
                                @endforeach
                            </select>
                            <x-inputs.error class="list-unstyled" :messages="$errors->first('gender')" />
                        </div>
                        <div class="mb-3">
                            <x-inputs.label class="required" for="date_of_birth" :value="__('Date of Birth')" />
                            <x-inputs.text class="mb-1" id="date_of_birth" name="date_of_birth" type="date" :value="old('date_of_birth', $patient->date_of_birth->toDateString())" :has-error="$errors->has('date_of_birth')" />
                            <x-inputs.error class="list-unstyled" :messages="$errors->first('date_of_birth')" />
                        </div>
                        <div class="mb-3">
                            <x-inputs.label for="address" :value="__('Address')" />
                            <x-inputs.textarea class="mb-1" id="address" name="address" placeholder="No. 26, Jl. Mawar ..." rows="3" :has-error="$errors->has('address')">{{ old('address', $patient->address) }}</x-inputs.textarea>
                            <x-inputs.error class="list-unstyled" :messages="$errors->first('address')" />
                        </div>
                        <div class="mb-3">
                            <x-inputs.label for="phone" :value="__('Phone')" />
                            <x-inputs.text class="mb-1" id="phone" name="phone" type="text" :value="old('phone', $patient->phone)" placeholder="i.e: 085123654987" :has-error="$errors->has('phone')" />
                            <x-inputs.error class="list-unstyled" :messages="$errors->first('phone')" />
                        </div>
                        <div class="mb-3">
                            <x-inputs.label for="email" :value="__('Email')" />
                            <x-inputs.text class="mb-1" id="email" name="email" type="email" :value="old('email', $patient->email)" placeholder="i.e: john@example.com" :has-error="$errors->has('email')" />
                            <x-inputs.error class="list-unstyled" :messages="$errors->first('email')" />
                        </div>
                    </div>
                    <div class="row g-2">
                        <div class="col-auto">
                            <x-button class="btn-sm btn-primary" type="submit">
                                {{ __('Save & Back') }}
                            </x-button>
                        </div>
                        <div class="col-auto">
                            <x-button class="btn-sm btn-secondary" type="button" onclick="window.location.href='{{ route('doctor.patients.show', [$patient]) }}'">
                                {{ __('Cancel') }}
                            </x-button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-layouts.sidenav>
