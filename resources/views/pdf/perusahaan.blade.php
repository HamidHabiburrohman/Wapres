<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Data Perusahaan</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            font-size: 12px;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
        }
        .header h1 {
            margin: 0;
            font-size: 18px;
        }
        .header h3 {
            margin: 5px 0;
            font-size: 14px;
            color: #666;
        }
        .header p {
            margin: 5px 0;
            font-size: 11px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #1e3c72;
            color: white;
            font-weight: bold;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .footer {
            text-align: center;
            margin-top: 20px;
            font-size: 10px;
            color: #666;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }
        .badge {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 12px;
            font-size: 10px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>PT VALTEKINDO Global Intertek</h1>
        <h3>Laporan Data Perusahaan</h3>
        <p>Tanggal Cetak: {{ date('d-m-Y H:i:s') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Perusahaan</th>
                <th>No. Telepon</th>
                <th>Alamat</th>
                <th>Kategori</th>
            </tr>
        </thead>
        <tbody>
            @foreach($perusahaans as $item)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $item->nama_perusahaan }}</td>
                <td>{{ $item->no_tlp }}</td>
                <td>{{ $item->alamat }}</td>
                <td>{{ $item->kategori }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>Dicetak oleh: {{ Auth::user()->name }} | Total Data: {{ $perusahaans->count() }} Perusahaan</p>
    </div>
</body>
</html>