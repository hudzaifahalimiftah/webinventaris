@php $current = request()->route()->getName(); @endphp

<p class="text-sidebar-muted text-[10px] font-semibold uppercase tracking-widest px-3 py-2">Menu Utama</p>

<a href="{{ route('departemen.dashboard') }}"
   class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-150
          {{ str_starts_with($current, 'departemen.dashboard') ? 'bg-primary-600/20 text-primary-300 shadow-inner' : 'text-sidebar-text hover:bg-sidebar-hover hover:text-white' }}">
    <x-nav-icon name="dashboard" /> Dashboard
</a>

<a href="{{ route('departemen.aset.index') }}"
   class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-150
          {{ str_starts_with($current, 'departemen.aset') ? 'bg-primary-600/20 text-primary-300 shadow-inner' : 'text-sidebar-text hover:bg-sidebar-hover hover:text-white' }}">
    <x-nav-icon name="aset" /> Inventaris Aset
</a>

<p class="text-sidebar-muted text-[10px] font-semibold uppercase tracking-widest px-3 pt-4 pb-2">Pengajuan</p>

<a href="{{ route('departemen.perbaikan.index') }}"
   class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-150
          {{ str_starts_with($current, 'departemen.perbaikan') ? 'bg-primary-600/20 text-primary-300 shadow-inner' : 'text-sidebar-text hover:bg-sidebar-hover hover:text-white' }}">
    <x-nav-icon name="perbaikan" /> Perbaikan Aset
</a>

<a href="{{ route('departemen.peminjaman.index') }}"
   class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-150
          {{ str_starts_with($current, 'departemen.peminjaman') ? 'bg-primary-600/20 text-primary-300 shadow-inner' : 'text-sidebar-text hover:bg-sidebar-hover hover:text-white' }}">
    <x-nav-icon name="pinjam" /> Peminjaman
</a>

<a href="{{ route('departemen.mutasi.index') }}"
   class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-150
          {{ str_starts_with($current, 'departemen.mutasi') ? 'bg-primary-600/20 text-primary-300 shadow-inner' : 'text-sidebar-text hover:bg-sidebar-hover hover:text-white' }}">
    <x-nav-icon name="mutasi" /> Mutasi Aset
</a>

<a href="{{ route('departemen.penghapusan.index') }}"
   class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-150
          {{ str_starts_with($current, 'departemen.penghapusan') ? 'bg-primary-600/20 text-primary-300 shadow-inner' : 'text-sidebar-text hover:bg-sidebar-hover hover:text-white' }}">
    <x-nav-icon name="hapus" /> Penghapusan
</a>

<p class="text-sidebar-muted text-[10px] font-semibold uppercase tracking-widest px-3 pt-4 pb-2">Operasional</p>

<a href="{{ route('departemen.stock-opname.index') }}"
   class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-150
          {{ str_starts_with($current, 'departemen.stock-opname') ? 'bg-primary-600/20 text-primary-300 shadow-inner' : 'text-sidebar-text hover:bg-sidebar-hover hover:text-white' }}">
    <x-nav-icon name="opname" /> Stock Opname
</a>

<a href="{{ route('departemen.maintenance.index') }}"
   class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-150
          {{ str_starts_with($current, 'departemen.maintenance') ? 'bg-primary-600/20 text-primary-300 shadow-inner' : 'text-sidebar-text hover:bg-sidebar-hover hover:text-white' }}">
    <x-nav-icon name="maintenance" /> Maintenance
</a>

<a href="{{ route('departemen.laporan.index') }}"
   class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-150
          {{ str_starts_with($current, 'departemen.laporan') ? 'bg-primary-600/20 text-primary-300 shadow-inner' : 'text-sidebar-text hover:bg-sidebar-hover hover:text-white' }}">
    <x-nav-icon name="laporan" /> Laporan & Cetak
</a>
