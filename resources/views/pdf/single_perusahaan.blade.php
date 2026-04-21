<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Detail Perusahaan</title>
    <style>
        body { font-family: 'Arial', sans-serif; font-size: 12px; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #333; padding-bottom: 10px; }
        .header h1 { margin: 0; font-size: 18px; }
        .header h3 { margin: 5px 0; font-size: 14px; color: #666; }
        .info-table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        .info-table th, .info-table td { border: 1px solid #ddd; padding: 10px; }
        .info-table th { width: 30%; background-color: #f0f0f0; }
        .footer { text-align: center; margin-top: 20px; font-size: 10px; color: #666; }
    </style>
</head>
<body>
    <div class="header">
        <h1>PT VALTEKINDO Global Intertek</h1>
        <h3>Detail Data Perusahaan</h3>
        <p>Tanggal Cetak: {{ date('d-m-Y H:i:s') }}</p>
    </div>

    <table class="info-table">
        <tr><th>Nama Perusahaan</th><td>{{ $perusahaan->nama_perusahaan }}</td></tr>
        <tr><th>No. Telepon</th><td>{{ $perusahaan->no_tlp }}</td></tr>
        <tr><th>Alamat</th><td>{{ $perusahaan->alamat }}</td></tr>
        <tr><th>Kategori</th><td>{{ $perusahaan->kategori }}</td></tr>
        <tr><th>Status</th><td>{{ $perusahaan->status ?? 'Belum Ditentukan' }}</td></tr>
        @if($perusahaan->gmaps_url)
        <tr><th>Google Maps</th><td>{{ $perusahaan->gmaps_url }}</td></tr>
        @endif
    </table>

    <div class="footer">
        <p>Dicetak oleh: {{ Auth::user()->name }}</p>
    </div>
</body>
</html>