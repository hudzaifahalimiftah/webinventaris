<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Inventaris') – Ar Rahman Islamic Center</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700&display=swap" rel="stylesheet" />
    <style>[x-cloak]{display:none!important}</style>
</head>
<body class="h-full bg-slate-50 font-sans" x-data="{ sidebarOpen: window.innerWidth >= 1024 }">

{{-- ===================== SIDEBAR ===================== --}}
<aside
    class="fixed inset-y-0 left-0 z-40 w-64 bg-sidebar-bg flex flex-col transition-transform duration-300 ease-in-out shadow-sidebar"
    :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
>
    {{-- Logo Ar Rahman (selalu tampil) --}}
    <div class="flex items-center gap-3 px-6 py-5 border-b border-white/10">
        <div class="w-9 h-9 rounded-xl bg-primary-500 flex items-center justify-center flex-shrink-0">
            <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h3a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h3a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/>
            </svg>
        </div>
        <div>
            <p class="text-white font-semibold text-sm leading-tight">Ar Rahman</p>
            <p class="text-sidebar-muted text-xs">Sistem Inventaris</p>
        </div>
    </div>

    {{-- Nama & Role User + Logo Entitas (jika admin departemen) --}}
    <div class="px-6 py-4 border-b border-white/10">
        @if(Auth::user()->peran === 'admin_departemen' && Auth::user()->departemen?->entitas)
            @php $entitasUser = Auth::user()->departemen->entitas; @endphp
            {{-- Logo entitas berdampingan --}}
            <div class="flex items-center gap-3 mb-3">
                @if($entitasUser->logo)
                    <img src="{{ $entitasUser->logo_url }}"
                         alt="Logo {{ $entitasUser->nama_entitas }}"
                         class="w-9 h-9 rounded-lg object-contain bg-white/10 border border-white/20 p-0.5">
                @else
                    {{-- Placeholder inisial jika belum upload logo --}}
                    <div class="w-9 h-9 rounded-lg bg-white/15 border border-white/20 flex items-center justify-center flex-shrink-0">
                        <span class="text-white font-bold text-sm">{{ $entitasUser->inisial }}</span>
                    </div>
                @endif
                <div class="min-w-0">
                    <p class="text-white text-xs font-semibold leading-tight truncate">{{ $entitasUser->nama_entitas }}</p>
                    <p class="text-sidebar-muted text-xs truncate">{{ Auth::user()->departemen->nama_departemen }}</p>
                </div>
            </div>
            <div class="border-t border-white/10 pt-3">
        @endif

        <p class="text-sidebar-text text-sm font-medium truncate">{{ Auth::user()->nama_lengkap }}</p>
        <span class="inline-block mt-1 text-xs px-2 py-0.5 rounded-full bg-primary-600 text-white">
            {{ Auth::user()->peran === 'admin_support' ? 'Admin Support' : 'Admin Departemen' }}
        </span>

        @if(Auth::user()->peran === 'admin_departemen' && Auth::user()->departemen?->entitas)
            </div>
        @endif
    </div>

    {{-- Navigasi --}}
    <nav class="flex-1 overflow-y-auto py-4 px-3 space-y-1">
        @if(Auth::user()->peran === 'admin_support')
            @include('layouts.partials.nav-admin')
        @else
            @include('layouts.partials.nav-departemen')
        @endif
    </nav>

    {{-- Bottom --}}
    <div class="px-3 py-4 border-t border-white/10 space-y-1">
        @if(Auth::user()->peran === 'admin_support')
        <a href="{{ route('admin.log') }}"
           class="flex items-center gap-3 px-3 py-2 rounded-xl text-sidebar-text hover:bg-sidebar-hover transition-colors text-sm">
            <x-nav-icon name="log" />
            <span>Log Aktivitas</span>
        </a>
        @endif
        <a href="{{ route('profile.edit') }}"
           class="flex items-center gap-3 px-3 py-2 rounded-xl transition-all duration-150 text-sm
                  {{ str_starts_with(request()->route()?->getName() ?? '', 'profile') ? 'bg-primary-600/20 text-primary-300' : 'text-sidebar-text hover:bg-sidebar-hover hover:text-white' }}">
            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
            </svg>
            <span>Profil Saya</span>
        </a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                class="w-full flex items-center gap-3 px-3 py-2 rounded-xl text-sidebar-text hover:bg-red-900/40 hover:text-red-300 transition-colors text-sm">
                <x-nav-icon name="logout" />
                <span>Keluar</span>
            </button>
        </form>
    </div>
