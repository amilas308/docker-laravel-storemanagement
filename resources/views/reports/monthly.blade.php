<x-app-layout>
    <div class="max-w-7xl mx-auto py-6">

        <div class="flex justify-between mb-4">
            <h2 class="text-xl font-semibold">
                Monthly Report - {{ $month }}/{{ $year }}
            </h2>
            <div class="space-x-2">
                <a href="{{ route('reports.download', ['month'=>$month,'year'=>$year]) }}"
                class="bg-green-600 text-white px-4 py-2 rounded">
                    Export Word
                </a>
                <button onclick="window.print()"
                        class="bg-blue-600 text-white px-4 py-2 rounded">
                    Print
                </button>
            </div>
        </div>

        <div class="bg-white shadow rounded overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-100">
                    <tr>
                    <th class="px-6 py-3">Date</th>
                    <th class="px-6 py-3">Item</th>
                    <th class="px-6 py-3">Department</th>
                    <th class="px-6 py-3">Type</th>
                    <th class="px-6 py-3">Quantity</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($transactions as $trx)
                        <tr>
                            <td class="px-6 py-4">{{ $trx->created_at->format('d-m-Y') }}</td>
                            <td class="px-6 py-4">{{ $trx->item->name }}</td>
                            <td class="px-6 py-4">{{ $trx->department->name ?? '-' }}</td>
                            <td class="px-6 py-4 uppercase">{{ $trx->type }}</td>
                            <td class="px-6 py-4">{{ $trx->quantity }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>

