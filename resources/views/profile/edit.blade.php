
<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-xs font-bold uppercase tracking-[0.2em] text-blue-600">
                Account Settings
            </p>
            <h2 class="mt-2 text-2xl font-bold tracking-tight text-slate-900">
                Pengaturan Profil
            </h2>
            <p class="mt-1 text-sm text-slate-500">
                Kelola informasi akun dan keamanan password.
            </p>
        </div>
    </x-slot>

    <div class="min-h-screen bg-[#F5F5F2] px-5 py-10 sm:px-8 lg:px-10">
        <div class="mx-auto max-w-4xl">

            @if (session('success'))
                <div class="mb-8 border-l-4 border-blue-600 bg-white px-5 py-4 text-sm text-slate-700">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Account information --}}
            <section class="mb-12">
                <div class="flex items-center gap-4 border-b border-slate-200 pb-7">
                    <div class="flex h-14 w-14 items-center justify-center rounded-full bg-[#17243B] text-xl font-bold text-white">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>

                    <div>
                        <h3 class="text-lg font-bold text-slate-900">
                            {{ Auth::user()->name }}
                        </h3>
                        <p class="text-sm text-slate-500">
                            {{ Auth::user()->email }}
                        </p>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-8 pt-8 md:grid-cols-[1fr_2fr]">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-[0.18em] text-blue-600">
                            Personal Information
                        </p>
                        <h3 class="mt-2 text-lg font-bold text-slate-900">
                            Informasi Pribadi
                        </h3>
                        <p class="mt-2 text-sm leading-6 text-slate-500">
                            Perbarui nama dan alamat email yang digunakan pada akun Taskify.
                        </p>
                    </div>

                    <div>
                        @if ($errors->any() && !$errors->has('current_password') && !$errors->has('password'))
                            <div class="mb-6 border-l-4 border-red-500 bg-red-50 px-5 py-4 text-sm text-red-700">
                                <p class="mb-2 font-semibold">Periksa kembali data kamu:</p>
                                <ul class="list-inside list-disc space-y-1">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('profile.update') }}" method="POST">
                            @csrf
                            @method('PATCH')

                            <div class="mb-6">
                                <label for="name" class="mb-2 block text-sm font-semibold text-slate-700">
                                    Nama Lengkap
                                </label>
                                <input
                                    type="text"
                                    name="name"
                                    id="name"
                                    value="{{ old('name', Auth::user()->name) }}"
                                    required
                                    class="w-full border-0 border-b border-slate-300 bg-transparent px-0 py-3 text-sm text-slate-900 focus:border-blue-600 focus:ring-0"
                                >
                                @error('name')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="mb-8">
                                <label for="email" class="mb-2 block text-sm font-semibold text-slate-700">
                                    Alamat Email
                                </label>
                                <input
                                    type="email"
                                    name="email"
                                    id="email"
                                    value="{{ old('email', Auth::user()->email) }}"
                                    required
                                    class="w-full border-0 border-b border-slate-300 bg-transparent px-0 py-3 text-sm text-slate-900 focus:border-blue-600 focus:ring-0"
                                >
                                @error('email')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="flex justify-end border-t border-slate-200 pt-5">
                                <button
                                    type="submit"
                                    class="bg-[#17243B] px-6 py-3 text-sm font-semibold text-white transition hover:bg-blue-700"
                                >
                                    Simpan Perubahan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </section>

            {{-- Password settings --}}
            <section class="border-t border-slate-200 pt-10">
                <div class="grid grid-cols-1 gap-8 md:grid-cols-[1fr_2fr]">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-[0.18em] text-orange-600">
                            Security
                        </p>
                        <h3 class="mt-2 text-lg font-bold text-slate-900">
                            Keamanan Password
                        </h3>
                        <p class="mt-2 text-sm leading-6 text-slate-500">
                            Perbarui password untuk menjaga keamanan akun kamu.
                        </p>
                    </div>

                    <div>
                        <form action="{{ route('profile.password') }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="mb-6">
                                <label for="current_password" class="mb-2 block text-sm font-semibold text-slate-700">
                                    Password Saat Ini
                                </label>
                                <input
                                    type="password"
                                    name="current_password"
                                    id="current_password"
                                    required
                                    autocomplete="current-password"
                                    class="w-full border-0 border-b border-slate-300 bg-transparent px-0 py-3 text-sm text-slate-900 focus:border-blue-600 focus:ring-0"
                                >
                                @error('current_password')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="mb-6">
                                <label for="password" class="mb-2 block text-sm font-semibold text-slate-700">
                                    Password Baru
                                </label>
                                <input
                                    type="password"
                                    name="password"
                                    id="password"
                                    required
                                    autocomplete="new-password"
                                    class="w-full border-0 border-b border-slate-300 bg-transparent px-0 py-3 text-sm text-slate-900 focus:border-blue-600 focus:ring-0"
                                >
                                @error('password')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="mb-8">
                                <label for="password_confirmation" class="mb-2 block text-sm font-semibold text-slate-700">
                                    Konfirmasi Password Baru
                                </label>
                                <input
                                    type="password"
                                    name="password_confirmation"
                                    id="password_confirmation"
                                    required
                                    autocomplete="new-password"
                                    class="w-full border-0 border-b border-slate-300 bg-transparent px-0 py-3 text-sm text-slate-900 focus:border-blue-600 focus:ring-0"
                                >
                            </div>

                            <div class="flex justify-end border-t border-slate-200 pt-5">
                                <button
                                    type="submit"
                                    class="bg-[#17243B] px-6 py-3 text-sm font-semibold text-white transition hover:bg-blue-700"
                                >
                                    Perbarui Password
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </section>

        </div>
    </div>
</x-app-layout>
