<x-layout title="Edit customer">
    <div class="mx-auto max-w-lg rounded-xl bg-white p-8 shadow">
        <h1 class="mb-6 text-2xl font-bold">Edit customer</h1>

        <form action="{{ route('customers.update', $customer) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <x-field name="name" label="Name" :value="$customer->name" />
            <x-field name="email" label="Email" type="email" :value="$customer->email" />
            <x-field name="phone" label="Phone" :value="$customer->phone" />

            <div>
                <label for="address" class="block text-sm font-medium">Address</label>
                <textarea id="address" name="address" rows="3"
                          class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">{{ old('address', $customer->address) }}</textarea>
                @error('address') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div class="flex items-center gap-4">
                <button type="submit"
                        class="rounded-lg bg-indigo-600 px-4 py-2 font-semibold text-white hover:bg-indigo-700">Save changes</button>
                <a href="{{ route('customers.index') }}" class="text-sm text-slate-500 hover:underline">Cancel</a>
            </div>
        </form>
    </div>
</x-layout>