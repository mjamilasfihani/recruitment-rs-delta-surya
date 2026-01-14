<!DOCTYPE html>
<html lang="{{ html_lang() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? app_name() }}</title>

    <meta name="title" content="{{ $title ?? app_name() }}">
    <meta name="description" content="{{ $description ?? app_information() }}">

    <!-- Fonts -->
    <link href="https://fonts.bunny.net" rel="preconnect">
    <link href="https://fonts.bunny.net/css?family=Figtree:300,400,500,600,700&display=swap" rel="stylesheet">

    @stack('before-styles')

    <!-- General CSS Files -->
    @vite(['resources/sass/vendors/bootstrap-icons.scss'])
    @vite(['resources/sass/vendors/coreui.scss'])

    <!-- CSS Libraries -->
    @stack('styles')

    <!-- Template CSS -->
    @vite(['resources/sass/layouts/sidenav-styles.scss'])

    @stack('after-styles')
</head>
<body>
    <div class="sidebar sidebar-dark sidebar-fixed border-end" id="sidebar">
        <div class="sidebar-header border-bottom">
            <div class="sidebar-brand">#</div>
            <button class="btn-close d-lg-none" data-coreui-theme="dark" type="button" aria-label="Close" onclick="coreui.Sidebar.getInstance(document.querySelector('#sidebar')).toggle()"></button>
        </div>
        @include("{$logged_in_user->type}.includes.sidebar-nav")
    </div>
    <div class="wrapper d-flex flex-column min-vh-100">
        <header class="header header-sticky p-0 mb-4">
            <div class="container-fluid px-4">
                <button class="header-toggler" type="button" style="margin-inline-start: -14px" onclick="coreui.Sidebar.getInstance(document.querySelector('#sidebar')).toggle()">
                    <i class="bi bi-list"></i>
                </button>
                <ul class="header-nav">
                    <li class="nav-item">
                        <a class="nav-link text-uppercase" href="{{ url()->current() }}">{{ __(Str::ucfirst($logged_in_user->type)) }} Panel</a>
                    </li>
                </ul>
                <ul class="header-nav ms-auto">
                    <li class="nav-item dropdown">
                        <a class="nav-link py-0 pe-0" data-coreui-toggle="dropdown" href="#" role="button" aria-haspopup="true" aria-expanded="false">
                            <div class="avatar avatar-md">
                                <img class="avatar-img" src="https://gravatar.com/avatar/{{ hash('sha256', $logged_in_user->email) }}?s=100" alt="Avatar">
                            </div>
                        </a>
                        @include("{$logged_in_user->type}.includes.dropdown-menu")
                    </li>
                </ul>
            </div>
            @isset($breadcrumb)
                <div class="container-fluid border-top px-4">
                    <nav aria-label="breadcrumb" style="--cui-breadcrumb-divider: '&rsaquo;'">
                        {{ $breadcrumb }}
                    </nav>
                </div>
            @endisset
        </header>
        <div class="body flex-grow-1" id="app">

            {{-- Toastable --}}
            <x-toast icon="success"
                    :title="__('Success!')"
                    :text="session('message')" />
            <x-toast icon="error"
                    :title="when($errors->any(), __('Validation Error!'), __('Whoops!'))"
                    :text="when($errors->any(), __('Please check your input to proceed.'), session('error'))" />
            {{-- End of Toastable --}}

            {{-- Main --}}
            <main class="container-lg px-4 mb-4">
                {{ $slot }}
            </main>
            {{-- End of Main --}}

        </div>
        <footer class="footer px-4 py-3">
            <div>
                &copy; {{ date('Y') }} <b>{{ app_name() }}</b> | {{ __('All rights reserved.') }}
            </div>
            <div class="ms-auto">
                <i class="text-danger bi bi-heart-fill"></i>
            </div>
        </footer>
    </div>

    @stack('before-scripts')

    <!-- General JS Files -->
    @vite(['resources/js/vendors/coreui.bundle.js'])
    @vite(['resources/js/vendors/sweetalert2.js'])

    <!-- JS Libraries -->
    @stack('scripts')

    <!-- Template JS -->
    @vite(['resources/js/layouts/sidenav-scripts.js'])

    @stack('after-scripts')

    <script>
        function deleteConfirmation(formId) {
            Swal.fire({
                icon: 'warning',
                title: "{{ __('Are you sure?') }}",
                text: "{{ __('You won\'t be able to revert this!') }}",
                confirmButtonColor: '#5856d6',
                confirmButtonText: "{{ __('Yes, I am sure') }}",
                showCancelButton: true,
                cancelButtonColor: '#e55353',
                cancelButtonText: "{{ __('Cancel') }}",
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById(formId).submit();
                }
            });
        }
    </script>
</body>
</html>

