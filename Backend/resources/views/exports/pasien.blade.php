<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Laporan Data Pasien</title>
  <style>
    body { font-family: sans-serif; font-size: 11px; color: #1a1a1a; }
    table { width: 100%; border-collapse: collapse; margin-top: 16px; }
    th, td { border: 1px solid #ccc; padding: 6px 8px; text-align: left; }
    th { background: #e3f2fd; font-weight: bold; }
    h1 { font-size: 18px; margin: 0; }
    .meta { color: #666; font-size: 10px; margin-top: 4px; }
  </style>
</head>
<body>
  <h1>Laporan Data Pasien</h1>
  <p class="meta">Dicetak: {{ $date }} | Total: {{ count($pasien) }} pasien</p>
  <table>
    <thead>
      <tr>
        <th>Kode</th>
        <th>Nama Pasien</th>
        <th>NIK</th>
        <th>Kategori</th>
        <th>HP Keluarga</th>
        <th>Jml Monitoring</th>
      </tr>
    </thead>
    <tbody>
      @foreach ($pasien as $p)
      <tr>
        <td>{{ $p->kode_pasien }}</td>
        <td>{{ $p->nama_pasien }}</td>
        <td>{{ $p->nik_dummy }}</td>
        <td>{{ $p->kategori_pasien }}</td>
        <td>{{ $p->nomor_hp_keluarga }}</td>
        <td>{{ $p->monitorings->count() }}</td>
      </tr>
      @endforeach
    </tbody>
  </table>
</body>
</html>
