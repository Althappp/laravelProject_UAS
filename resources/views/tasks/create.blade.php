
<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Tambah Tugas</h2>
            <p class="text-sm text-gray-500 mt-1">
                Buat tugas baru dan atur aktivitasmu.
            </p>
        </div>
    </x-slot>

    <div class="min-h-screen bg-slate-50 py-10">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">

                <div class="mb-7">
                    <h3 class="text-xl font-bold text-gray-800">Informasi Tugas</h3>
                    <p class="text-sm text-gray-500 mt-1">
                        Lengkapi informasi berikut.
                    </p>
                </div>

                @if ($errors->any())
                    <div class="mb-6 rounded-xl bg-red-50 border border-red-200 p-4 text-sm text-red-700">
                        <p class="font-semibold mb-2">Periksa kembali data kamu:</p>
                        <ul class="list-disc list-inside space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('tasks.store') }}" method="POST">
                    @csrf

                    <div class="mb-6">
                        <label for="title" class="block text-sm font-semibold text-gray-700 mb-2">
                            Judul Tugas
                        </label>
                        <input type="text"
                               name="title"
                               id="title"
                               value="{{ old('title') }}"
                               required
                               placeholder="Contoh: Mengerjakan tugas sekolah"
                               class="w-full rounded-xl border-slate-300 px-4 py-3 text-sm focus:border-blue-500 focus:ring-blue-500">
                    </div>

                    <div class="mb-6">
                        <label for="description" class="block text-sm font-semibold text-gray-700 mb-2">
                            Deskripsi
                        </label>
                        <textarea name="description"
                                  id="description"
                                  rows="5"
                                  placeholder="Tuliskan detail tugas..."
                                  class="w-full rounded-xl border-slate-300 px-4 py-3 text-sm focus:border-blue-500 focus:ring-blue-500">{{ old('description') }}</textarea>
                    </div>

                    <div class="mb-8">
                        <label for="status" class="block text-sm font-semibold text-gray-700 mb-2">
                            Status Tugas
                        </label>
                        <select name="status"
                                id="status"
                                required
                                class="w-full rounded-xl border-slate-300 px-4 py-3 text-sm focus:border-blue-500 focus:ring-blue-500">
                            <option value="pending" {{ old('status', 'pending') == 'pending' ? 'selected' : '' }}>
                                Belum Selesai
                            </option>
                            <option value="completed" {{ old('status') == 'completed' ? 'selected' : '' }}>
                                Selesai
                            </option>
                        </select>
                    </div>

                    <div class="flex flex-col-reverse sm:flex-row justify-end gap-3 border-t border-slate-100 pt-6">
                        <a href="{{ route('tasks.index') }}"
                           class="rounded-xl border border-slate-300 px-5 py-3 text-center text-sm font-semibold text-gray-600 hover:bg-slate-50 transition">
                            Batal
                        </a>

                        <button type="submit"
                                class="rounded-xl bg-blue-600 px-6 py-3 text-sm font-semibold text-white hover:bg-blue-700 transition">
                            Simpan Tugas
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
