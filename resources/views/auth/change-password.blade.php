@extends('layouts.auth')

@section('title', __('auth.change_password'))

@section('page-title')
    <h1 class="text-3xl font-bold text-gray-800 mb-2">{{ __('auth.change_password') }}</h1>
    <p class="text-gray-600">{{ __('auth.change_password_subtitle') }}</p>
@endsection

@section('content')
    <form method="POST" action="{{ route('password.update') }}" id="changePasswordForm">
        @csrf

        <!-- Current Password -->
        <div class="mb-6">
            <div class="flex items-center justify-between mb-2">
                <label for="current_password" class="block text-sm font-medium text-gray-700">
                    {{ __('auth.current_password') }}
                </label>
                <button type="button" onclick="togglePassword('current_password', 'toggleText1')"
                    class="text-xs text-gray-600 hover:text-gray-800 focus:outline-none">
                    <span id="toggleText1">{{ __('auth.show') }}</span>
                </button>
            </div>
            <input tabindex="1" type="password" id="current_password" name="current_password" required autofocus
                class="block w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all @error('current_password') border-red-500 @enderror">
            @error('current_password')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <!-- New Password -->
        <div class="mb-6">
            <div class="flex items-center justify-between mb-2">
                <label for="password" class="block text-sm font-medium text-gray-700">
                    {{ __('auth.new_password') }}
                </label>
                <button type="button" onclick="togglePassword('password', 'toggleText2')"
                    class="text-xs text-gray-600 hover:text-gray-800 focus:outline-none">
                    <span id="toggleText2">{{ __('auth.show') }}</span>
                </button>
            </div>
            <input tabindex="1" type="password" id="password" name="password" required
                class="block w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all @error('password') border-red-500 @enderror">
            @error('password')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <!-- Confirm Password -->
        <div class="mb-6">
            <div class="flex items-center justify-between mb-2">
                <label for="password_confirmation" class="block text-sm font-medium text-gray-700">
                    {{ __('auth.confirm_password') }}
                </label>
                <button type="button" onclick="togglePassword('password_confirmation', 'toggleText3')"
                    class="text-xs text-gray-600 hover:text-gray-800 focus:outline-none">
                    <span id="toggleText3">{{ __('auth.show') }}</span>
                </button>
            </div>
            <input tabindex="1" type="password" id="password_confirmation" name="password_confirmation" required
                class="block w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
        </div>

        <!-- Submit Button -->
        <button type="submit" id="submitButton"
            class="w-full bg-gradient-to-r from-blue-600 to-teal-600 text-white py-3 rounded-lg font-semibold hover:from-blue-700 hover:to-teal-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transform transition-all duration-200 hover:scale-[1.02] active:scale-[0.98]">
            <span id="buttonText">{{ __('common.update') }}</span>
            <span id="buttonLoader" class="hidden">
                <svg class="animate-spin h-5 w-5 mx-auto" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4">
                    </circle>
                    <path class="opacity-75" fill="currentColor"
                        d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                    </path>
                </svg>
            </span>
        </button>
    </form>
@endsection

@push('scripts')
    <script>
        // Loading animation
        document.getElementById('changePasswordForm').addEventListener('submit', function() {
            const button = document.getElementById('submitButton');
            const buttonText = document.getElementById('buttonText');
            const buttonLoader = document.getElementById('buttonLoader');

            button.disabled = true;
            button.classList.add('opacity-90', 'cursor-not-allowed');
            buttonText.classList.add('hidden');
            buttonLoader.classList.remove('hidden');
        });

        // Toggle password visibility
        function togglePassword(inputId, toggleTextId) {
            const input = document.getElementById(inputId);
            const toggleText = document.getElementById(toggleTextId);

            if (input.type === 'password') {
                input.type = 'text';
                toggleText.textContent = '{{ __('auth.hide') }}';
            } else {
                input.type = 'password';
                toggleText.textContent = '{{ __('auth.show') }}';
            }
        }
    </script>
@endpush
