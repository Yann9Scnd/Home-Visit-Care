@extends('layouts.admin')

@section('title', 'Log Aktivitas')
@section('header-title', 'Log Aktivitas')

@section('header-actions')
<div class="flex items-center gap-4">
  <span class="text-label-sm text-on-surface-variant">Menampilkan {{ $logs->count() }} entri</span>
  <a href="{{ route('admin.activity-logs') }}" class="text-secondary font-label-sm no-underline hover:underline">Muat Ulang</a>
</div>
@endsection

@section('content')
<div class="bg-white rounded-xl border border-outline-variant overflow-hidden">
  <div class="overflow-x-auto">
    <table class="w-full text-left border-collapse">
      <thead>
        <tr class="bg-surface-container-low border-b border-outline-variant">
          <th class="px-6 py-4 font-label-sm text-on-surface-variant uppercase">Waktu</th>
          <th class="px-6 py-4 font-label-sm text-on-surface-variant uppercase">Aksi</th>
          <th class="px-6 py-4 font-label-sm text-on-surface-variant uppercase">Deskripsi</th>
          <th class="px-6 py-4 font-label-sm text-on-surface-variant uppercase">Pengguna</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-outline-variant">
        @forelse ($logs as $log)
          <tr class="hover:bg-surface-container-low transition-colors">
            <td class="px-6 py-4 text-label-sm text-on-surface-variant whitespace-nowrap">
              {{ $log->created_at->format('d M Y H:i') }}
            </td>
            <td class="px-6 py-4">
              <span class="px-3 py-1 rounded-full text-label-sm
                {{ match($log->action) {
                  'created' => 'bg-primary-fixed text-primary',
                  'updated' => 'bg-secondary-fixed text-secondary',
                  'deleted' => 'bg-error-container text-error',
                  default   => 'bg-surface-container-low text-on-surface-variant',
                } }}">
                {{ match($log->action) {
                  'created' => 'Dibuat',
                  'updated' => 'Diperbarui',
                  'deleted' => 'Dihapus',
                  default   => ucfirst($log->action),
                } }}
              </span>
            </td>
            <td class="px-6 py-4 font-label-md text-primary max-w-md truncate">
              {{ $log->description }}
            </td>
            <td class="px-6 py-4 font-label-sm text-on-surface-variant">
              {{ $log->user->name ?? ($log->user_name ?? '-') }}
            </td>
          </tr>
        @empty
          <tr><td colspan="4" class="px-6 py-12 text-center text-on-surface-variant">Belum ada log aktivitas.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  @if ($logs->hasPages())
    <div class="px-6 py-4 bg-surface-container-low border-t border-outline-variant">
      {{ $logs->links() }}
    </div>
  @endif
</div>
@endsection
