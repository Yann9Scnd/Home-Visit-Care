@php
    $currentRoute = Route::currentRouteName();
@endphp
@extends('layouts.admin')

@section('title', 'Peta Pasien')

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<style>
  .leaflet-popup-content-wrapper { border-radius: 10px; }
  .leaflet-popup-content { margin: 12px 16px; font-size: 14px; }
  .leaflet-popup-content h3 { margin: 0 0 4px 0; font-size: 16px; color: #0369a1; }
  .leaflet-popup-content p { margin: 2px 0; color: #475569; }
  .leaflet-popup-content .badge { display: inline-block; padding: 2px 8px; border-radius: 999px; font-size: 11px; font-weight: 600; margin-top: 6px; }
  .pasien-card.active { border-color: #0369a1; background: #f0f9ff; }
  .dark .pasien-card.active { border-color: #38bdf8; background: #0c4a6e; }
</style>
@endpush

@section('content')
<div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3 mb-6">
    <h1 class="font-headline-lg text-headline-lg text-primary truncate">Peta Pasien</h1>
    <span class="text-body-sm text-on-surface-variant">{{ $pasienList->count() }} pasien dengan lokasi</span>
</div>

@if($pasienList->isEmpty())
    <div class="bg-surface-container-low p-8 rounded-xl border border-outline-variant text-center">
        <span class="material-symbols-outlined text-5xl text-on-surface-variant mb-3">map</span>
        <p class="text-body-md text-on-surface-variant">Belum ada data koordinat pasien. Silakan atur koordinat di halaman detail pasien.</p>
    </div>
@else
<div class="flex flex-col lg:flex-row gap-6">
    <div class="w-full lg:w-2/5 space-y-3 overflow-y-auto max-h-[70vh] pr-1">
        @foreach ($pasienList as $p)
        <div class="pasien-card bg-white rounded-xl border border-outline-variant p-4 cursor-pointer transition-all hover:shadow-md"
             data-lat="{{ $p->latitude }}" data-lng="{{ $p->longitude }}" data-index="{{ $loop->index }}"
             onclick="fokusPasien({{ $loop->index }})">
            <div class="flex items-start justify-between gap-2">
                <div class="min-w-0">
                    <h3 class="font-label-md text-label-md text-primary truncate">{{ $p->nama_pasien }}</h3>
                    <p class="text-label-sm text-outline">{{ $p->kode_pasien }}</p>
                </div>
                <span class="shrink-0 px-3 py-1 rounded-full bg-surface-container text-on-surface-variant text-label-sm">
                    {{ ucfirst(str_replace('_', ' ', $p->kategori_pasien)) }}
                </span>
            </div>
            <p class="text-body-sm text-on-surface-variant mt-2 line-clamp-2">{{ $p->alamat }}</p>
            <div class="flex items-center gap-2 mt-2">
                <span class="text-label-sm text-outline">{{ $p->latitude }}, {{ $p->longitude }}</span>
                <a href="https://www.google.com/maps?q={{ $p->latitude }},{{ $p->longitude }}" target="_blank"
                   class="ms-auto text-secondary hover:text-secondary/80 no-underline text-label-sm flex items-center gap-1">
                    <span class="material-symbols-outlined text-[16px]">open_in_new</span> GMaps
                </a>
            </div>
        </div>
        @endforeach
    </div>
    <div class="w-full lg:w-3/5">
        <div id="map" class="h-[70vh] rounded-xl border border-outline-variant z-0"></div>
    </div>
</div>
@endif
@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
var map, markers = [], bounds = [], pasienData = [];

document.addEventListener('DOMContentLoaded', function () {
    pasienData = @json($pasienList);

    map = L.map('map').setView([-7.9666, 112.6326], 11);

    L.tileLayer('{{ config("services.leaflet.tile_url") }}', {
        attribution: '{!! config("services.leaflet.attribution") !!}',
        maxZoom: 19,
    }).addTo(map);

    var kategoriLabels = {
        'lansia': 'Lansia', 'hipertensi': 'Hipertensi', 'diabetes': 'Diabetes',
        'post_stroke': 'Post Stroke', 'hamil': 'Ibu Hamil', 'anak': 'Anak', 'bayi': 'Bayi',
        'pasca_rawat': 'Pasca Rawat', 'lainnya': 'Lainnya'
    };

    pasienData.forEach(function (p, i) {
        var lat = parseFloat(p.latitude);
        var lng = parseFloat(p.longitude);
        if (isNaN(lat) || isNaN(lng)) return;

        var marker = L.marker([lat, lng]).addTo(map);
        markers.push(marker);
        bounds.push([lat, lng]);

        var kategori = kategoriLabels[p.kategori_pasien] || p.kategori_pasien;

        marker.bindPopup(
            '<h3>' + p.nama_pasien + '</h3>' +
            '<p><strong>Kode:</strong> ' + p.kode_pasien + '</p>' +
            '<p><strong>Kategori:</strong> ' + kategori + '</p>' +
            '<p><strong>Alamat:</strong> ' + p.alamat + '</p>' +
            '<a href="https://www.google.com/maps?q=' + lat + ',' + lng + '" target="_blank" class="badge" style="background:#e0f2fe;color:#0369a1;text-decoration:none;">Buka di Google Maps</a>'
        );

        marker.on('click', function () {
            fokusPasien(i);
        });
    });

    if (bounds.length > 0) {
        map.fitBounds(bounds, { padding: [50, 50] });
    }
});

function fokusPasien(index) {
    var p = pasienData[index];
    if (!p) return;

    var lat = parseFloat(p.latitude);
    var lng = parseFloat(p.longitude);
    if (isNaN(lat) || isNaN(lng)) return;

    map.setView([lat, lng], 15, { animate: true });

    if (markers[index]) {
        markers[index].openPopup();
    }

    document.querySelectorAll('.pasien-card').forEach(function (el) {
        el.classList.remove('active');
    });
    var card = document.querySelector('.pasien-card[data-index="' + index + '"]');
    if (card) {
        card.classList.add('active');
        card.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }
}
</script>
@endpush
