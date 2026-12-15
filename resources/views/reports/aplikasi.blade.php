<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Data Aplikasi Mobile</title>
    <style>
        body {
            font-family: DejaVu Sans, Arial, sans-serif;
            font-size: 10px;
            color: #182230;
            margin: 14px;
        }
        .header {
            border-bottom: 2px solid #176B54;
            padding-bottom: 8px;
            margin-bottom: 12px;
        }
        .title {
            font-size: 16px;
            font-weight: bold;
            margin: 0 0 4px 0;
            color: #182230;
        }
        .subtitle {
            font-size: 10px;
            color: #475569;
            margin: 0;
        }
        .meta {
            width: 100%;
            margin-bottom: 12px;
            border-collapse: collapse;
            font-size: 9.5px;
        }
        .meta td {
            padding: 3px 6px 3px 0;
            color: #334155;
        }
        table.data {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }
        table.data thead th {
            background-color: #F1F3F6;
            color: #182230;
            font-weight: bold;
            font-size: 9.5px;
            text-align: left;
            padding: 7px 6px;
            border: 1px solid #CBD5E1;
        }
        table.data tbody td {
            padding: 6px;
            border: 1px solid #CBD5E1;
            vertical-align: top;
            word-wrap: break-word;
            overflow-wrap: break-word;
        }
        .thumb {
            width: 38px;
            height: 38px;
            object-fit: cover;
            border: 1px solid #D9DEE5;
        }
        .no-img {
            font-size: 8px;
            color: #64748B;
            text-align: center;
        }
        .mono {
            font-family: DejaVu Sans Mono, monospace;
        }
        .empty {
            text-align: center;
            padding: 20px;
            color: #64748B;
            font-style: italic;
        }
        .footer {
            margin-top: 12px;
            font-size: 8.5px;
            color: #64748B;
            text-align: right;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1 class="title">Laporan Data Aplikasi Mobile</h1>
        <p class="subtitle">AppDirectory &mdash; UAS Rekayasa Web (Paket Soal 3)</p>
    </div>

    <table class="meta">
        <tr>
            <td style="width: 18%;"><strong>Nama Mahasiswa</strong></td>
            <td style="width: 32%;">: {{ $mahasiswaNama }}</td>
            <td style="width: 18%;"><strong>Waktu Ekspor</strong></td>
            <td style="width: 32%;">: {{ $generatedAt->format('d/m/Y H:i:s') }} WIB</td>
        </tr>
        <tr>
            <td><strong>NIM</strong></td>
            <td class="mono">: {{ $mahasiswaNim }}</td>
            <td><strong>Total Data</strong></td>
            <td class="mono">: {{ $totalData }} aplikasi</td>
        </tr>
    </table>

    <table class="data">
        <thead>
            <tr>
                <th style="width: 7%;">ID</th>
                <th style="width: 9%;">Gambar</th>
                <th style="width: 18%;">Nama Aplikasi</th>
                <th style="width: 16%;">Developer</th>
                <th style="width: 10%;">Versi</th>
                <th style="width: 40%;">Deskripsi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($aplikasi as $app)
                <tr>
                    <td class="mono">{{ $app->id_aplikasi }}</td>
                    <td style="text-align: center;">
                        @if ($app->pdf_image_data_uri)
                            <img src="{{ $app->pdf_image_data_uri }}" alt="{{ $app->nama_aplikasi }}" class="thumb">
                        @elseif (! $gdEnabled)
                            <div style="width:36px;height:36px;margin:0 auto;background:#E8F3EF;border:1px solid #CFE3DC;color:#176B54;font-weight:bold;font-size:11px;line-height:36px;text-align:center;">
                                {{ strtoupper(substr($app->nama_aplikasi, 0, 2)) }}
                            </div>
                            <div class="no-img" style="margin-top:2px;">(PHP GD nonaktif)</div>
                        @else
                            <span class="no-img">Tidak ada gambar</span>
                        @endif
                    </td>
                    <td><strong>{{ $app->nama_aplikasi }}</strong></td>
                    <td>{{ $app->developer }}</td>
                    <td class="mono">{{ $app->versi }}</td>
                    <td>{{ $app->deskripsi }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="empty">Tidak ada data aplikasi mobile yang tersimpan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dicetak dari sistem AppDirectory &middot; {{ $generatedAt->format('d/m/Y H:i') }} WIB
    </div>
</body>
</html>
