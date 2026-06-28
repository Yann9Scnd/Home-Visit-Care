@extends('layouts.admin')

@section('title', 'Tindak Lanjut')
@section('header-title', 'Tindak Lanjut Pasien')

@section('content')
<div class="space-y-4">
  @forelse ($followUps as $m)
    @php
      $isKontrol = $m->follow_up_type === 'perlu_kontrol';
      $badge = match($m->follow_up_status) {
        'terjadwal' => ['label' => 'Terjadwal', 'class' => 'bg-secondary text-white'],
        'selesai' => ['label' => 'Selesai', 'class' => 'bg-surface-container text-on-surface-variant'],
        'batal' => ['label' => 'Batal', 'class' => 'bg-error-container text-on-error-container'],
        default => ['label' => 'Menunggu', 'class' => 'bg-warning text-dark'],
      };
    @endphp
    <div class="bg-white rounded-xl border border-outline-variant p-6 hover:shadow-md transition-all">
      <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div class="flex items-center gap-4">
          <div class="w-12 h-12 rounded-full {{ $isKontrol ? 'bg-warning/20' : 'bg-error-container/30' }} flex items-center justify-center">
            <span class="material-symbols-outlined {{ $isKontrol ? 'text-warning' : 'text-error' }}">{{ $isKontrol ? 'warning' : 'emergency_home' }}</span>
          </div>
          <div>
            <p class="font-label-md text-primary font-semibold">{{ $m->pasien->nama_pasien ?? '-' }}</p>
            <p class="text-label-sm text-outline">{{ $m->pasien->kode_pasien ?? '-' }}</p>
            <p class="text-label-sm text-outline mt-1">Monitoring: {{ $m->tanggal_monitoring->format('d M Y') }} | {{ $isKontrol ? 'Kontrol' : 'Rujukan' }}</p>
          </div>
        </div>
        <div class="flex items-center gap-3">
          <span class="px-3 py-1 rounded-full text-label-sm {{ $badge['class'] }}">{{ $badge['label'] }}</span>
        </div>
      </div>

      <div class="mt-4 grid grid-cols-1 md:grid-cols-3 gap-4 p-4 bg-surface-container-low rounded-lg">
        @if ($isKontrol)
          <div>
            <p class="text-label-sm text-outline">Dokter</p>
            <p class="font-label-md text-primary">{{ $m->followUpDokter->nama_dokter ?? '-' }}</p>
          </div>
          <div>
            <p class="text-label-sm text-outline">Tanggal Kontrol</p>
            <p class="font-label-md text-primary">{{ $m->follow_up_tanggal ? $m->follow_up_tanggal->format('d M Y') : '-' }}</p>
          </div>
          <div>
            <p class="text-label-sm text-outline">Jadwal</p>
            @if ($m->jadwal)
              <a href="{{ route('admin.jadwal', ['status' => 'terjadwal']) }}" class="text-secondary font-label-md no-underline hover:underline">Lihat Jadwal</a>
            @else
              <span class="text-on-surface-variant text-label-sm">Belum dibuat</span>
            @endif
          </div>
        @else
          <div>
            <p class="text-label-sm text-outline">RS Tujuan</p>
            <p class="font-label-md text-primary">{{ $m->follow_up_rs_tujuan ?? '-' }}</p>
          </div>
          <div class="md:col-span-2">
            <p class="text-label-sm text-outline">Alasan</p>
            <p class="font-label-md text-primary">{{ $m->follow_up_alasan_rujukan ?? '-' }}</p>
          </div>
        @endif
      </div>

      @if (!$m->follow_up_status || $m->follow_up_status === 'terjadwal')
      <div class="mt-4 pt-4 border-t border-outline-variant flex justify-end gap-3">
        <form method="POST" action="{{ route('admin.tindak-lanjut-status') }}" class="inline">
          @csrf
          <input type="hidden" name="id" value="{{ $m->id }}">
          <input type="hidden" name="follow_up_status" value="batal">
          <button type="submit" class="px-4 py-2 border border-outline-variant rounded-lg text-label-sm text-on-surface-variant hover:bg-error-container/20 hover:text-error transition-all">Batalkan</button>
        </form>
        <form method="POST" action="{{ route('admin.tindak-lanjut-status') }}" class="inline">
          @csrf
          <input type="hidden" name="id" value="{{ $m->id }}">
          <input type="hidden" name="follow_up_status" value="selesai">
          <button type="submit" class="px-4 py-2 bg-secondary text-white rounded-lg text-label-sm hover:opacity-90 transition-all">Tandai Selesai</button>
        </form>
      </div>
      @endif
    </div>
  @empty
    <div class="text-center py-16 text-on-surface-variant">
      <span class="material-symbols-outlined text-5xl mb-4">check_circle</span>
      <p class="font-label-md">Tidak ada pasien yang perlu tindak lanjut.</p>
    </div>
  @endforelse

  @if ($followUps->hasPages())
    <div class="mt-4">{{ $followUps->links() }}</div>
  @endif
</div>
@endsection
