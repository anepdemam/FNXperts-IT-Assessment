<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center space-x-4">
            <a href="{{ route('companies.index') }}" class="text-gray-400 hover:text-indigo-600 transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
            </a>
            <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
                {{ __('Edit Company') }}: <span class="text-indigo-600">{{ $company->name }}</span>
            </h2>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-xl border border-gray-100">
                <div class="p-8">
                    <form action="{{ route('companies.update', $company) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                        @csrf
                        @method('PUT')

                        <!-- General Information Section -->
                        <div>
                            <h3 class="text-lg font-medium text-gray-900 border-b border-gray-100 pb-2 mb-4">{{ __('General Information') }}</h3>
                            <div class="grid grid-cols-1 gap-6">
                                <!-- Name -->
                                <div>
                                    <x-input-label for="name" :value="__('Company Name')" class="text-xs uppercase font-bold text-gray-500 tracking-wider" />
                                    <x-text-input id="name" class="block mt-1 w-full border-gray-200 focus:border-indigo-500 focus:ring-indigo-500 rounded-lg shadow-sm" type="text" name="name" :value="old('name', $company->name)" required autofocus />
                                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                                </div>

                                <!-- Address -->
                                <div>
                                    <x-input-label for="address" :value="__('Address')" class="text-xs uppercase font-bold text-gray-500 tracking-wider" />
                                    <x-text-input id="address" class="block mt-1 w-full border-gray-200 focus:border-indigo-500 focus:ring-indigo-500 rounded-lg shadow-sm" type="text" name="address" :value="old('address', $company->address)" />
                                    <x-input-error :messages="$errors->get('address')" class="mt-2" />
                                </div>
                            </div>
                        </div>

                        <!-- Contact & Identity Section -->
                        <div class="pt-4">
                            <h3 class="text-lg font-medium text-gray-900 border-b border-gray-100 pb-2 mb-4">{{ __('Contact & Identity') }}</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <!-- Email -->
                                <div>
                                    <x-input-label for="email" :value="__('Email Address')" class="text-xs uppercase font-bold text-gray-500 tracking-wider" />
                                    <x-text-input id="email" class="block mt-1 w-full border-gray-200 focus:border-indigo-500 focus:ring-indigo-500 rounded-lg shadow-sm" type="email" name="email" :value="old('email', $company->email)" />
                                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                                </div>

                                <!-- Website -->
                                <div>
                                    <x-input-label for="website" :value="__('Website URL')" class="text-xs uppercase font-bold text-gray-500 tracking-wider" />
                                    <x-text-input id="website" class="block mt-1 w-full border-gray-200 focus:border-indigo-500 focus:ring-indigo-500 rounded-lg shadow-sm" type="text" name="website" :value="old('website', $company->website)" />
                                    <x-input-error :messages="$errors->get('website')" class="mt-2" />
                                </div>
                            </div>

                            <!-- Logo -->
                            <div class="mt-6">
                                <x-input-label for="logo" :value="__('Company Logo')" class="text-xs uppercase font-bold text-gray-500 tracking-wider" />
                                <div class="mt-2 flex items-center space-x-6">
                                    <div class="shrink-0">
                                        @if($company->logo)
                                            <img class="h-16 w-16 object-cover rounded-lg shadow-sm border border-gray-100" src="{{ $company->logo_url }}" alt="{{ $company->name }}">
                                        @else
                                            <div class="h-16 w-16 bg-gray-50 rounded-lg border-2 border-dashed border-gray-200 flex items-center justify-center">
                                                <svg class="h-8 w-8 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                                </svg>
                                            </div>
                                        @endif
                                    </div>
                                    <label class="block cursor-pointer">
                                        <span class="sr-only">Choose logo</span>
                                        <input type="file" name="logo" id="logo" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 transition-colors" accept="image/*" />
                                    </label>
                                </div>
                                <p class="mt-2 text-xs text-gray-500 italic">{{ __('Leave blank to keep existing logo. Minimum: 100x100px.') }}</p>
                                <x-input-error :messages="$errors->get('logo')" class="mt-2" />
                            </div>
                        </div>

                        <div class="flex items-center justify-end pt-6 border-t border-gray-100">
                            <a href="{{ route('companies.index') }}" class="text-sm font-bold text-gray-500 hover:text-gray-700 transition-colors uppercase tracking-wider mr-6">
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
