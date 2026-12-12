@extends('layouts.app')

@section('title', __('common.dashboard'))

@section('content')
    <div class="space-y-6">

        <!-- Welcome Header + Clock In Card -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            <!-- Welcome Card -->
            <div class="lg:col-span-2 bg-linear-to-r from-blue-600 to-teal-600 rounded-2xl p-6 text-white shadow-lg">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-3xl font-bold mb-2">
                            {{ __('dashboard.welcome_back') }}, {{ auth()->user()->name }}! 👋
                        </h1>
                        <p class="text-blue-100">{{ now()->locale(app()->getLocale())->isoFormat('dddd, MMMM D, YYYY') }}</p>
                    </div>
                    <div class="hidden md:block">
                        <svg class="w-24 h-24 opacity-20" fill="currentColor" viewBox="0 0 20 20">
                            <path
                                d="M10.394 2.08a1 1 0 00-.788 0l-7 3a1 1 0 000 1.84L5.25 8.051a.999.999 0 01.356-.257l4-1.714a1 1 0 11.788 1.838L7.667 9.088l1.94.831a1 1 0 00.787 0l7-3a1 1 0 000-1.838l-7-3zM3.31 9.397L5 10.12v4.102a8.969 8.969 0 00-1.05-.174 1 1 0 01-.89-.89 11.115 11.115 0 01.25-3.762zM9.3 16.573A9.026 9.026 0 007 14.935v-3.957l1.818.78a3 3 0 002.364 0l5.508-2.361a11.026 11.026 0 01.25 3.762 1 1 0 01-.89.89 8.968 8.968 0 00-5.35 2.524 1 1 0 01-1.4 0zM6 18a1 1 0 001-1v-2.065a8.935 8.935 0 00-2-.712V17a1 1 0 001 1z" />
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Clock In Card with Hover Calendar -->
            @php
                $clockedInToday = false; // TODO: Check from database
            @endphp

            <div class="relative group">
                <!-- Main Clock In Card -->
                <div
                    class="bg-white rounded-xl shadow-md p-6 border-l-4 {{ $clockedInToday ? 'border-green-500' : 'border-red-500' }} h-full cursor-pointer hover:shadow-xl transition-all">
                    <div class="flex flex-col h-full justify-between">
                        <div class="flex items-center space-x-4 ">
                            <div
                                class="w-12 h-12 rounded-full flex items-center justify-center {{ $clockedInToday ? 'bg-green-100' : 'bg-red-100' }}">
                                <div
                                    class="w-4 h-4 rounded-full {{ $clockedInToday ? 'bg-green-500' : 'bg-red-500' }} animate-pulse">
                                </div>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600">{{ __('dashboard.attendance_status') }}</p>
                                <p class="text-lg font-bold {{ $clockedInToday ? 'text-green-600' : 'text-red-600' }}">
                                    @if ($clockedInToday)
                                        ✓ {{ __('dashboard.clocked_in_today') }}
                                    @else
                                        ✗ {{ __('dashboard.not_clocked_in') }}
                                    @endif
                                </p>
                                @if ($clockedInToday)
                                    <p class="text-xs text-gray-500">{{ __('dashboard.clocked_in_at') }}: 08:45 AM</p>
                                @endif
                            </div>
                        </div>
                        @if (!$clockedInToday)
                            <button
                                class="mt-4 w-full px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-semibold shadow-lg hover:shadow-xl transition-all">
                                {{ __('dashboard.clock_in_now') }}
                            </button>
                        @endif

                        <!-- Hover indicator -->
                        <p class="text-xs text-gray-400 text-center mt-3">{{ __('dashboard.hover_to_see_calendar') }}</p>
                    </div>
                </div>

                <!-- Calendar Popup on Hover -->
                <div
                    class="hidden group-hover:block absolute left-0 rtl:right-0 rtl:left-auto top-full mt-0.5 w-full min-w-[400px] bg-white rounded-xl shadow-2xl p-6 z-50 border border-gray-200">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-lg font-bold text-gray-800">{{ __('dashboard.attendance_calendar') }}</h3>
                        <div class="flex items-center space-x-2 " dir="ltr">
                            <button class="p-2 hover:bg-gray-100 rounded-lg">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 19l-7-7 7-7" />
                                </svg>
                            </button>
                            <span
                                class="text-sm font-semibold text-gray-700">{{ now()->locale(app()->getLocale())->isoFormat('MMMM YYYY') }}</span>
                            <button class="p-2 hover:bg-gray-100 rounded-lg">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 5l7 7-7 7" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!-- Calendar Grid -->
                    <div class="grid grid-cols-7 gap-1">
                        <!-- Day Headers -->
                        @foreach (['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'] as $day)
                            <div class="text-center text-xs font-semibold text-gray-600 py-1">
                                {{ __('calendar.day_' . $day) }}
                            </div>
                        @endforeach

                        <!-- Calendar Days -->
                        @for ($i = 1; $i <= 31; $i++)
                            @php
                                $isPresent = rand(0, 1);
                                $isToday = $i === (int) now()->format('d');
                                $isFriday = $i % 7 === 6;
                            @endphp
                            <div
                                class="aspect-square flex items-center justify-center rounded-lg text-xs font-medium transition-all hover:scale-110 cursor-pointer
                                {{ $isToday ? 'bg-blue-600 text-white shadow-md' : ($isFriday ? 'bg-gray-100 text-gray-400' : ($isPresent ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700')) }}">
                                <div class="relative">
                                    {{ $i }}
                                    @if (!$isFriday && !$isToday)
                                        <div class="absolute -top-0.5 -right-0.5">
                                            @if ($isPresent)
                                                <svg class="w-2 h-2 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd"
                                                        d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" />
                                                </svg>
                                            @else
                                                <svg class="w-2 h-2 text-red-600" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd"
                                                        d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" />
                                                </svg>
                                            @endif
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endfor
                    </div>

                    <!-- Legend -->
                    <div class="flex items-center justify-center space-x-4  mt-4 pt-4 border-t">
                        <div class="flex items-center space-x-1 ">
                            <div class="w-3 h-3 bg-green-100 rounded"></div>
                            <span class="text-xs text-gray-600">{{ __('dashboard.present') }}</span>
                        </div>
                        <div class="flex items-center space-x-1 ">
                            <div class="w-3 h-3 bg-red-100 rounded"></div>
                            <span class="text-xs text-gray-600">{{ __('dashboard.absent') }}</span>
                        </div>
                        <div class="flex items-center space-x-1 ">
                            <div class="w-3 h-3 bg-gray-100 rounded"></div>
                            <span class="text-xs text-gray-600">{{ __('dashboard.off_day') }}</span>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <!-- Stats Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Stats cards remain the same -->
            <div class="bg-white rounded-xl shadow-md p-6 hover:shadow-xl transition-shadow">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </div>
                    <span class="text-xs font-medium text-green-600 bg-green-100 px-2 py-1 rounded">+12%</span>
                </div>
                <h3 class="text-2xl font-bold text-gray-800 mb-1">145</h3>
                <p class="text-sm text-gray-600">{{ __('dashboard.total_patients') }}</p>
            </div>

            <div class="bg-white rounded-xl shadow-md p-6 hover:shadow-xl transition-shadow">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                        </svg>
                    </div>
                    <span class="text-xs font-medium text-green-600 bg-green-100 px-2 py-1 rounded">+8</span>
                </div>
                <h3 class="text-2xl font-bold text-gray-800 mb-1">23</h3>
                <p class="text-sm text-gray-600">{{ __('dashboard.new_this_month') }}</p>
            </div>

            <div class="bg-white rounded-xl shadow-md p-6 hover:shadow-xl transition-shadow">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                        </svg>
                    </div>
                    <span class="text-xs font-medium text-purple-600 bg-purple-100 px-2 py-1 rounded">Active</span>
                </div>
                <h3 class="text-2xl font-bold text-gray-800 mb-1">122</h3>
                <p class="text-sm text-gray-600">{{ __('dashboard.returning_patients') }}</p>
            </div>

            <div class="bg-white rounded-xl shadow-md p-6 hover:shadow-xl transition-shadow">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-teal-100 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <span class="text-xs font-medium text-teal-600 bg-teal-100 px-2 py-1 rounded">Excellent</span>
                </div>
                <h3 class="text-2xl font-bold text-gray-800 mb-1">96%</h3>
                <p class="text-sm text-gray-600">{{ __('dashboard.attendance_rate') }}</p>
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="bg-white rounded-xl shadow-md p-6">
            <h2 class="text-xl font-bold text-gray-800 mb-6">{{ __('dashboard.recent_activity') }}</h2>
            <div class="space-y-4">
                @for ($i = 0; $i < 5; $i++)
                    <div class="flex items-center space-x-4  p-4 hover:bg-gray-50 rounded-lg transition-colors">
                        <div
                            class="w-10 h-10 bg-linear-to-br from-blue-500 to-teal-500 rounded-full flex items-center justify-center text-white font-bold">
                            {{ chr(65 + $i) }}
                        </div>
                        <div class="flex-1">
                            <p class="font-medium text-gray-800">Patient
                                {{ ['Ahmed', 'Sara', 'Mohamed', 'Fatma', 'Ali'][$i] }} visited</p>
                            <p class="text-sm text-gray-600">{{ rand(10, 60) }} minutes ago</p>
                        </div>
                        <div class="px-3 py-1 bg-green-100 text-green-700 rounded-full text-xs font-medium">
                            Completed
                        </div>
                    </div>
                @endfor
            </div>
        </div>

    </div>
@endsection
