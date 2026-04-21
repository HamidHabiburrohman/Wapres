<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Data Non Prospek</title>
    <style>
        body { font-family: 'Arial', sans-serif; font-size: 12px; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #dc3545; padding-bottom: 10px; }
        .header h1 { margin: 0; font-size: 18px; color: #dc3545; }
        .header h3 { margin: 5px 0; font-size: 14px; color: #666; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #dc3545; color: white; }
        tr:nth-child(even) { background-color: #f9f9f9; }
        .footer { text-align: center; margin-top: 20px; font-size: 10px; color: #666; }
    </style>
</head>
<body>
    <div class="header">
        <h1>PT VALTEKINDO Global Intertek</h1>
        <h3>Laporan Data Non Prospek</h3>
        <p>Tanggal Cetak: {{ date('d-m-Y H:i:s') }}</p>
    </div>

    <table>
        <thead>
            <tr><th>No</th><th>Nama Perusahaan</th><th>Kategori</th><th>Tanggal Non Prospek</th><th>Alasan</th></tr>
        </thead>
        <tbody>
            @foreach($data as $item)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $item->perusahaan->nama_perusahaan ?? '-' }}</td>
                <td>{{ $item->perusahaan->kategori ?? '-' }}</td>
                <td>{{ $item->tanggal_non_prospek ? $item->tanggal_non_prospek->format('d/m/Y') : '-' }}</td>
                <td>{{ $item->alasan ?? '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>Total Data Non Prospek: {{ $data->count() }} Perusahaan</p>
    </div>
</body>
</html>