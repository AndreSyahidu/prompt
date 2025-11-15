<x-app-layout>
    @section('title', 'Profile Settings')

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <!-- Profile Information -->
            <div class="card">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-6">Informasi Profil</h2>

                <form method="POST" action="{{ route('profile.update') }}">
                    @csrf
                    @method('PATCH')

                    <div class="space-y-6">
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                Nama
                            </label>
                            <input
                                type="text"
                                name="name"
                                id="name"
                                value="{{ old('name', $user->name) }}"
                                required
                                class="mt-1 block w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-blue-500 focus:ring-blue-500">
                            @error('name')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                Email
                            </label>
                            <input
                                type="email"
                                name="email"
                                id="email"
                                value="{{ old('email', $user->email) }}"
                                required
                                class="mt-1 block w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-blue-500 focus:ring-blue-500">
                            @error('email')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror

                            @if ($user->isDirty('email'))
                                <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">
                                    Email Anda belum terverifikasi.
                                </p>
                            @endif
                        </div>

                        <div class="flex items-center gap-4">
                            <button type="submit" class="btn-primary">
                                Simpan Perubahan
                            </button>

                            @if (session('status') === 'profile-updated')
                                <p class="text-sm text-green-600">Tersimpan.</p>
                            @endif
                        </div>
                    </div>
                </form>
            </div>

            <!-- Update Password -->
            <div class="card">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-6">Update Password</h2>

                <form method="POST" action="{{ route('password.update') }}">
                    @csrf
                    @method('PUT')

                    <div class="space-y-6">
                        <div>
                            <label for="current_password" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                Password Saat Ini
                            </label>
                            <input
                                type="password"
                                name="current_password"
                                id="current_password"
                                required
                                class="mt-1 block w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-blue-500 focus:ring-blue-500">
                            @error('current_password')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="password" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                Password Baru
                            </label>
                            <input
                                type="password"
                                name="password"
                                id="password"
                                required
                                class="mt-1 block w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-blue-500 focus:ring-blue-500">
                            @error('password')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="password_confirmation" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                Konfirmasi Password Baru
                            </label>
                            <input
                                type="password"
                                name="password_confirmation"
                                id="password_confirmation"
                                required
                                class="mt-1 block w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-blue-500 focus:ring-blue-500">
                        </div>

                        <div class="flex items-center gap-4">
                            <button type="submit" class="btn-primary">
                                Update Password
                            </button>

                            @if (session('status') === 'password-updated')
                                <p class="text-sm text-green-600">Password berhasil diupdate.</p>
                            @enderror
                        </div>
                    </div>
                </form>
            </div>

            <!-- Delete Account -->
            <div class="card border-2 border-red-200 dark:border-red-900">
                <h2 class="text-lg font-semibold text-red-600 dark:text-red-400 mb-6">Delete Account</h2>
                <p class="text-sm text-gray-600 dark:text-gray-400 mb-4">
                    Setelah akun Anda dihapus, semua data dan resource akan dihapus permanen.
                </p>

                <form method="POST" action="{{ route('profile.destroy') }}" onsubmit="return confirm('Anda yakin ingin menghapus akun? Tindakan ini tidak dapat dibatalkan.');">
                    @csrf
                    @method('DELETE')

                    <div class="space-y-6">
                        <div>
                            <label for="password" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                Konfirmasi dengan Password
                            </label>
                            <input
                                type="password"
                                name="password"
                                id="password"
                                required
                                class="mt-1 block w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-red-500 focus:ring-red-500">
                            @error('password', 'userDeletion')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <button type="submit" class="btn-secondary bg-red-600 hover:bg-red-700 text-white">
                            Hapus Akun
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
