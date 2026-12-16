
<div x-data="{ open: false }">

    <!-- MOBILE HEADER -->
    <div class="sticky top-0 z-40 flex items-center justify-between border-b border-slate-200 bg-[#17243B] px-5 py-4 lg:hidden">

        <a href="{{ route('dashboard') }}"
           class="text-2xl font-black tracking-tight text-white">
            taskify<span class="text-orange-400">.</span>
        </a>

        <button @click="open = !open"
                type="button"
                class="text-white focus:outline-none"
                aria-label="Toggle navigation">

            <svg x-show="!open" class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                      d="M4 6h16M4 12h16M4 18h16"/>
            </svg>

            <svg x-show="open" x-cloak class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                      d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>


    <!-- MOBILE NAVIGATION -->
    <div x-show="open"
         x-cloak
         @click.away="open = false"
         class="fixed inset-x-0 top-[57px] z-40 border-t border-slate-700 bg-[#17243B] px-5 py-6 lg:hidden">

        <nav class="space-y-2">

            <a href="{{ route('dashboard') }}"
               class="block px-4 py-3 text-sm font-semibold {{ request()->routeIs('dashboard') ? 'bg-[#29436B] text-white' : 'text-slate-300 hover:bg-[#223550]' }}">
                Overview
            </a>

            <a href="{{ route('tasks.index') }}"
               class="block px-4 py-3 text-sm font-semibold {{ request()->routeIs('tasks.index') || request()->routeIs('tasks.show') || request()->routeIs('tasks.edit') ? 'bg-[#29436B] text-white' : 'text-slate-300 hover:bg-[#223550]' }}">
                My Tasks
            </a>

            <a href="{{ route('tasks.create') }}"
               class="block px-4 py-3 text-sm font-semibold {{ request()->routeIs('tasks.create') ? 'bg-[#29436B] text-white' : 'text-slate-300 hover:bg-[#223550]' }}">
                New Task
            </a>

            <div class="border-t border-slate-700 pt-4">
                <a href="{{ route('profile.edit') }}"
                   class="block px-4 py-3 text-sm font-semibold {{ request()->routeIs('profile.*') ? 'bg-[#29436B] text-white' : 'text-slate-300 hover:bg-[#223550]' }}">
                    My Profile
                </a>
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                        class="w-full px-4 py-3 text-left text-sm font-semibold text-orange-300 hover:bg-[#223550]">
                    Sign Out
                </button>
            </form>

        </nav>
    </div>


    <!-- DESKTOP SIDEBAR -->
    <aside class="fixed inset-y-0 left-0 z-30 hidden w-64 flex-col bg-[#17243B] px-7 py-8 lg:flex">

        <!-- BRAND -->
        <a href="{{ route('dashboard') }}"
           class="text-3xl font-black tracking-tight text-white">
            taskify<span class="text-orange-400">.</span>
        </a>

        <p class="mt-2 text-[10px] font-bold uppercase tracking-[0.22em] text-slate-400">
            Personal workspace
        </p>


        <!-- MAIN NAVIGATION -->
        <div class="mt-16">

            <p class="mb-4 text-[10px] font-bold uppercase tracking-[0.2em] text-slate-500">
                Workspace
            </p>

            <nav class="space-y-2">

                <a href="{{ route('dashboard') }}"
                   class="flex items-center gap-3 px-4 py-3 text-sm font-semibold transition
                   {{ request()->routeIs('dashboard') ? 'bg-[#29436B] text-white border-l-2 border-orange-400' : 'text-slate-400 hover:bg-[#223550] hover:text-white' }}">

                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <rect x="3" y="3" width="7" height="7" stroke-width="1.7"/>
                        <rect x="14" y="3" width="7" height="7" stroke-width="1.7"/>
                        <rect x="3" y="14" width="7" height="7" stroke-width="1.7"/>
                        <rect x="14" y="14" width="7" height="7" stroke-width="1.7"/>
                    </svg>

                    Overview
                </a>


                <a href="{{ route('tasks.index') }}"
                   class="flex items-center gap-3 px-4 py-3 text-sm font-semibold transition
                   {{ request()->routeIs('tasks.index') || request()->routeIs('tasks.show') || request()->routeIs('tasks.edit') ? 'bg-[#29436B] text-white border-l-2 border-orange-400' : 'text-slate-400 hover:bg-[#223550] hover:text-white' }}">

                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7"
                              d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/>
                    </svg>

                    My Tasks
                </a>


                <a href="{{ route('tasks.create') }}"
                   class="flex items-center gap-3 px-4 py-3 text-sm font-semibold transition
                   {{ request()->routeIs('tasks.create') ? 'bg-[#29436B] text-white border-l-2 border-orange-400' : 'text-slate-400 hover:bg-[#223550] hover:text-white' }}">

                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                              d="M12 5v14m-7-7h14"/>
                    </svg>

                    New Task
                </a>

            </nav>
        </div>


        <!-- ACCOUNT -->
        <div class="mt-12">

            <p class="mb-4 text-[10px] font-bold uppercase tracking-[0.2em] text-slate-500">
                Account
            </p>

            <a href="{{ route('profile.edit') }}"
               class="flex items-center gap-3 px-4 py-3 text-sm font-semibold transition
               {{ request()->routeIs('profile.*') ? 'bg-[#29436B] text-white border-l-2 border-orange-400' : 'text-slate-400 hover:bg-[#223550] hover:text-white' }}">

                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <circle cx="12" cy="8" r="4" stroke-width="1.7"/>
                    <path stroke-linecap="round" stroke-width="1.7"
                          d="M4 21a8 8 0 0116 0"/>
                </svg>

                My Profile
            </a>

        </div>


        <!-- BOTTOM ACCOUNT INFO -->
        <div class="mt-auto border-t border-slate-700 pt-6">

            <div class="flex items-center gap-3">

                <div class="flex h-10 w-10 shrink-0 items-center justify-center bg-[#29436B] text-sm font-black text-white">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </div>

                <div class="min-w-0">
                    <p class="truncate text-sm font-bold text-white">
                        {{ Auth::user()->name }}
                    </p>
                    <p class="truncate text-xs text-slate-400">
                        {{ Auth::user()->email }}
                    </p>
                </div>

            </div>

            <form method="POST" action="{{ route('logout') }}" class="mt-5">
                @csrf

                <button type="submit"
                        class="flex w-full items-center gap-3 px-3 py-2 text-sm font-semibold text-slate-400 transition hover:bg-[#223550] hover:text-orange-300">

                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7"
                              d="M10 17l5-5-5-5m5 5H3m9-9h6a2 2 0 012 2v14a2 2 0 01-2 2h-6"/>
                    </svg>

                    Sign Out
                </button>
            </form>

        </div>

    </aside>
</div>
