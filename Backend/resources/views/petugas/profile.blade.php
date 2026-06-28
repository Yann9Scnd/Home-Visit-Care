@extends('layouts.petugas')

@section('title', 'Profil Saya')

@section('content')
<div class="max-w-6xl mx-auto w-full space-y-6">
  
  {{-- Header Halaman --}}
  <div class="flex flex-col gap-1">
    <h1 class="font-headline-lg text-headline-lg text-primary">Profil Petugas</h1>
    <p class="text-on-surface-variant font-body-md text-sm">Informasi akun dan data diri petugas kesehatan.</p>
  </div>

  <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter items-start">
    
    {{-- Kiri: Ringkasan Profil Card (Premium Gradient) --}}
    <div class="lg:col-span-4 bg-gradient-to-b from-primary-container to-primary text-white rounded-3xl p-6 shadow-xl relative overflow-hidden">
      {{-- Efek dekorasi lingkaran background --}}
      <div class="absolute -top-10 -right-10 w-40 h-40 bg-secondary/15 rounded-full blur-2xl"></div>
      <div class="absolute -bottom-10 -left-10 w-40 h-40 bg-secondary-container/10 rounded-full blur-xl"></div>
      
      <div class="relative z-10 flex flex-col items-center text-center">
        {{-- Avatar Lingkaran --}}
        <div class="w-24 h-24 rounded-full bg-white/10 backdrop-blur-md border-2 border-white/20 flex items-center justify-center text-white font-bold text-4xl mb-4 shadow-lg shadow-black/10">
          {{ strtoupper(substr($user->name, 0, 2)) }}
        </div>
        
        <h3 class="font-headline-md text-[22px] font-semibold tracking-tight text-white mb-1">{{ $user->name }}</h3>
        
        {{-- Badge Role --}}
        <div class="inline-flex items-center gap-1.5 bg-white/15 px-3 py-1 rounded-full text-xs font-medium text-secondary-fixed mb-4 backdrop-blur-sm border border-white/10">
          <span class="material-symbols-outlined text-[14px]">monitor_heart</span>
          {{ ucfirst($user->role) }}
        </div>
        
        <p class="text-xs text-white/70 mb-6 font-mono">ID: {{ $user->nip ?: 'KODE-BELUM-DIATUR' }}</p>
        
        {{-- Statistik Grid --}}
        <div class="grid grid-cols-2 gap-4 w-full mb-6">
          <div class="bg-white/5 border border-white/10 rounded-2xl p-3 text-center">
            <h4 class="text-2xl font-bold text-white">{{ $pasienBinaan }}</h4>
            <p class="text-[9px] uppercase tracking-wider text-white/60 font-semibold mt-1">Pasien Binaan</p>
          </div>
          <div class="bg-white/5 border border-white/10 rounded-2xl p-3 text-center">
            <h4 class="text-2xl font-bold text-white">{{ $totalKunjungan }}</h4>
            <p class="text-[9px] uppercase tracking-wider text-white/60 font-semibold mt-1">Total Kunjungan</p>
          </div>
        </div>
        
        {{-- Tombol Edit Profil --}}
        <button onclick="toggleEditMode()" class="w-full bg-white/10 hover:bg-white/20 border border-white/20 active:scale-[0.98] text-white rounded-xl py-3.5 font-label-md text-sm flex items-center justify-center gap-2 transition-all cursor-pointer">
          <span class="material-symbols-outlined text-[18px]">edit</span>
          <span id="btn-edit-text">Edit Profil</span>
        </button>
      </div>
    </div>

    {{-- Kanan: Detail Informasi --}}
    <div class="lg:col-span-8 space-y-6">
      
      {{-- View Mode --}}
      <div id="profile-view-mode" class="space-y-6">
        {{-- Card Informasi Pribadi --}}
        <div class="bg-white rounded-3xl border border-outline-variant shadow-sm overflow-hidden">
          <div class="px-6 py-4 border-b border-outline-variant bg-surface-container-low flex items-center gap-2">
            <span class="material-symbols-outlined text-primary text-[20px]">account_circle</span>
            <h4 class="font-label-md text-label-md text-primary font-semibold uppercase tracking-wider">Informasi Pribadi</h4>
          </div>
          <div class="p-6 divide-y divide-outline-variant">
            <div class="py-4 first:pt-0 flex items-start gap-4">
              <span class="material-symbols-outlined text-on-surface-variant/70 mt-0.5">person</span>
              <div>
                <p class="text-[11px] text-outline uppercase font-semibold">Nama Lengkap</p>
                <p class="font-label-md text-primary text-base mt-0.5">{{ $user->name }}</p>
              </div>
            </div>
            <div class="py-4 flex items-start gap-4">
              <span class="material-symbols-outlined text-on-surface-variant/70 mt-0.5">badge</span>
              <div>
                <p class="text-[11px] text-outline uppercase font-semibold">NIP / Kode Petugas</p>
                <p class="font-label-md text-primary text-base mt-0.5">{{ $user->nip ?: '-' }}</p>
              </div>
            </div>
            <div class="py-4 flex items-start gap-4">
              <span class="material-symbols-outlined text-on-surface-variant/70 mt-0.5">work</span>
              <div>
                <p class="text-[11px] text-outline uppercase font-semibold">Jabatan / Role</p>
                <p class="font-label-md text-primary text-base mt-0.5">{{ ucfirst($user->role) }}</p>
              </div>
            </div>
            <div class="py-4 last:pb-0 flex items-start gap-4">
              <span class="material-symbols-outlined text-on-surface-variant/70 mt-0.5">calendar_today</span>
              <div>
                <p class="text-[11px] text-outline uppercase font-semibold">Bergabung Sejak</p>
                <p class="font-label-md text-primary text-base mt-0.5">{{ $user->created_at ? $user->created_at->format('d F Y') : '-' }}</p>
              </div>
            </div>
          </div>
        </div>

        {{-- Card Informasi Kontak --}}
        <div class="bg-white rounded-3xl border border-outline-variant shadow-sm overflow-hidden">
          <div class="px-6 py-4 border-b border-outline-variant bg-surface-container-low flex items-center gap-2">
            <span class="material-symbols-outlined text-primary text-[20px]">contact_page</span>
            <h4 class="font-label-md text-label-md text-primary font-semibold uppercase tracking-wider">Informasi Kontak</h4>
          </div>
          <div class="p-6 divide-y divide-outline-variant">
            <div class="py-4 first:pt-0 flex items-start gap-4">
              <span class="material-symbols-outlined text-on-surface-variant/70 mt-0.5">mail</span>
              <div>
                <p class="text-[11px] text-outline uppercase font-semibold">Alamat Email</p>
                <p class="font-label-md text-primary text-base mt-0.5">{{ $user->email }}</p>
              </div>
            </div>
            <div class="py-4 last:pb-0 flex items-start gap-4">
              <span class="material-symbols-outlined text-on-surface-variant/70 mt-0.5">call</span>
              <div>
                <p class="text-[11px] text-outline uppercase font-semibold">No. HP / Telepon</p>
                <p class="font-label-md text-primary text-base mt-0.5">{{ $user->phone_number ?: '-' }}</p>
              </div>
            </div>
          </div>
        </div>
      </div>

      {{-- Edit Mode --}}
      <div id="profile-edit-mode" class="hidden space-y-6">
        {{-- Card Edit Data Diri --}}
        <div class="bg-white rounded-3xl border border-outline-variant shadow-sm p-6">
          <h4 class="font-headline-md text-[18px] text-primary font-semibold mb-5 flex items-center gap-2">
            <span class="material-symbols-outlined text-secondary">manage_accounts</span> Perbarui Data Diri
          </h4>
          <form method="POST" action="{{ route('petugas.profile') }}" class="space-y-4">
            @csrf
            <input type="hidden" name="_action" value="update_profile">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div>
                <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}"
                       class="w-full bg-surface-container border border-outline-variant rounded-xl px-4 py-2.5 text-body-md focus:border-secondary focus:ring-1 focus:ring-secondary outline-none transition-all" required>
              </div>
              <div>
                <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">NIP / Kode Petugas</label>
                <input type="text" name="nip" value="{{ old('nip', $user->nip) }}"
                       class="w-full bg-surface-container border border-outline-variant rounded-xl px-4 py-2.5 text-body-md focus:border-secondary focus:ring-1 focus:ring-secondary outline-none transition-all" placeholder="Contoh: 19881230...">
              </div>
              <div>
                <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}"
                       class="w-full bg-surface-container border border-outline-variant rounded-xl px-4 py-2.5 text-body-md focus:border-secondary focus:ring-1 focus:ring-secondary outline-none transition-all" required>
              </div>
              <div>
                <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">No. HP / Telepon</label>
                <input type="tel" name="phone_number" value="{{ old('phone_number', $user->phone_number) }}"
                       class="w-full bg-surface-container border border-outline-variant rounded-xl px-4 py-2.5 text-body-md focus:border-secondary focus:ring-1 focus:ring-secondary outline-none transition-all" placeholder="Contoh: 08123456...">
              </div>
            </div>
            <div class="pt-4 flex justify-end">
              <button type="submit" class="bg-primary hover:bg-opacity-95 text-white px-8 py-3 rounded-xl font-label-md text-sm transition-all shadow-md shadow-primary/10">Simpan Perubahan</button>
            </div>
          </form>
        </div>

        {{-- Card Ganti Password --}}
        <div class="bg-white rounded-3xl border border-outline-variant shadow-sm p-6">
          <h4 class="font-headline-md text-[18px] text-primary font-semibold mb-5 flex items-center gap-2">
            <span class="material-symbols-outlined text-error">lock_reset</span> Ganti Password Keamanan
          </h4>
          <form method="POST" action="{{ route('petugas.profile') }}" class="space-y-4">
            @csrf
            <input type="hidden" name="_action" value="change_password">
            <div class="space-y-4">
              <div>
                <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Password Saat Ini</label>
                <input type="password" name="current_password"
                       class="w-full bg-surface-container border border-outline-variant rounded-xl px-4 py-2.5 focus:border-secondary focus:ring-1 focus:ring-secondary outline-none transition-all" required>
              </div>
              <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                  <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Password Baru</label>
                  <input type="password" name="new_password" minlength="8"
                         class="w-full bg-surface-container border border-outline-variant rounded-xl px-4 py-2.5 focus:border-secondary focus:ring-1 focus:ring-secondary outline-none transition-all" required>
                </div>
                <div>
                  <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Konfirmasi Password Baru</label>
                  <input type="password" name="new_password_confirmation" minlength="8"
                         class="w-full bg-surface-container border border-outline-variant rounded-xl px-4 py-2.5 focus:border-secondary focus:ring-1 focus:ring-secondary outline-none transition-all" required>
                </div>
              </div>
            </div>
            <div class="pt-4 flex justify-end">
              <button type="submit" class="bg-error hover:bg-opacity-90 text-white px-8 py-3 rounded-xl font-label-md text-sm transition-all shadow-md shadow-error/10">Ubah Password</button>
            </div>
          </form>
        </div>
      </div>

    </div>
  </div>
</div>

<script>
function toggleEditMode() {
  const viewMode = document.getElementById('profile-view-mode');
  const editMode = document.getElementById('profile-edit-mode');
  const btnText = document.getElementById('btn-edit-text');
  
  if (viewMode.classList.contains('hidden')) {
    viewMode.classList.remove('hidden');
    editMode.classList.add('hidden');
    btnText.textContent = "Edit Profil";
  } else {
    viewMode.classList.add('hidden');
    editMode.classList.remove('hidden');
    btnText.textContent = "Lihat Profil";
  }
}
</script>
@endsection
