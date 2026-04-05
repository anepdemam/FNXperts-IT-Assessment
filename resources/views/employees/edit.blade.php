<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center space-x-4">
            <a href="{{ route('employees.index') }}" class="text-gray-400 hover:text-indigo-600 transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
            </a>
            <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
                {{ __('Edit Employee') }}: <span class="text-indigo-600">{{ $employee->first_name }} {{ $employee->last_name }}</span>
            </h2>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-xl border border-gray-100">
                <div class="p-8">
                    <form action="{{ route('employees.update', $employee) }}" method="POST" class="space-y-6">
                        @csrf
                        @method('PUT')

                        <!-- Personal Information Section -->
                        <div>
                            <h3 class="text-lg font-medium text-gray-900 border-b border-gray-100 pb-2 mb-4">{{ __('Personal Information') }}</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <!-- First Name -->
                                <div>
                                    <x-input-label for="first_name" :value="__('First Name')" class="text-xs uppercase font-bold text-gray-500 tracking-wider" />
                                    <x-text-input id="first_name" class="block mt-1 w-full border-gray-200 focus:border-indigo-500 focus:ring-indigo-500 rounded-lg shadow-sm" type="text" name="first_name" :value="old('first_name', $employee->first_name)" required autofocus />
                                    <x-input-error :messages="$errors->get('first_name')" class="mt-2" />
                                </div>

                                <!-- Last Name -->
                                <div>
                                    <x-input-label for="last_name" :value="__('Last Name')" class="text-xs uppercase font-bold text-gray-500 tracking-wider" />
                                    <x-text-input id="last_name" class="block mt-1 w-full border-gray-200 focus:border-indigo-500 focus:ring-indigo-500 rounded-lg shadow-sm" type="text" name="last_name" :value="old('last_name', $employee->last_name)" required />
                                    <x-input-error :messages="$errors->get('last_name')" class="mt-2" />
                                </div>
                            </div>
                        </div>

                        <!-- Employment Section -->
                        <div class="pt-4">
                            <h3 class="text-lg font-medium text-gray-900 border-b border-gray-100 pb-2 mb-4">{{ __('Employment Details') }}</h3>
                            <div>
                                <x-input-label for="company_id" :value="__('Company')" class="text-xs uppercase font-bold text-gray-500 tracking-wider" />
                                <div class="mt-1 relative">
                                    <select id="company_id" name="company_id" class="block w-full border-gray-200 focus:border-indigo-500 focus:ring-indigo-500 rounded-lg shadow-sm pl-3 pr-10 py-2 text-base sm:text-sm appearance-none">
                                        <option value="">{{ __('Select a Company') }}</option>
                                        @foreach($companies as $company)
                                            <option value="{{ $company->id }}" {{ old('company_id', $employee->company_id) == $company->id ? 'selected' : '' }}>
                                                {{ $company->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-700">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                        </svg>
                                    </div>
                                </div>
                                <x-input-error :messages="$errors->get('company_id')" class="mt-2" />
                            </div>
                        </div>

                        <!-- Contact Details Section -->
                        <div class="pt-4">
                            <h3 class="text-lg font-medium text-gray-900 border-b border-gray-100 pb-2 mb-4">{{ __('Contact Details') }}</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <!-- Email -->
                                <div>
                                    <x-input-label for="email" :value="__('Email Address')" class="text-xs uppercase font-bold text-gray-500 tracking-wider" />
                                    <x-text-input id="email" class="block mt-1 w-full border-gray-200 focus:border-indigo-500 focus:ring-indigo-500 rounded-lg shadow-sm" type="email" name="email" :value="old('email', $employee->email)" />
                                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                                </div>

                                <!-- Phone -->
                                <div>
                                    <x-input-label for="phone" :value="__('Phone Number')" class="text-xs uppercase font-bold text-gray-500 tracking-wider" />
                                    <x-text-input id="phone" class="block mt-1 w-full border-gray-200 focus:border-indigo-500 focus:ring-indigo-500 rounded-lg shadow-sm" type="text" name="phone" :value="old('phone', $employee->phone)" />
                                    <x-input-error :messages="$errors->get('phone')" class="mt-2" />
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center justify-end pt-6 border-t border-gray-100">
                            <a href="{{ route('employees.index') }}" class="text-sm font-bold text-gray-500 hover:text-gray-700 transition-colors uppercase tracking-wider mr-6">
                                {{ __('Cancel') }}
                            </a>
                            <x-primary-button class="px-8 py-3 bg-indigo-600 hover:bg-indigo-700 rounded-lg">
                                {{ __('Save Changes') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
