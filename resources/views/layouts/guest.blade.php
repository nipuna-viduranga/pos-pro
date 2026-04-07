<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
        <title>POS Pro — Login</title>

        <!-- Google Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

        <!-- Bootstrap 5 Icons (needed for some components) -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-white">
            <div class="flex flex-col items-center mb-6">
                <a href="/" wire:navigate style="display: block; width: 140px; height: 140px;">
                    <x-application-logo style="width: 100%; height: 100%; object-fit: contain;" />
                </a>
                <h1 style="font-size: 32px; font-weight: 800; color: #1e293b; margin-top: 12px; letter-spacing: -0.02em;">POS Pro</h1>
            </div>

            <style>
                /* Force light mode styles on the login page */
                input[type='text'], input[type='email'], input[type='password'], input[type='number'] { background-color: #fff !important; color: #1e293b !important; border-color: #e2e8f0 !important; }
                input:focus { border-color: #6366f1 !important; ring-color: #6366f1 !important; }
                label { color: #475569 !important; font-weight: 600 !important; }
                .text-gray-400, .text-gray-500, .text-gray-600 { color: #64748b !important; }
                [type='checkbox'] { border-color: #cbd5e1 !important; color: #6366f1 !important; border-radius: 4px !important; }
            </style>

            <div class="w-full sm:max-w-md px-10 py-10 bg-white border border-gray-100 shadow-2xl overflow-hidden sm:rounded-3xl">
                {{ $slot }}
            </div>

            <div class="mt-8 text-center text-xs text-gray-400">
                The System Powered by <span class="font-semibold text-gray-500">Creativedesigns - Nipuna Viduranga</span>
            </div>
        </div>
    </body>
</html>
