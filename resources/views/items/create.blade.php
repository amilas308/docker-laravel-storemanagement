<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Create Item
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            {{-- Validation Errors --}}
            @if ($errors->any())
                <div class="mb-4 p-4 bg-red-100 text-red-700 rounded">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="bg-white shadow-md rounded-lg p-6">

                <form action="{{ route('items.store') }}" method="POST">
                    @csrf

                    {{-- Item Name --}}
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">
                            Item Name
                        </label>
                        <input type="text"
                               name="name"
                               value="{{ old('name') }}"
                               required
                               class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                    </div>

                    {{-- Item Code --}}
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">
                            Item Code
                        </label>
                        <input type="text"
                               name="code"
                               value="{{ old('code') }}"
                               required
                               class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                    </div>

                    {{-- Quantity --}}
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">
                            Initial Quantity
                        </label>
                        <input type="number"
                               name="quantity"
                               value="{{ old('quantity', 0) }}"
                               min="0"
                               required
                               class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                    </div>

                    {{-- Department --}}
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">
                            Department
                        </label>
                        <select name="department_id"
                                required
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                            <option value="">-- Select Department --</option>
                            @foreach ($departments as $department)
                                <option value="{{ $department->id }}"
                                    {{ old('department_id') == $department->id ? 'selected' : '' }}>
                                    {{ $department->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Description --}}
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">
                            Description (Optional)
                        </label>
                        <textarea name="description"
                                  rows="3"
                                  class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">{{ old('description') }}</textarea>
                    </div>

                    {{-- Buttons --}}
                    <div class="flex justify-end">
                        <a href="{{ route('items.index') }}"
                           class="mr-3 px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600">
                            Cancel
                        </a>

                        <button type="submit"
                                class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                            Create Item
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>
</x-app-layout>
