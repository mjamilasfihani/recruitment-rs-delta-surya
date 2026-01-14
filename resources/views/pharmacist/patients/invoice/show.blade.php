<x-layouts.sidenav>
    <x-slot:title>
        {{ __('List of :data', ['data' => __('Patient')]) }} / {{ __('Invoice') }} | {{ app_name() }}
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
                <a href="{{ route('pharmacist.all-patients') }}">{{ __('List of :data', ['data' => __('Patient')]) }}</a>
            </li>
            <li class="breadcrumb-item active">
                <span>{{ __('Invoice') }}</span>
            </li>
        </ol>
    </x-slot>

    <div>
        <div class="row g-3">
            <div class="col">
                <h3 class="mb-0">
                    {{ __('Invoice') }}
                </h3>
                <p class="mb-0 text-muted">
                    {{ __('Before generate the bill, please fetch the medicine price at first.') }}
                </p>
            </div>
            @if ($patient->invoice->isNotArchived())
                <div class="col-12 col-md-auto mt-md-auto">
                    <form action="{{ route('pharmacist.patients.invoice.update', [$patient]) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <x-button class="btn-sm btn-primary" type="submit">
                            <i class="me-1 bi bi-arrow-repeat"></i> {{ __('Sync Prices') }}
                        </x-button>
                    </form>
                </div>
            @else
                <div class="col-12 col-md-auto mt-md-auto">
                    <a class="btn btn-sm btn-secondary" href="{{ route('pharmacist.patients.invoice.generate', [$patient]) }}" target="__blank">
                        <i class="me-1 bi bi-printer"></i> {{ __('Print Bill') }}
                    </a>
                </div>
            @endif
            <div>
                <div class="table-responsive border rounded text-wrap">
                    <table class="table m-0" style="--cui-table-bg: white">
                        <tbody>
                            <tr>
                                <th scope="row">{{ __('Medicine') }}</th>
                                <th scope="row">:</th>
                                <th scope="row">{{ __('Price per Unit') }}</th>
                                <th class="text-center" scope="row">{{ __('Quantity') }}</th>
                                <th scope="row">{{ __('Total') }}</th>
                            </tr>
                            @foreach ($patient->recipe->medicines as $medicine)
                                <tr>
                                    <th scope="row">{{ $medicine->data['name'] }}</th>
                                    <td>:</td>
                                    <td>
                                        Rp{{ $medicine->price?->data['unit_price'] ?? 0 }},00- per unit.
                                    </td>
                                    <td class="text-center">
                                        {{ $medicine->quantity ?? 1 }}
                                    </td>
                                    <td>
                                        Rp{{ ($medicine->price?->data['unit_price'] ?? 0) * ($medicine->quantity ?? 1) }},00-
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            @if ($patient->recipe->medicines()->has('price')->exists())
                @if ($patient->invoice->isNotArchived())
                    <div class="col-auto">
                        <form action="{{ route('pharmacist.patients.invoice.finish', [$patient]) }}" method="POST">
                            @csrf
                            <x-button class="btn btn-sm btn-danger" type="submit">
                                <i class="me-1 bi bi-check-circle"></i> {{ __('Finish Transaction') }}
                            </x-button>
                        </form>
                    </div>
                @endif
            @endif
        </div>
    </div>
</x-layouts.sidenav>

