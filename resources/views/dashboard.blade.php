<x-layouts.sidenav>
    <x-slot:title>
        {{ __('Dashboard') }} | {{ app_name() }}
    </x-slot>

    <x-slot:description>
        {{ app_information() }}
    </x-slot>

    <div>
        ...
    </div>
</x-layouts.sidenav>

