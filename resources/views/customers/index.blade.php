<x-layout title="Customers">
    <div class="mb-6 flex items-center justify-between">
        <h1 class="text-2xl font-bold">Customers</h1>
        <a href="{{ route('customers.create') }}"
           class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">Add customer</a>
    </div>

    @if ($customers->isEmpty())
        <p class="text-slate-500">No customers yet.</p>
    @else
        <div class="overflow-hidden rounded-xl bg-white shadow">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-100 text-slate-600">
                    <tr>
                        <th class="px-4 py-3">Name</th>
                        <th class="px-4 py-3">Contact</th>
                        <th class="px-4 py-3">Address</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($customers as $customer)
                        <tr>
                            <td class="px-4 py-3 font-medium">{{ $customer->name }}</td>
                            <td class="px-4 py-3">{{ $customer->email }}<br>{{ $customer->phone }}</td>
                            <td class="px-4 py-3">{{ $customer->address }}</td>
                            <td class="px-4 py-3 text-right">
                                <a href="{{ route('customers.edit', $customer) }}"
                                   class="font-medium text-indigo-600 hover:underline">Edit</a>

                                <form action="{{ route('customers.destroy', $customer) }}" method="POST"
                                      onsubmit="return confirm('Delete this customer?')" class="ml-3 inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="font-medium text-red-600 hover:underline">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</x-layout>