@props(['position' => 'top-right'])

<div class="relative inline-block group **flex flex-col**">
    <button
        class="**block** flex items-center space-x-2 px-3 py-2 bg-white/90 backdrop-blur-lg rounded-lg shadow-md hover:shadow-lg border border-gray-200 transition-all">
        <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7M11 21l5-10 5 10M12.751 5C11.783 10.77 8.07 15.61 3 18.129" />
        </svg>
        <span class="text-sm font-medium text-gray-700">{{ app()->getLocale() === 'ar' ? 'العربية' : 'EN' }}</span>
        <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
        </svg>
    </button>

    <div
        class="hidden group-hover:block absolute right-0 rtl:right-auto **top-full pt-2** w-40 bg-white/90 backdrop-blur rounded-lg shadow-xl border border-gray-200 py-1 z-50">
        <a href="?lang=en"
            class="flex items-center px-4 py-2 text-sm hover:bg-gray-100 {{ app()->getLocale() === 'en' ? 'bg-blue-50 text-blue-600 font-medium' : 'text-gray-700' }}">
            English
        </a>
        <a href="?lang=ar"
            class="flex items-center px-4 py-2 text-sm hover:bg-gray-100 {{ app()->getLocale() === 'ar' ? 'bg-blue-50 text-blue-600 font-medium' : 'text-gray-700' }}">
            العربية
        </a>
    </div>
</div>
