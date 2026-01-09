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
    @vite(['resources/sass/layouts/guest-styles.scss'])

    @stack('after-styles')
</head>
<body>
    <div id="app">

        {{-- Toastable --}}
        <x-toast icon="success"
                 :title="__('Success!')"
                 :text="session('message')" />
        <x-toast icon="error"
                 :title="when($errors->any(), __('Validation Error!'), __('Whoops!'))"
                 :text="when($errors->any(), __('Please check your input to proceed.'), session('error'))" />
        {{-- End of Toastable --}}

        {{-- Section --}}
        <section class="d-flex justify-content-center align-items-center vh-100">
            <div class="container-lg py-3">
                <div class="row justify-content-center">
                    <div class="col-md-6 col-lg-4">
                        <main>
                            {{ $slot }}
                        </main>
                    </div>
                </div>
            </div>
        </section>
        {{-- End of Section --}}

    </div>

    @stack('before-scripts')

    <!-- General JS Files -->
    @vite(['resources/js/vendors/coreui.bundle.js'])
    @vite(['resources/js/vendors/sweetalert2.js'])

    <!-- JS Libraries -->
    @stack('scripts')

    <!-- Template JS -->
    @vite(['resources/js/layouts/guest-scripts.js'])

    @stack('after-scripts')
</body>
</html>

