<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Admin') — {{ config('app.name') }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.3/font/bootstrap-icons.min.css">

    {{-- Google Fonts: Inter for Admin --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    {{-- Admin CSS --}}
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">

    @stack('styles')
</head>
<body class="admin-body">

    @include('admin.partials.sidebar')

    <div class="admin-main">
        @include('admin.partials.header')

        <div class="admin-content">
            {{-- Flash Messages --}}
            @if(session('success'))
                <div class="admin-alert alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="admin-alert alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle-fill"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="admin-validation-errors">
                    <h6><i class="bi bi-exclamation-triangle-fill"></i> Please fix the following errors:</h6>
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const toggle = document.getElementById("sidebarToggle");
            const sidebar = document.getElementById("adminSidebar");
            const overlay = document.getElementById("sidebarOverlay");

            function openSidebar() {
                sidebar?.classList.add("show");
                overlay?.classList.add("show");
                document.body.style.overflow = "hidden";
            }

            function closeSidebar() {
                sidebar?.classList.remove("show");
                overlay?.classList.remove("show");
                document.body.style.overflow = "";
            }

            toggle?.addEventListener("click", function () {
                if (sidebar?.classList.contains("show")) {
                    closeSidebar();
                } else {
                    openSidebar();
                }
            });

            overlay?.addEventListener("click", closeSidebar);

            // Close sidebar on Escape key
            document.addEventListener("keydown", function (e) {
                if (e.key === "Escape") closeSidebar();
            });
        });
    </script>

    @stack('scripts')
</body>
</html>
