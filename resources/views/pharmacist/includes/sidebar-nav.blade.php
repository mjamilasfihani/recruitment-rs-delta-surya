<ul class="sidebar-nav" data-coreui="navigation" data-simplebar="">
    <li class="nav-item">
        <a class="nav-link" href="{{ route('dashboard') }}">
            <i class="nav-icon bi bi-speedometer2"></i> {{ __('Dashboard') }}
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="{{ route('pharmacist.patients.index') }}">
            <i class="nav-icon bi bi-person-lines-fill"></i> {{ __('List of :data', ['data' => __('Patients')]) }}
        </a>
    </li>
</ul>

