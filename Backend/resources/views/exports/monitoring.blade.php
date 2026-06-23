<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Laporan Monitoring</title>
  <style>
    body { font-family: sans-serif; font-size: 11px; color: #1a1a1a; }
    table { width: 100%; border-collapse: collapse; margin-top: 16px; }
    th, td { border: 1px solid #ccc; padding: 6px 8px; text-align: left; }
    th { background: #e8f5e9; font-weight: bold; }
    h1 { font-size: 18px; margin: 0; }
    .meta { color: #666; font-size: 10px; margin-top: 4px; }
  </style>
</head>
<body>
  <h1>Laporan Hasil Monitoring</h1>
  <p class="meta">Dicetak: {{ $date }} | Total: {{ count($monitoring) }} record</p>
  <table>
    <thead>
      <tr>
        <th>Pasien</th>
        <th>Tanggal</th>
        <th>Tekanan Darah</th>
        <th>Suhu</th>
        <th>Status</th>
        <th>Petugas</th>
      </tr>
    </thead>
    <tbody>
      @foreach ($monitoring as $m)
      <tr>
        <td>{{ $m->pasien->nama_pasien ?? '-' }}</td>
        <td>{{ \Carbon\Carbon::parse($m->tanggal_monitoring)->format('d/m/Y') }}</td>
        <td>{{ $m->tekanan_darah }}</td>
        <td>{{ $m->suhu_tubuh }} °C</td>
        <td>{{ $m->status }}</td>
        <td>{{ $m->petugas->name ?? '-' }}</td>
      </tr>
      @endforeach
    </tbody>
  </table>
</body>
</html>
