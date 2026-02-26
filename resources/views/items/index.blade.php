<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Items
            </h2>

            <a href="{{ route('items.create') }}"
               class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">
                + Add Item
            </a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Success Message --}}
            @if (session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-700 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white shadow-md rounded-lg overflow-hidden">

                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-sm font-medium text-gray-500">#</th>
                            <th class="px-6 py-3 text-left text-sm font-medium text-gray-500">Item Name</th>
                            <th class="px-6 py-3 text-left text-sm font-medium text-gray-500">Code</th>
                            <th class="px-6 py-3 text-left text-sm font-medium text-gray-500">Department</th>
                            <th class="px-6 py-3 text-left text-sm font-medium text-gray-500">Quantity</th>
                            <th class="px-6 py-3 text-left text-sm font-medium text-gray-500">Actions</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-200">
                        @forelse ($items as $index => $item)
                            <tr class="hover:bg-gray-50">

                                {{-- Row Number --}}
                                <td class="px-6 py-4 text-sm text-gray-700">
                                    {{ $index + 1 }}
                                </td>

                                {{-- Item Name --}}
                                <td class="px-6 py-4 text-sm font-medium text-gray-900">
                                    {{ $item->name }}
                                </td>

                                {{-- Code --}}
                                <td class="px-6 py-4 text-sm text-gray-700">
                                    {{ $item->code }}
                                </td>

                                {{-- Department --}}
                                <td class="px-6 py-4 text-sm text-gray-700">
                                    {{ $item->department->name ?? '-' }}
                                </td>

                                {{-- Quantity with badge --}}
                                <td class="px-6 py-4 text-sm">
                                    @if ($item->quantity <= 5)
                                        <span class="px-2 py-1 text-xs font-semibold bg-red-100 text-red-700 rounded">
                                            {{ $item->quantity }} (Low)
                                        </span>
                                    @else
                                        <span class="px-2 py-1 text-xs font-semibold bg-green-100 text-green-700 rounded">
                                            {{ $item->quantity }}
                                        </span>
                                    @endif
                                </td>

                                {{-- Actions --}}
                                <td class="px-6 py-4 text-sm">

                                    <div class="flex space-x-2">

                                        {{-- Edit --}}
                                        <a href="{{ route('items.edit', $item->id) }}"
                                           class="px-3 py-1 bg-blue-500 text-white text-xs rounded hover:bg-blue-600">
                                            Edit
                                        </a>

                                        {{-- Delete --}}
                                        <form action="{{ route('items.destroy', $item->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Are you sure?');">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="px-3 py-1 bg-red-500 text-white text-xs rounded hover:bg-red-600">
                                                Delete
                                            </button>
                                        </form>

                                    </div>

                                </td>

                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-4 text-center text-gray-500">
                                    No items found.
                                </td>
                            </tr>
                        @endforelse

                    </tbody>
                </table>

            </div>
        </div>
    </div>
</x-app-layout>
