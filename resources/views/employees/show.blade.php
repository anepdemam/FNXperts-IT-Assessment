<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Employee Details') }}: {{ $employee->first_name }} {{ $employee->last_name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white border rounded-lg shadow-sm">
                <div class="p-4 border-b">
                    <h3 class="text-lg font-semibold">{{ __('Employee Details') }}: {{ $employee->first_name }} {{ $employee->last_name }}</h3>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="max-w-xl">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Personal Information</h3>
                            <div class="space-y-3">
                                <div>
                                    <span class="text-sm font-bold text-gray-500 uppercase">First Name:</span>
                                    <p class="text-sm text-gray-900 font-medium">{{ $employee->first_name }}</p>
                                </div>
                                <div>
                                    <span class="text-sm font-bold text-gray-500 uppercase">Last Name:</span>
                                    <p class="text-sm text-gray-900 font-medium">{{ $employee->last_name }}</p>
                                </div>
                                <div>
                                    <span class="text-sm font-bold text-gray-500 uppercase">Email:</span>
                                    <p class="text-sm text-gray-900">{{ $employee->email ?: '-' }}</p>
                                </div>
                                <div>
                                    <span class="text-sm font-bold text-gray-500 uppercase">Phone:</span>
                                    <p class="text-sm text-gray-900">{{ $employee->phone ?: '-' }}</p>
                                </div>
                            </div>
                        </div>
                        <div class="max-w-xl">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Employment</h3>
                            <div class="space-y-3">
                                <div>
                                    <span class="text-sm font-bold text-gray-500 uppercase">Company:</span>
                                    @if($employee->company)
                                        <div class="mt-1 flex items-center space-x-3 p-3 bg-gray-50 rounded-lg border border-gray-200">
                                            @if($employee->company->logo)
                                                <img src="{{ Storage::url($employee->company->logo) }}" alt="Logo" class="h-12 w-12 object-cover rounded shadow-sm">
                                            @endif
                                            <div>
                                                <a href="{{ route('companies.show', $employee->company->id) }}" class="text-indigo-600 hover:text-indigo-900 font-bold block">
                                                    {{ $employee->company->name }}
                                                </a>
                                                <span class="text-xs text-gray-500">{{ $employee->company->email ?: 'No email' }}</span>
                                            </div>
                                        </div>
                                    @else
                                        <p class="text-sm text-gray-400 italic">No company linked</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-8 flex items-center justify-end space-x-3 pt-6 border-t border-gray-100">
                        <a href="{{ route('employees.index') }}" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:opacity-25 transition ease-in-out duration-150">
                            Back
                        </a>
                        <a href="{{ route('employees.edit', $employee->id) }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                            Edit
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
