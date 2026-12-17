<x-layout title="New invoice">
    @if ($customers->isEmpty())
        <p>You need a customer first.
            <a href="{{ route('customers.create') }}" class="font-medium text-indigo-600 hover:underline">Add one</a></p>
    @else
        @php
            $rows = old('items', [['description' => '', 'quantity' => 1, 'unit_price' => '']]);
            $input = 'rounded-lg border border-slate-300 px-3 py-2 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200';
        @endphp

        <div class="mx-auto max-w-3xl rounded-xl bg-white p-8 shadow">
            <h1 class="mb-6 text-2xl font-bold">New invoice</h1>

            @if ($errors->any())
                <ul class="mb-6 list-disc rounded-lg bg-red-50 p-4 pl-8 text-sm text-red-700">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            @endif

            <form action="{{ route('invoices.store') }}" method="POST" class="space-y-6">
                @csrf

                <div>
                    <label for="customer_id" class="block text-sm font-medium">Customer</label>
                    <select id="customer_id" name="customer_id" class="mt-1 w-full {{ $input }}">
                        <option value="">Choose...</option>
                        @foreach ($customers as $customer)
                            <option value="{{ $customer->id }}" @selected(old('customer_id') == $customer->id)>
                                {{ $customer->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <x-field name="issue_date" label="Issue date" type="date" :value="now()->toDateString()" />
                    <x-field name="due_date" label="Due date" type="date" :value="now()->addDays(14)->toDateString()" />
                </div>

                <div>
                    <h2 class="mb-2 text-sm font-medium">Items</h2>
                    <div id="items" data-count="{{ count($rows) }}" class="space-y-2">
                        @foreach ($rows as $i => $row)
                            <div class="item-row flex gap-2">
                                <input type="text" name="items[{{ $i }}][description]" value="{{ $row['description'] ?? '' }}"
                                       placeholder="Description" class="flex-1 {{ $input }}">
                                <input type="number" name="items[{{ $i }}][quantity]" value="{{ $row['quantity'] ?? 1 }}"
                                       min="1" class="w-20 {{ $input }}">
                                <input type="number" name="items[{{ $i }}][unit_price]" value="{{ $row['unit_price'] ?? '' }}"
                                       min="0" step="0.01" placeholder="Price (₦)" class="w-36 {{ $input }}">
                                <button type="button" class="remove-item text-sm text-red-600 hover:underline">Remove</button>
                            </div>
                        @endforeach
                    </div>
                    <button type="button" id="add-item" class="mt-3 text-sm font-medium text-indigo-600 hover:underline">
                        + Add item
                    </button>
                </div>

                <div>
                    <label for="notes" class="block text-sm font-medium">Notes</label>
                    <textarea id="notes" name="notes" rows="3" class="mt-1 w-full {{ $input }}">{{ old('notes') }}</textarea>
                </div>

                <div class="flex items-center gap-4">
                    <button type="submit"
                            class="rounded-lg bg-indigo-600 px-4 py-2 font-semibold text-white hover:bg-indigo-700">Save invoice</button>
                    <a href="{{ route('invoices.index') }}" class="text-sm text-slate-500 hover:underline">Cancel</a>
                </div>
            </form>
        </div>

        <script>
            const itemsBox = document.getElementById('items');
            let index = Number(itemsBox.dataset.count);
            const inputClass = 'rounded-lg border border-slate-300 px-3 py-2 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200';

            document.getElementById('add-item').addEventListener('click', () => {
                const row = document.createElement('div');
                row.className = 'item-row flex gap-2';
                row.innerHTML = `
                    <input type="text" name="items[${index}][description]" placeholder="Description" class="flex-1 ${inputClass}">
                    <input type="number" name="items[${index}][quantity]" value="1" min="1" class="w-20 ${inputClass}">
                    <input type="number" name="items[${index}][unit_price]" min="0" step="0.01" placeholder="Price (₦)" class="w-36 ${inputClass}">
                    <button type="button" class="remove-item text-sm text-red-600 hover:underline">Remove</button>
                `;
                itemsBox.appendChild(row);
                index++;
            });

            itemsBox.addEventListener('click', (e) => {
                if (e.target.classList.contains('remove-item')) {
                    e.target.closest('.item-row').remove();
                }
            });
        </script>
    @endif
</x-layout>