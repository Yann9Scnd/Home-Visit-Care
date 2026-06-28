@extends('layouts.petugas')

@section('title', 'Visit Schedule')

@section('content')
<div class="space-y-4">
  @forelse ($jadwalList as $j)
    <div class="bg-white rounded-xl border border-outline-variant p-6 hover:shadow-lg transition-all">
      <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div class="flex items-center gap-4">
          <div class="w-12 h-12 rounded-xl bg-primary-fixed flex items-center justify-center text-primary">
            <span class="material-symbols-outlined">event</span>
          </div>
          <div>
            <p class="font-label-md text-primary font-semibold">{{ \Carbon\Carbon::parse($j->tanggal_kunjungan)->format('l, d M Y') }}</p>
            <p class="text-label-sm text-outline">{{ $j->jam_mulai }} – {{ $j->jam_selesai }} WIB</p>
          </div>
        </div>
        <div class="flex flex-col md:flex-row items-start md:items-center gap-4 md:gap-8">
          <div>
            <p class="text-label-sm text-outline">Pasien</p>
            <p class="font-label-md text-primary">{{ $j->pasien->nama_pasien ?? '-' }}</p>
          </div>
          <div>
            <p class="text-label-sm text-outline">Alamat</p>
            <p class="font-label-md text-primary">{{ $j->pasien->alamat ?? '-' }}</p>
          </div>
          <div>
            <p class="text-label-sm text-outline">Dokter</p>
            <p class="font-label-md text-primary">{{ $j->dokter->nama_dokter ?? '-' }}</p>
          </div>
          <div>
            <p class="text-label-sm text-outline">Jenis</p>
            <p class="font-label-md text-primary">{{ $j->jenis_kunjungan }}</p>
          </div>
          <span class="px-3 py-1 rounded-full bg-secondary-container text-on-secondary-container text-label-sm whitespace-nowrap">{{ ucfirst($j->status_jadwal) }}</span>
        </div>
      </div>
    </div>
  @empty
    <div class="text-center py-12 text-on-surface-variant">Belum ada jadwal kunjungan.</div>
  @endforelse
</div>
@endsection
