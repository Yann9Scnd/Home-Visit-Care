@extends('layouts.petugas')

@section('title', 'Notifikasi')

@section('header-actions')
<form method="POST" class="inline">
  @csrf
  <input type="hidden" name="_action" value="mark_all_read">
  <button type="submit" class="px-4 py-2 border border-outline-variant rounded-lg text-label-sm cursor-pointer hover:bg-surface-container-low transition-all"
    {{ $unreadCount === 0 ? 'disabled' : '' }}>
    Tandai Semua Dibaca
  </button>
</form>
@endsection

@section('content')
<div class="max-w-3xl mx-auto w-full space-y-3">
  @forelse ($notifs as $n)
    <div class="p-4 rounded-lg border {{ $n->is_read ? 'bg-white border-outline-variant' : 'bg-primary-fixed border-primary' }} flex items-start justify-between gap-4">
      <div class="flex items-start gap-3">
        <span class="material-symbols-outlined {{ $n->is_read ? 'text-on-surface-variant' : 'text-primary' }}">
          {{ $n->is_read ? 'notifications' : 'notifications_active' }}
        </span>
        <div>
          <p class="font-label-md">{{ $n->message }}</p>
          <p class="text-label-sm text-on-surface-variant mt-1">{{ $n->created_at->format('d M Y H:i') }}</p>
        </div>
      </div>
      @if (!$n->is_read)
        <form method="POST" class="inline">
          @csrf
          <input type="hidden" name="_action" value="mark_read">
          <input type="hidden" name="id" value="{{ $n->id }}">
          <button type="submit" class="text-label-sm text-secondary hover:underline cursor-pointer bg-transparent border-none">Tandai dibaca</button>
        </form>
      @endif
    </div>
  @empty
    <div class="text-center py-12 text-on-surface-variant">
      <span class="material-symbols-outlined text-4xl mb-2">notifications_off</span>
      <p class="font-label-md">Tidak ada notifikasi.</p>
    </div>
  @endforelse

  @if ($notifs->hasPages())
    <div class="mt-4">
      {{ $notifs->links() }}
    </div>
  @endif
</div>
@endsection
