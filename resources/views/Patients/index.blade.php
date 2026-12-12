@extends('layouts.app')

@section('title', __('patients.patients'))

@section('content')
    <div class="space-y-6">

        <!-- Header -->
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-800">{{ __('patients.patient_list') }}</h1>
                <p class="text-gray-600 mt-1">{{ __('patients.total_patients_count') }}: {{ $patients->total() }}</p>
            </div>
            <a href="{{ route('patients.create') }}"
                class="px-6 py-3 bg-linear-to-r from-blue-600 to-teal-600 text-white rounded-lg hover:from-blue-700 hover:to-teal-700 font-semibold shadow-lg hover:shadow-xl transition-all flex items-center space-x-2 rtl:space-x-reverse">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                </svg>
                <span>{{ __('patients.add_patient') }}</span>
            </a>
        </div>

        <!-- Filters & Search -->
        <div class="bg-white rounded-xl shadow-md p-6">
            <form method="GET" action="{{ route('patients.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">

                <!-- Search -->
                <div class="md:col-span-2">
                    <input type="text" name="search" value="{{ request('search') }}"
                        placeholder="{{ __('patients.search_patients') }}"
                        class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>

                <!-- Gender Filter -->
                <div>
                    <select name="gender"
                        class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <option value="">{{ __('patients.all_genders') }}</option>
                        <option value="male" {{ request('gender') === 'male' ? 'selected' : '' }}>
                            {{ __('patients.male') }}</option>
                        <option value="female" {{ request('gender') === 'female' ? 'selected' : '' }}>
                            {{ __('patients.female') }}</option>
                    </select>
                </div>

                <!-- Status Filter -->
                <div>
                    <select name="status"
                        class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <option value="">{{ __('patients.all_patients') }}</option>
                        <option value="new" {{ request('status') === 'new' ? 'selected' : '' }}>
                            {{ __('patients.new_patients') }}</option>
                        <option value="returning" {{ request('status') === 'returning' ? 'selected' : '' }}>
                            {{ __('patients.returning_patients') }}</option>
                    </select>
                </div>

                <!-- Buttons -->
                <div class="md:col-span-4 flex items-center space-x-3 rtl:space-x-reverse">
                    <button type="submit"
                        class="px-6 py-2.5 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium transition-colors">
                        {{ __('common.search') }}
                    </button>
                    <a href="{{ route('patients.index') }}"
                        class="px-6 py-2.5 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 font-medium transition-colors">
                        {{ __('common.clear') }}
                    </a>
                </div>
            </form>
        </div>

        <!-- Patients Table -->
        <div class="bg-white rounded-xl shadow-md overflow-hidden">
            @if ($patients->count() > 0)
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50 border-b border-gray-200">
                            <tr>
                                <th
                                    class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                    {{ __('patients.name') }}</th>
                                <th
                                    class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                    {{ __('patients.phone') }}</th>
                                <th
                                    class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                    {{ __('patients.gender') }}</th>
                                <th
                                    class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                    {{ __('patients.age') }}</th>
                                <th
                                    class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                    {{ __('patients.total_visits') }}</th>
                                <th
                                    class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                    {{ __('patients.last_visit') }}</th>
                                <th
                                    class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                    {{ __('common.status') }}</th>
                                <th
                                    class="px-6 py-4 text-right text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                    {{ __('common.actions') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach ($patients as $patient)
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="px-6 py-4">
                                        <div class="flex items-center space-x-3 rtl:space-x-reverse">
                                            <div
                                                class="w-10 h-10 bg-linear-to-br from-blue-500 to-teal-500 rounded-full flex items-center justify-center text-white font-bold">
                                                {{ substr($patient->name, 0, 1) }}
                                            </div>
                                            <div>
                                                <p class="font-medium text-gray-800">{{ $patient->name }}</p>
                                                @if ($patient->is_new_patient)
                                                    <span
                                                        class="text-xs text-green-600 bg-green-100 px-2 py-0.5 rounded">{{ __('patients.new_patient') }}</span>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-gray-700">{{ $patient->phone }}</td>
                                    <td class="px-6 py-4">
                                        <span
                                            class="px-2 py-1 text-xs rounded {{ $patient->gender === 'male' ? 'bg-blue-100 text-blue-700' : 'bg-pink-100 text-pink-700' }}">
                                            {{ $patient->gender_label }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-gray-700">{{ $patient->age }} {{ __('patients.years_old') }}
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="px-3 py-1 bg-gray-100 text-gray-700 rounded-full text-sm font-medium">
                                            {{ $patient->total_visits }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-gray-700">
                                        @if ($patient->lastVisit)
                                            {{ $patient->lastVisit->visit_date->format('M d, Y') }}
                                        @else
                                            <span class="text-gray-400">{{ __('patients.no_visits_yet') }}</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4">
                                        <span
                                            class="px-2 py-1 text-xs rounded {{ $patient->is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                            {{ $patient->is_active ? __('patients.active') : __('patients.inactive') }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center justify-end space-x-2 rtl:space-x-reverse">
                                            <a href="{{ route('patients.show', $patient) }}"
                                                class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition-colors"
                                                title="{{ __('common.view') }}">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                </svg>
                                            </a>
                                            <a href="{{ route('patients.edit', $patient) }}"
                                                class="p-2 text-yellow-600 hover:bg-yellow-50 rounded-lg transition-colors"
                                                title="{{ __('common.edit') }}">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                </svg>
                                            </a>
                                            <form method="POST" action="{{ route('patients.destroy', $patient) }}"
                                                onsubmit="return confirm('{{ __('patients.confirm_delete_patient') }}')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition-colors"
                                                    title="{{ __('common.delete') }}">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                    </svg>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="px-6 py-4 border-t border-gray-200">
                    {{ $patients->links() }}
                </div>
            @else
                <!-- Empty State -->
                <div class="text-center py-16">
                    <svg class="w-24 h-24 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                    <h3 class="text-xl font-semibold text-gray-700 mb-2">{{ __('patients.no_patients_found') }}</h3>
                    <p class="text-gray-500 mb-6">{{ __('patients.no_patients_yet') }}</p>
                    <a href="{{ route('patients.create') }}"
                        class="inline-flex items-center px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-semibold transition-colors">
                        <svg class="w-5 h-5 mr-2 rtl:ml-2 rtl:mr-0" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                        </svg>
                        {{ __('patients.add_patient') }}
                    </a>
                </div>
            @endif
        </div>

    </div>
@endsection
