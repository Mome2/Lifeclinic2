<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Clinic System') }} - @yield('title', __('auth.login'))</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>

<body class="antialiased min-h-screen flex items-center justify-center p-4 relative overflow-hidden">

    <!-- Background Image with Overlay -->
    <div class="absolute inset-0 z-0">
        <img src="{{ asset('images/pt-clinic-bg.jpg') }}" alt="Physical Therapy Background"
            class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-linear-to-br from-blue-900/20 via-blue-800/25 to-teal-900/20"></div>
    </div>

    <!-- Animated Background Elements -->
    <div class="absolute inset-0 z-0 overflow-hidden pointer-events-none">
        <div class="absolute top-20 left-20 w-72 h-72 bg-teal-500/30 rounded-full blur-3xl animate-pulse"></div>
        <div class="absolute bottom-20 right-20 w-96 h-96 bg-blue-500/30 rounded-full blur-3xl animate-pulse"></div>
        <div class="absolute top-1/2 left-1/2 w-80 h-80 bg-cyan-500/30 rounded-full blur-3xl animate-pulse"></div>
    </div>

    <!-- Language Switcher -->
    <div class="absolute top-6 right-6 z-20">
        <x-language-switcher />
    </div>

    <!-- Main Content Card -->
    <div class="relative z-10 w-full max-w-md">
        <div
            class="bg-white/95 backdrop-blur-lg rounded-2xl shadow-2xl p-8 transform transition-all duration-300 max-h-[95vh] overflow-y-auto">

            @auth
                <div class="flex text-left mb-4">
                    <a href="{{ route('dashboard') }}" class="text-blue-600 hover:underline">
                        {{ __('common.back') }} -> {{ __('common.dashboard') }} </a>
                </div>
            @endauth

            <!-- Logo -->
            <div class="flex justify-center mb-8">
                <div
                    class="w-48 h-32 bg-linear-to-br from-blue-600 to-teal-600 rounded-2xl flex items-center justify-center shadow-lg transform transition-transform hover:scale-105">
                    @if (file_exists(public_path('images/clinic-logo.png')))
                        <img src="{{ asset('images/clinic-logo.png') }}" alt="{{ config('app.name') }}"
                            class="w-28 h-28 object-contain">
                    @else
                        <span class="text-white text-4xl font-bold">Life Clinic</span>
                    @endif
                </div>
            </div>

            <!-- Page Title -->
            @hasSection('page-title')
                <div class="text-center mb-8">
                    @yield('page-title')
                </div>
            @endif

            <!-- Error Messages -->
            @if ($errors->any())
                <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 rounded-lg">
                    <div class="flex items-start">
                        <svg class="w-5 h-5 text-red-500 mt-0.5 mr-3 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                                clip-rule="evenodd" />
                        </svg>
                        <div class="flex-1">
                            <p class="text-sm font-medium text-red-800">{{ __('auth.error_occurred') }}</p>
                            <ul class="mt-1 text-sm text-red-700 list-disc list-inside">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Success/Status Messages -->
            @if (session('status'))
                <div class="mb-6 bg-green-50 border-l-4 border-green-500 p-4 rounded-lg">
                    <div class="flex items-start">
                        <svg class="w-5 h-5 text-green-500 mt-0.5 mr-3 shrink-0" fill="currentColor"
                            viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                clip-rule="evenodd" />
                        </svg>
                        <p class="text-sm text-green-800">{{ session('status') }}</p>
                    </div>
                </div>
            @endif

            <!-- Main Content -->
            @yield('content')

            <!-- Footer -->
            <div dir="ltr" class="mt-6 pt-6 border-t border-gray-200 text-center text-sm text-gray-600">
                <p>&copy; {{ date('Y') }} {{ config('app.name') }} . {{ __('auth.all_rights_reserved') }} </p>
            </div>
        </div>
    </div>

    <!-- Modal Overlay (Hidden by default) -->
    <div id="modalOverlay"
        class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm z-50 flex items-center justify-center p-4">
        @stack('modals')
    </div>

    @stack('scripts')

    <style>
        @keyframes pulse {

            0%,
            100% {
                opacity: 0.4;
                transform: scale(1);
            }

            50% {
                opacity: 0.8;
                transform: scale(1.1);
            }
        }

        .animate-pulse {
            animation: pulse 4s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        }
    </style>
</body>

</html>
