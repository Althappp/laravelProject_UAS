
<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Daftar Tugas</h2>
            <p class="text-sm text-gray-500 mt-1">
                Kelola dan pantau semua aktivitasmu.
            </p>
        </div>
    </x-slot>

    <div class="min-h-screen bg-slate-50 py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-6 rounded-xl border border-green-200 bg-green-50 px-5 py-4 text-sm font-medium text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
                <div>
                    <h3 class="text-xl font-bold text-gray-800">Semua Tugas</h3>
                    <p class="text-sm text-gray-500 mt-1">
                        Kamu memiliki {{ $tasks->count() }} tugas.
                    </p>
                </div>

                <a href="{{ route('tasks.create') }}"
                   class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white shadow-sm hover:bg-blue-700 transition">
                    <span class="text-lg">+</span>
                    Tambah Tugas
                </a>
            </div>

            @forelse ($tasks as $task)
                <div class="bg-white border border-slate-200 rounded-2xl p-5 sm:p-6 mb-4 shadow-sm hover:shadow-md transition">

                    <div class="grid grid-cols-1 lg:grid-cols-[1fr_auto] gap-5 lg:items-center">

                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-3 mb-3">
                                <h4 class="text-lg font-bold text-gray-800 break-words">
                                    {{ $task->title }}
                                </h4>

                                @if ($task->status == 'completed')
                                    <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">
                                        Selesai
                                    </span>
                                @else
                                    <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-700">
                                        Belum Selesai
                                    </span>
                                @endif
                            </div>

                            <p class="text-sm leading-6 text-gray-600 break-words">
                                {{ $task->description ?: 'Tidak ada deskripsi tugas.' }}
                            </p>

                            <p class="mt-3 text-xs text-gray-400">
                                Dibuat pada {{ $task->created_at->format('d M Y, H:i') }}
                            </p>
                        </div>

                        <div class="flex flex-row items-center gap-2 border-t border-slate-100 pt-4 lg:border-0 lg:pt-0">

                            <a href="{{ route('tasks.edit', $task->id) }}"
                               class="flex-1 lg:flex-none text-center rounded-lg bg-blue-50 px-5 py-2.5 text-sm font-semibold text-blue-700 hover:bg-blue-100 transition">
                                Edit
                            </a>

                            <form action="{{ route('tasks.destroy', $task->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus tugas ini?')">
                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="rounded-lg bg-red-50 px-5 py-2.5 text-sm font-semibold text-red-600 hover:bg-red-100 transition">
                                    Hapus
                                </button>
                            </form>

                        </div>
                    </div>
                </div>
            @empty
                <div class="rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-16 text-center">
                    <div class="text-4xl mb-4 text-slate-300">▤</div>

                    <h3 class="text-lg font-bold text-gray-800">
                        Belum Ada Tugas
                    </h3>

                    <p class="text-sm text-gray-500 mt-2 mb-6">
                        Mulai kelola aktivitasmu dengan menambahkan tugas pertama.
                    </p>

                    <a href="{{ route('tasks.create') }}"
                       class="inline-flex rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white hover:bg-blue-700 transition">
                        + Tambah Tugas
                    </a>
                </div>
            @endforelse

        </div>
    </div>
</x-app-layout>
