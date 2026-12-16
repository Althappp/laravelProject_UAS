
<x-app-layout>

    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-[10px] font-black uppercase tracking-[0.22em] text-blue-700">
                    Workspace / Overview
                </p>
                <h2 class="mt-1 text-xl font-black tracking-tight text-slate-900">
                    Dashboard
                </h2>
            </div>

            <p class="hidden text-xs font-semibold text-slate-400 sm:block">
                {{ now()->format('d F Y') }}
            </p>
        </div>
    </x-slot>


    <div class="min-h-screen bg-[#F5F5F2] px-5 py-8 sm:px-8 lg:px-10">

        <div class="mx-auto max-w-7xl">

            <!-- INTRODUCTION -->
            <section class="mb-12 grid grid-cols-1 gap-8 lg:grid-cols-[1fr_250px] lg:items-end">

                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.2em] text-blue-700">
                        YOUR PERSONAL WORKSPACE
                    </p>

                    <h1 class="mt-4 max-w-3xl text-4xl font-black leading-tight tracking-tight text-[#17243B] sm:text-6xl">
                        Make today<br>
                        count<span class="text-orange-500">.</span>
                    </h1>

                    <p class="mt-5 max-w-xl text-sm leading-7 text-slate-500 sm:text-base">
                        Selamat datang kembali, {{ Auth::user()->name }}.
                        Atur prioritas, kelola pekerjaan, dan selesaikan
                        satu per satu dengan lebih terarah.
                    </p>
                </div>

                <div class="border-l-2 border-orange-400 py-2 pl-5">
                    <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-slate-400">
                        Your focus
                    </p>

                    <p class="mt-2 text-lg font-black text-[#17243B]">
                        Work with purpose.
                    </p>

                    <p class="mt-1 text-sm text-slate-500">
                        One task at a time.
                    </p>
                </div>

            </section>


            <!-- STATISTICS -->
            <section class="mb-14">

                <div class="mb-5 flex items-center justify-between">
                    <h2 class="text-xs font-black uppercase tracking-[0.2em] text-slate-500">
                        Workspace overview
                    </h2>

                    <span class="text-[10px] font-bold uppercase tracking-widest text-slate-400">
                        Live data
                    </span>
                </div>


                <div class="grid grid-cols-1 border-y border-slate-300 sm:grid-cols-3">

                    <!-- TOTAL -->
                    <div class="py-7 sm:pr-8">
                        <p class="text-xs font-bold uppercase tracking-widest text-slate-400">
                            Total tasks
                        </p>

                        <h3 class="mt-3 text-5xl font-black tracking-tight text-[#17243B]">
                            {{ str_pad($totalTasks, 2, '0', STR_PAD_LEFT) }}
                        </h3>

                        <p class="mt-2 text-xs text-slate-500">
                            Seluruh tugas yang kamu miliki
                        </p>
                    </div>


                    <!-- COMPLETED -->
                    <div class="border-t border-slate-200 py-7 sm:border-l sm:border-t-0 sm:px-8">
                        <p class="text-xs font-bold uppercase tracking-widest text-slate-400">
                            Completed
                        </p>

                        <h3 class="mt-3 text-5xl font-black tracking-tight text-blue-700">
                            {{ str_pad($completedTasks, 2, '0', STR_PAD_LEFT) }}
                        </h3>

                        <p class="mt-2 text-xs text-slate-500">
                            Tugas yang telah diselesaikan
                        </p>
                    </div>


                    <!-- PENDING -->
                    <div class="border-t border-slate-200 py-7 sm:border-l sm:border-t-0 sm:pl-8">
                        <p class="text-xs font-bold uppercase tracking-widest text-slate-400">
                            Pending
                        </p>

                        <h3 class="mt-3 text-5xl font-black tracking-tight text-orange-500">
                            {{ str_pad($pendingTasks, 2, '0', STR_PAD_LEFT) }}
                        </h3>

                        <p class="mt-2 text-xs text-slate-500">
                            Tugas yang belum diselesaikan
                        </p>
                    </div>

                </div>


                <!-- COMPLETION PROGRESS -->
                <div class="mt-6">
                    <div class="mb-2 flex justify-between text-xs">
                        <span class="font-semibold text-slate-500">
                            Overall completion
                        </span>

                        <span class="font-black text-[#17243B]">
                            {{ $totalTasks > 0 ? round(($completedTasks / $totalTasks) * 100) : 0 }}%
                        </span>
                    </div>

                    <div class="h-1.5 w-full bg-slate-200">
                        <div class="h-1.5 bg-blue-700 transition-all"
                             style="width: {{ $totalTasks > 0 ? min(100, ($completedTasks / $totalTasks) * 100) : 0 }}%">
                        </div>
                    </div>
                </div>

            </section>


            <!-- RECENT TASKS -->
            <section>

                <div class="mb-6 flex items-end justify-between">
                    <div>
                        <p class="text-[10px] font-black uppercase tracking-[0.2em] text-blue-700">
                            Your latest activity
                        </p>

                        <h2 class="mt-2 text-2xl font-black tracking-tight text-[#17243B] sm:text-3xl">
                            Recent tasks<span class="text-orange-500">.</span>
                        </h2>

                        <p class="mt-2 text-sm text-slate-500">
                            Lima tugas terakhir yang kamu tambahkan.
                        </p>
                    </div>

                    <span class="hidden text-xs font-semibold text-slate-400 sm:block">
                        {{ $recentTasks->count() }} / 5 tasks
                    </span>
                </div>


                <div class="border-t border-slate-300">

                    @forelse($recentTasks as $index => $task)

                        <div class="grid grid-cols-[35px_minmax(0,1fr)] gap-3 border-b border-slate-200 py-5 sm:grid-cols-[45px_minmax(0,1fr)_130px] sm:items-center sm:gap-5">

                            <div class="text-sm font-black text-slate-300">
                                {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                            </div>


                            <div class="min-w-0">
                                <h3 class="break-words text-sm font-bold text-[#17243B] sm:text-base">
                                    {{ $task->title }}
                                </h3>

                                <p class="mt-1 break-words text-xs leading-6 text-slate-500 sm:text-sm">
                                    {{ $task->description ?: 'Tidak ada deskripsi.' }}
                                </p>

                                <p class="mt-2 text-[10px] font-semibold uppercase tracking-widest text-slate-400">
                                    {{ $task->created_at->format('d M Y') }}
                                </p>
                            </div>


                            <div class="col-start-2 mt-2 sm:col-start-auto sm:mt-0 sm:text-right">

                                @if($task->status == 'completed')

                                    <span class="inline-flex items-center gap-2 text-[10px] font-black uppercase tracking-widest text-blue-700">
                                        <span class="h-2 w-2 bg-blue-700"></span>
                                        Completed
                                    </span>

                                @else

                                    <span class="inline-flex items-center gap-2 text-[10px] font-black uppercase tracking-widest text-orange-600">
                                        <span class="h-2 w-2 bg-orange-500"></span>
                                        Pending
                                    </span>

                                @endif

                            </div>

                        </div>

                    @empty

                        <div class="border-b border-slate-200 py-14 text-center">

                            <h3 class="text-lg font-black text-[#17243B]">
                                No tasks yet.
                            </h3>

                            <p class="mt-2 text-sm text-slate-500">
                                Workspace kamu masih kosong. Buat tugas pertamamu melalui menu New Task.
                            </p>

                        </div>

                    @endforelse

                </div>

            </section>


            <!-- FOOTER -->
            <footer class="mt-14 border-t border-slate-200 py-6">
                <p class="text-[10px] font-bold uppercase tracking-[0.15em] text-slate-400">
                    Taskify — Manage your tasks, improve your productivity.
                </p>
            </footer>

        </div>
    </div>

</x-app-layout>
