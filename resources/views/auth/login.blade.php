<x-layout title="Log in">
    <div class="mx-auto max-w-md rounded-xl bg-white p-8 shadow">
        <h1 class="mb-6 text-2xl font-bold">Log in</h1>

        <form action="{{ route('login.store') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label for="email" class="block text-sm font-medium">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}"
                       class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
                @error('email') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="password" class="block text-sm font-medium">Password</label>
                <input type="password" id="password" name="password"
                       class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
            </div>

            <label class="flex items-center gap-2 text-sm">
                <input type="checkbox" name="remember" class="rounded border-slate-300"> Keep me logged in
            </label>

            <button type="submit"
                    class="w-full rounded-lg bg-indigo-600 px-4 py-2 font-semibold text-white hover:bg-indigo-700">
                Log in
            </button>
        </form>

        <p class="mt-6 text-center text-sm text-slate-600">
            New here? <a href="{{ route('register') }}" class="font-medium text-indigo-600 hover:underline">Create an account</a>
        </p>
    </div>
</x-layout>