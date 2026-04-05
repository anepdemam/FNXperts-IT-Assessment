<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Company Details') }}: {{ $company->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white border rounded-lg shadow-sm">
                <div class="p-4 border-b">
                    <h3 class="text-lg font-semibold">{{ __('Company Details') }}: {{ $company->name }}</h3>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Information</h3>
                            <div class="space-y-3">
                                <div>
                                    <span class="text-sm font-bold text-gray-500 uppercase">Name:</span>
                                    <p class="text-sm text-gray-900">{{ $company->name }}</p>
                                </div>
                                <div>
                                    <span class="text-sm font-bold text-gray-500 uppercase">Address:</span>
                                    <p class="text-sm text-gray-900">{{ $company->address ?: '-' }}</p>
                                </div>
                                <div>
                                    <span class="text-sm font-bold text-gray-500 uppercase">Email:</span>
                                    <p class="text-sm text-gray-900">{{ $company->email ?: '-' }}</p>
                                </div>
                                <div>
                                    <span class="text-sm font-bold text-gray-500 uppercase">Website:</span>
                                    <p class="text-sm text-gray-900">
                                        @if($company->website)
                                            <a href="{{ $company->website }}" target="_blank" class="text-indigo-600 hover:text-indigo-900">{{ $company->website }}</a>
                                        @else
                                            -
                                        @endif
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div>
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Logo</h3>
                            <div class="flex items-center justify-center p-4 bg-gray-50 rounded-lg border border-dashed border-gray-300">
                                @if($company->logo)
                                    <img src="{{ Storage::url($company->logo) }}" alt="Logo" class="max-h-48 rounded shadow-sm">
                                @else
                                    <p class="text-gray-400">No logo available</p>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="mt-8 border-t pt-8">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg font-medium text-gray-900">Employees ({{ $company->employees_count }})</h3>
                        </div>
                        <div class="border rounded-lg overflow-hidden">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50 text-gray-700">
                                    <tr>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-bold uppercase tracking-wider border-r">Name</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-bold uppercase tracking-wider border-r">Email</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-bold uppercase tracking-wider">Phone</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @forelse ($company->employees as $employee)
                                        <tr>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 border-r">
                                                {{ $employee->first_name }} {{ $employee->last_name }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 border-r">
                                                {{ $employee->email ?: '-' }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                {{ $employee->phone ?: '-' }}
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3" class="px-6 py-4 text-center text-sm text-gray-500">
                                                No employees linked to this company.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="mt-8 flex items-center justify-end space-x-3">
                        <a href="{{ route('companies.index') }}" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:opacity-25 transition ease-in-out duration-150">
                            Back
                        </a>
                        <a href="{{ route('companies.edit', $company->id) }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                            Edit
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
