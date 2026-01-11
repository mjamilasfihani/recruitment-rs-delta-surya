<ul class="sidebar-nav" data-coreui="navigation" data-simplebar="">
    <li class="nav-item">
        <a class="nav-link" href="{{ route('dashboard') }}">
            <i class="nav-icon bi bi-speedometer2"></i> {{ __('Dashboard') }}
        </a>
    </li>
    <li class="nav-group">
        <a class="nav-link nav-group-toggle" href="#">
            <i class="nav-icon bi bi-person"></i> {{ __('Medical Records') }}
        </a>
        <ul class="nav-group-items compact">
            <li class="nav-item">
                <a class="nav-link" href="{{ route('doctor.patients.index') }}">
                    <span class="nav-icon"><span class="nav-icon-bullet"></span></span>
                    {{ __('All :data', ['data' => __('Patients')]) }}
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ route('doctor.patients.create') }}">
                    <span class="nav-icon"><span class="nav-icon-bullet"></span></span>
                    {{ __('Add :data', ['data' => 'Data']) }}
                </a>
            </li>
        </ul>
    </li>
</ul>

