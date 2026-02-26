<x-app-layout>
    <div class="department grid grid-cols-1 gap-4 px-9 bg-white">
        <div class="dephead flex justify-between pt-3">
            <h1 class="text-lg px-4 pt-4 font-bold">Department</h1>
            <button class="py-2 flex-none px-4 bg-green-500 hover:bg-green-300 rounded-md">
                <a class="text-white" href="{{ route('departments.create') }}">+ Add Department</a>
            </button>
        </div>
        <table class="table border-collapse pt-4 px-8  w-full">
            <thead class="bg-white">
                <tr class="text-left rounded-md">
                    <th class="p-3">ID</th>
                    <th>Departments</th>
                    <th>Description</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($departments as $item)
                    <tr class="even:bg-white odd:bg-gray-100">
                        <td class="p-3">{{ $item->id }}</td>
                        <td>{{ $item->name }}</td>
                        <td>{{ Str::limit($item->description, 50) }}</td>
                        <td>
                            <button class="view px-2 bg-yellow-300 text-white rounded-md">
                                <a href="">View</a>
                            </button>
                            <button class="bg-lime-500 px-3 text-white rounded-md">
                                <a href="">Edit</a>
                            </button>
                            <button class="delete bg-red-400 text-white px-3 rounded-md">
                                <a href="">Delete</a>
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-4 text-center bg-white">
                            No departments found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-app-layout>

