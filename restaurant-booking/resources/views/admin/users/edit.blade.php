<x-admin-layout>
    <x-slot name="header">Edit User: {{ $user->name }}</x-slot>

    <div class="max-w-2xl mx-auto space-y-6">
        <div class="flex items-center justify-between mb-2">
            <h2 class="text-xl font-bold text-gray-800">Edit User</h2>
            <a href="{{ route('admin.users.index') }}"
                class="text-sm text-gray-500 hover:text-gray-700 flex items-center gap-1">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Back to Users
            </a>
        </div>

        <!-- Profile Update -->
        <form action="{{ route('admin.users.update', $user) }}" method="POST"
            class="bg-white rounded-xl shadow-sm border border-gray-100 p-8 space-y-5">
            @csrf @method('PUT')
            <h3 class="text-sm font-semibold text-gray-700 border-b pb-3">Account Details</h3>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                    class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-ethio-gold focus:border-ethio-gold text-sm">
                @error('name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                    class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-ethio-gold focus:border-ethio-gold text-sm">
                @error('email') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Role</label>
                <select name="role" required
                    class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-ethio-gold focus:border-ethio-gold text-sm">
                    <option value="STAFF" {{ old('role', $user->role) == 'STAFF' ? 'selected' : '' }}>Staff</option>
                    <option value="ADMIN" {{ old('role', $user->role) == 'ADMIN' ? 'selected' : '' }}>Admin</option>
                    @if(auth()->user()->isSuperAdmin())
                        <option value="SUPER_ADMIN" {{ old('role', $user->role) == 'SUPER_ADMIN' ? 'selected' : '' }}>Super
                            Admin</option>
                    @endif
                </select>
            </div>
            <div class="flex justify-end">
                <button type="submit"
                    class="px-5 py-2.5 bg-ethio-maroon text-white text-sm font-medium rounded-lg hover:bg-red-800 transition">Save
                    Changes</button>
            </div>
        </form>

        <!-- Reset Password -->
        <form action="{{ route('admin.users.reset-password', $user) }}" method="POST"
            class="bg-white rounded-xl shadow-sm border border-gray-100 p-8 space-y-5">
            @csrf
            <h3 class="text-sm font-semibold text-gray-700 border-b pb-3">Reset Password</h3>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">New Password</label>
                    <input type="password" name="password" required
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-ethio-gold focus:border-ethio-gold text-sm">
                    @error('password') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Confirm Password</label>
                    <input type="password" name="password_confirmation" required
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-ethio-gold focus:border-ethio-gold text-sm">
                </div>
            </div>
            <div class="flex justify-end">
                <button type="submit"
                    class="px-5 py-2.5 bg-ethio-dark text-white text-sm font-medium rounded-lg hover:bg-black transition">Reset
                    Password</button>
            </div>
        </form>
    </div>
</x-admin-layout>