</aside>

{{-- Overlay mobile --}}
<div
    class="fixed inset-0 z-30 bg-black/50 lg:hidden"
    x-show="sidebarOpen"
    x-transition:enter="transition-opacity duration-200"
    x-transition:leave="transition-opacity duration-200"
    @click="sidebarOpen = false"
></div>

{{-- ===================== MAIN CONTENT ===================== --}}
<div class="lg:pl-64 flex flex-col min-h-screen transition-all duration-300">

    {{-- Top bar --}}
    <header class="sticky top-0 z-20 bg-white border-b border-slate-200 shadow-sm">
        <div class="flex items-center justify-between h-16 px-4 sm:px-6">
            {{-- Hamburger --}}
            <button @click="sidebarOpen = !sidebarOpen"
                class="p-2 rounded-xl text-slate-500 hover:bg-slate-100 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>

            {{-- Page title --}}
            <h1 class="text-slate-700 font-semibold text-base hidden sm:block">@yield('page-title', 'Dashboard')</h1>

            {{-- Right: Notif + Avatar --}}
            <div class="flex items-center gap-3">
                {{-- Notifikasi Bell --}}
                @php $jmlNotifBell = Auth::user()->notifikasiBelumDibaca()->count(); @endphp
                <div class="relative"
                     x-data="{
                         open: false,
                         jumlah: {{ $jmlNotifBell }},
                         pollId: null,
                         init() {
                             @if(Auth::user()->peran === 'admin_departemen')
                             this.pollId = setInterval(() => this.cekJumlah(), 30000);
                             @endif
                         },
                         async cekJumlah() {
                             try {
                                 const r = await fetch('{{ Auth::user()->peran === 'admin_departemen' ? route('departemen.notifikasi.count') : '#' }}', {
                                     headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
                                 });
                                 if (r.ok) { const d = await r.json(); this.jumlah = d.jumlah; }
                             } catch(e) {}
                         },
                         destroy() { if (this.pollId) clearInterval(this.pollId); }
                     }"
                     @keydown.escape.window="open = false">

                    <button @click="open = !open"
                        class="relative p-2 rounded-xl text-slate-500 hover:bg-slate-100 transition-colors"
                        :aria-expanded="open"
                        aria-label="Notifikasi">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                        </svg>
                        <span x-show="jumlah > 0" x-cloak
                              class="absolute -top-0.5 -right-0.5 min-w-[1rem] h-4 px-0.5 bg-red-500 text-white text-[10px] font-bold rounded-full flex items-center justify-center"
                              x-text="jumlah > 9 ? '9+' : jumlah">
                        </span>
                    </button>

                    {{-- Dropdown notif ringkas — tertutup secara default (open: false) --}}
                    <div x-show="open"
                         x-cloak
                         x-transition:enter="transition ease-out duration-150"
                         x-transition:enter-start="opacity-0 scale-95 -translate-y-1"
                         x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                         x-transition:leave="transition ease-in duration-100"
                         x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                         x-transition:leave-end="opacity-0 scale-95 -translate-y-1"
                         @click.outside="open = false"
                         class="absolute right-0 mt-2 w-80 bg-white rounded-2xl shadow-soft border border-slate-100 overflow-hidden z-50 origin-top-right">
                        <div class="px-4 py-3 border-b border-slate-100 flex items-center justify-between">
                            <span class="font-semibold text-slate-700 text-sm">Notifikasi</span>
                            @if(Auth::user()->peran === 'admin_support')
                                <span class="text-xs text-slate-400">—</span>
                            @else
                                <a href="{{ route('departemen.notifikasi.index') }}"
                                   class="text-xs text-primary-600 hover:underline"
                                   @click="open = false">Lihat semua</a>
                            @endif
                        </div>

                        @forelse(Auth::user()->notifikasiBelumDibaca()->latest('dibuat_pada')->limit(5)->get() as $notif)
                            @if(Auth::user()->peran === 'admin_departemen')
                            <a href="{{ route('departemen.notifikasi.buka', $notif->id_notifikasi) }}"
                               class="flex items-start gap-3 px-4 py-3 hover:bg-slate-50 border-b border-slate-50 last:border-0 transition-colors"
                               @click="jumlah = Math.max(0, jumlah - 1); open = false">
                            @else
                            <div class="flex items-start gap-3 px-4 py-3 border-b border-slate-50 last:border-0">
                            @endif
                                <div class="w-2 h-2 bg-primary-500 rounded-full mt-1.5 flex-shrink-0"></div>
                                <div class="min-w-0 flex-1">
                                    <p class="text-sm font-semibold text-slate-700 line-clamp-1">{{ $notif->judul }}</p>
                                    <p class="text-xs text-slate-500 mt-0.5 line-clamp-2">{{ $notif->pesan }}</p>
                                    <p class="text-xs text-slate-400 mt-1">{{ $notif->dibuat_pada->diffForHumans() }}</p>
                                </div>
                            @if(Auth::user()->peran === 'admin_departemen')
                            </a>
                            @else
                            </div>
                            @endif
                        @empty
                            <div class="px-4 py-8 text-center">
                                <svg class="w-8 h-8 text-slate-300 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5"/>
                                </svg>
                                <p class="text-sm text-slate-400">Tidak ada notifikasi baru</p>
                            </div>
                        @endforelse
                    </div>
                </div>

                {{-- Avatar — klik ke halaman profil --}}
                <a href="{{ route('profile.edit') }}"
                   class="w-8 h-8 rounded-full overflow-hidden bg-primary-100 flex items-center justify-center hover:ring-2 hover:ring-primary-400 transition-all"
                   title="Profil Saya">
                    @if(Auth::user()->foto_profil)
                        <img src="{{ Auth::user()->foto_profil_url }}"
                             alt="{{ Auth::user()->nama_lengkap }}"
                             class="w-full h-full object-cover">
                    @else
                        <span class="text-primary-700 text-sm font-semibold">
                            {{ strtoupper(substr(Auth::user()->nama_lengkap, 0, 1)) }}
                        </span>
                    @endif
                </a>
            </div>
        </div>
    </header>

    {{-- Banner Impersonate --}}
    @if(session('impersonate_dept_id'))
    @php $deptImp = \App\Models\Departemen::with('entitas')->find(session('impersonate_dept_id')); @endphp
    <div class="bg-amber-500 text-white px-4 sm:px-6 py-2.5 flex items-center justify-between text-sm">
        <span>👁 Melihat sebagai departemen: <strong>{{ $deptImp->nama_departemen ?? '-' }}</strong></span>
        <form method="POST" action="{{ route('admin.impersonate.stop') }}">
            @csrf
            <button type="submit" class="underline font-medium hover:no-underline">Keluar dari mode ini</button>
        </form>
    </div>
    @endif

    {{-- Flash Messages --}}
    @if(session('sukses'))
        <div class="mx-4 sm:mx-6 mt-4 p-4 bg-green-50 border border-green-200 text-green-800 rounded-2xl text-sm flex items-center gap-2"
             x-data x-init="setTimeout(() => $el.remove(), 4000)">
            <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"/>
            </svg>
            {{ session('sukses') }}
        </div>
    @endif
    @if(session('error'))
        <div class="mx-4 sm:mx-6 mt-4 p-4 bg-red-50 border border-red-200 text-red-800 rounded-2xl text-sm flex items-center gap-2"
             x-data x-init="setTimeout(() => $el.remove(), 5000)">
            <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"/>
            </svg>
            {{ session('error') }}
        </div>
    @endif

    {{-- Page Content --}}
    <main class="flex-1 p-4 sm:p-6">
        @yield('content')
    </main>

    <footer class="py-4 px-6 text-center text-xs text-slate-400 border-t border-slate-100">
        &copy; {{ date('Y') }} Ar Rahman Islamic Center · Sistem Inventaris
    </footer>
</div>

@stack('scripts')
</body>
</html>