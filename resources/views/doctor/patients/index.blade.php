<x-layouts.sidenav>
    <x-slot:title>
        {{ __('Medical Records') }} / {{ __('All :data', ['data' => __('Patients')]) }} | {{ app_name() }}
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
                <span>{{ __('All :data', ['data' => __('Patients')]) }}</span>
            </li>
        </ol>
    </x-slot>

    <div>
        <div class="row g-3">
            <div class="col">
                <h3 class="mb-0">
                    {{ __('Medical Records') }}
                </h3>
                <p class="mb-0 text-muted">
                    {{ __('Showing :first to :last of :total entries.', ['first' => $paginator->firstItem() ?? 1, 'last' => $paginator->lastItem() ?? 1, 'total' => $paginator->total()]) }}
                </p>
            </div>
            <div class="col-12 col-md-auto mt-md-auto">
                <a class="btn btn-sm btn-primary" href="{{ route('doctor.patients.create') }}">
                    <i class="me-1 bi bi-plus-square"></i> {{ __('Add :data', ['data' => 'Data']) }}
                </a>
            </div>
            <div>
                <div class="table-responsive border rounded text-nowrap">
                    <table class="table m-0 table-hover" style="--cui-table-bg: white">
                        <thead>
                            <tr>
                                <th class="text-center" scope="col">{{ __('No.') }}</th>
                                <th scope="col">{{ __('Checkup Date') }}</th>
                                <th scope="col">{{ __('Full Name') }}</th>
                                <th scope="col">{{ __('Age') }}</th>
                                <th class="text-center" scope="col">{{ __('Gender') }}</th>
                                <th class="text-center" scope="col">{{ __('Date of Birth') }}</th>
                                <th class="text-center" scope="col"></th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $i = $paginator->firstItem() ?? 1;
                            @endphp
                            @forelse ($paginator->items() as $patient)
                                <tr>
                                    <th class="text-center" scope="row">{{ $i }}</th>
                                    <td>{{ $patient->checkup_date->translatedFormat('d F Y') }}</td>
                                    <td><b>{{ $patient->name->full() }}</b></td>
                                    <td><i>{{ $patient->age }} {{ __('y.o.') }}</i></td>
                                    <td class="text-center">{{ __(Str::ucfirst($patient->gender->value)) }}</td>
                                    <td class="text-center">{{ $patient->date_of_birth->toDateString() }}</td>
                                    <td class="text-center">
                                        <small>
                                            <div class="d-flex justify-content-center px-3">
                                                <a class="me-3" href="{{ route('doctor.patients.show', [$patient]) }}" style="text-decoration: none">
                                                    <i class="me-1 bi bi-eye"></i> {{ __('Preview') }}
                                                </a>
                                                @if ($patient->recipe->wasPending())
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
                                                @endif
                                            </div>
                                        </small>
                                    </td>
                                </tr>
                                @php
                                    $i++;
                                @endphp
                            @empty
                                <tr>
                                    <td class="text-center" colspan="7">
                                        <i>{{ __('Sorry we can\'t find any data, to get rid of this message, make at least 1 entry.') }}</i>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div>{!! $paginator->render() !!}</div>
        </div>
    </div>
</x-layouts.sidenav>

