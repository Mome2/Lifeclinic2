@php
    // Determine the type and message from the session
    $type = null;
    $message = null;

    if (session()->has('success')) {
        $type = 'success';
        $message = session('success');
        $bgColor = 'bg-green-500'; // Tailwind CSS class for green background
    } elseif (session()->has('error')) {
        $type = 'error';
        $message = session('error');
        $bgColor = 'bg-red-500'; // Tailwind CSS class for red background
    }

    // You can add more checks for 'warning', 'info', etc.

@endphp

@if ($message)
    <div id="flash-overlay"
        class="fixed inset-0 flex items-end justify-center px-4 py-6 pointer-events-none sm:p-6 sm:items-start sm:justify-end z-50">
        <div id="flash-box"
            class="max-w-sm w-full {{ $bgColor }} text-white shadow-lg rounded-lg pointer-events-auto ring-1 ring-black ring-opacity-5 overflow-hidden transition ease-in-out duration-300 transform opacity-100 translate-y-0 sm:translate-y-0 sm:scale-100">
            <div class="p-4">
                <div class="flex items-start">
                    <div class="ml-3 w-0 flex-1 pt-0.5">
                        {{-- Icon Placeholder  --}}
                        <p class="text-sm font-medium">
                            {{ $message }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- JavaScript for Auto-Disappearing --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const flashBox = document.getElementById('flash-box');
            if (flashBox) {
                // Set the timeout for 15 seconds (15000 milliseconds)
                setTimeout(() => {
                    // Optional: Add a fade-out effect before removal
                    flashBox.style.transition = 'opacity 0.5s ease-out';
                    flashBox.style.opacity = '0';

                    // Remove the element from the DOM after the fade-out
                    setTimeout(() => {
                        flashBox.remove();
                    }, 500); // Wait for fade-out transition
                }, 15000);
            }
        });
    </script>
@endif
