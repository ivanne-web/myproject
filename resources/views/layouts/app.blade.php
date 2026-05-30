<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
    .toast-container {
        position: fixed;
        top: 80px;
        right: 20px;
        z-index: 99999;
    }
    </style>
</head>

<body class="font-sans antialiased">
    <div class="min-h-screen bg-gray-100">
        @include('layouts.navigation')

        @isset($header)
            <header class="bg-white shadow">
                <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                    {{ $header }}
                </div>
            </header>
        @endisset

        <main>
            {{ $slot }}
        </main>
    </div>

       <!-- Toast Notification Script -->
    <script>
    function showToast(message, type = 'success') {
        const bgColor = type === 'success' ? '#10b981' : '#ef4444'; // Green or Red
        
        const toastHTML = `
            <div class="toast" style="background-color: ${bgColor}; color: white; min-width: 300px; box-shadow: 0 10px 15px -3px rgb(0 0 0 / 0.3);">
                <div class="d-flex p-3">
                    <div class="toast-body fw-semibold">${message}</div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" 
                            style="filter: brightness(0) invert(1);" 
                            data-bs-dismiss="toast"></button>
                </div>
            </div>`;

        let container = document.querySelector('.toast-container');
        if (!container) {
            container = document.createElement('div');
            container.className = 'toast-container';
            document.body.appendChild(container);
        }

        container.insertAdjacentHTML('beforeend', toastHTML);
        const toastElement = container.lastElementChild;
        
        toastElement.style.opacity = '0';
        setTimeout(() => toastElement.style.transition = 'all 0.3s', 10);
        setTimeout(() => toastElement.style.opacity = '1', 50);

        setTimeout(() => {
            toastElement.style.opacity = '0';
            setTimeout(() => toastElement.remove(), 300);
        }, 4500);
    }

    // Auto show success messages
    @if (session('success'))
    window.addEventListener('load', function() {
        showToast("{{ addslashes(session('success')) }}", 'success');
    });
    @endif
    </script>
</body>
</html>