@php $current = request()->route()->getName(); @endphp

<p class="text-sidebar-muted text-[10px] font-semibold uppercase tracking-widest px-3 py-2">Menu Utama</p>

<a href="{{ route('admin.dashboard') }}"
   class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-150
          {{ str_starts_with($current, 'admin.dashboard') ? 'bg-primary-600/20 text-primary-300 shadow-inner' : 'text-sidebar-text hover:bg-sidebar-hover hover:text-white' }}">
    <x-nav-icon name="dashboard" /> Dashboard
</a>

<a href="{{ route('admin.aset.index') }}"
   class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-150
          {{ str_starts_with($current, 'admin.aset') ? 'bg-primary-600/20 text-primary-300 shadow-inner' : 'text-sidebar-text hover:bg-sidebar-hover hover:text-white' }}">
    <x-nav-icon name="aset" /> Semua Aset
</a>

<p class="text-sidebar-muted text-[10px] font-semibold uppercase tracking-widest px-3 pt-4 pb-2">Verifikasi</p>

<a href="{{ route('admin.verifikasi.perbaikan') }}"
   class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-150
          {{ str_starts_with($current, 'admin.verifikasi.perbaikan') ? 'bg-primary-600/20 text-primary-300 shadow-inner' : 'text-sidebar-text hover:bg-sidebar-hover hover:text-white' }}">
    <x-nav-icon name="perbaikan" /> Perbaikan
</a>

<a href="{{ route('admin.verifikasi.mutasi') }}"
   class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-150
          {{ str_starts_with($current, 'admin.verifikasi.mutasi') ? 'bg-primary-600/20 text-primary-300 shadow-inner' : 'text-sidebar-text hover:bg-sidebar-hover hover:text-white' }}">
    <x-nav-icon name="mutasi" /> Mutasi Aset
</a>

<a href="{{ route('admin.verifikasi.penghapusan') }}"
   class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-150
          {{ str_starts_with($current, 'admin.verifikasi.penghapusan') ? 'bg-primary-600/20 text-primary-300 shadow-inner' : 'text-sidebar-text hover:bg-sidebar-hover hover:text-white' }}">
    <x-nav-icon name="hapus" /> Penghapusan
</a>

<p class="text-sidebar-muted text-[10px] font-semibold uppercase tracking-widest px-3 pt-4 pb-2">Master Data</p>

<a href="{{ route('admin.entitas.index') }}"
   class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-150
          {{ str_starts_with($current, 'admin.entitas') ? 'bg-primary-600/20 text-primary-300 shadow-inner' : 'text-sidebar-text hover:bg-sidebar-hover hover:text-white' }}">
    <x-nav-icon name="entitas" /> Lembaga
</a>

<a href="{{ route('admin.departemen.index') }}"
   class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-150
          {{ str_starts_with($current, 'admin.departemen') ? 'bg-primary-600/20 text-primary-300 shadow-inner' : 'text-sidebar-text hover:bg-sidebar-hover hover:text-white' }}">
    <x-nav-icon name="departemen" /> Departemen
</a>

<a href="{{ route('admin.pengguna.index') }}"
   class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-150
          {{ str_starts_with($current, 'admin.pengguna') ? 'bg-primary-600/20 text-primary-300 shadow-inner' : 'text-sidebar-text hover:bg-sidebar-hover hover:text-white' }}">
    <x-nav-icon name="pengguna" /> Pengguna
</a>

<a href="{{ route('admin.kategori-aset.index') }}"
   class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-150
          {{ str_starts_with($current, 'admin.kategori-aset') ? 'bg-primary-600/20 text-primary-300 shadow-inner' : 'text-sidebar-text hover:bg-sidebar-hover hover:text-white' }}">
    <x-nav-icon name="kategori" /> Kategori Aset
</a>

<a href="{{ route('admin.sumber-aset.index') }}"
   class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-150
          {{ str_starts_with($current, 'admin.sumber-aset') ? 'bg-primary-600/20 text-primary-300 shadow-inner' : 'text-sidebar-text hover:bg-sidebar-hover hover:text-white' }}">
    <x-nav-icon name="laporan" /> Sumber Aset
</a>

<a href="{{ route('admin.gedung.index') }}"
   class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-150
          {{ str_starts_with($current, 'admin.gedung') ? 'bg-primary-600/20 text-primary-300 shadow-inner' : 'text-sidebar-text hover:bg-sidebar-hover hover:text-white' }}">
    <x-nav-icon name="gedung" /> Gedung & Ruangan
</a>

<a href="{{ route('admin.laporan.index') }}"
   class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-150
          {{ str_starts_with($current, 'admin.laporan') ? 'bg-primary-600/20 text-primary-300 shadow-inner' : 'text-sidebar-text hover:bg-sidebar-hover hover:text-white' }}">
    <x-nav-icon name="laporan" /> Laporan
</a>

<a href="{{ route('admin.template-surat.index') }}"
   class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-150
          {{ str_starts_with($current, 'admin.template-surat') ? 'bg-primary-600/20 text-primary-300 shadow-inner' : 'text-sidebar-text hover:bg-sidebar-hover hover:text-white' }}">
    <x-nav-icon name="log" /> Template Surat
</a>
