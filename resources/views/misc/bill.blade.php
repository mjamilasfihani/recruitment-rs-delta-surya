<style>
    /* General styles for screen display */
    table {
        width: 100%;
        border-collapse: collapse;
        /* Prevents double borders */
        font-family: sans-serif, Arial, Helvetica;
        font-size: 11px;
    }

    th,
    td {
        border: 1px solid #000;
        padding: 8px;
        text-align: left;
        word-wrap: break-word;
        /* Prevents long words from breaking layout */
    }

    th {
        background-color: #f2f2f2;
    }

    /* Print-specific styles */
    @media print {

        /* Ensures table headers repeat on every new page for long tables */
        thead {
            display: table-header-group;
        }

        tr {
            /* Prevents a single row from splitting across two pages */
            page-break-inside: avoid;
        }

        table {
            /* Adjust width for standard print sizes like A4 */
            width: 100%;
        }
    }
</style>
<h5>{{ __('Checkup Date') }} : {{ $patient->checkup_date->translatedFormat('d M Y') }} | {{ __('Patient') }} : {{ $patient->name }}</h5>
<table>
    <thead>
        <tr>
            <th style="text-align: center">{{ __('Item') }}</th>
            <th style="text-align: center">{{ __('Quantity') }}</th>
            <th>{{ __('Unit Price') }}</th>
            <th>{{ __('Sub Total') }}</th>
        </tr>
    </thead>
    <tbody>
        @php
            $total = 0;
        @endphp
        @foreach ($patient->invoice->prices as $price)
            <tr>
                <td>
                    <b>{{ $price->medicine->data['name'] }}</b>
                </td>
                <td style="text-align: center">{{ $price->medicine->quantity ?? 1 }}</td>
                <td>{{ Number::currency($price->data['unit_price'], in: 'IDR', locale: 'id') }}</td>
                <td>
                    <i>{{ Number::currency($count = $price->data['unit_price'] * ($price->medicine->quantity ?? 1), in: 'IDR', locale: 'id') }}</i>
                </td>
            </tr>
            @php
                $total += $count;
            @endphp
        @endforeach
        <tr>
            <td style="text-align: right" colspan="3">
                <b>{{ __('Total') }}</b>
            </td>
            <td>
                <b>{{ Number::currency($total, in: 'IDR', locale: 'id') }}</b>
            </td>
        </tr>
    </tbody>
</table>

