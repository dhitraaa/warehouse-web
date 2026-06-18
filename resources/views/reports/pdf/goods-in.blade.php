<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Barang Masuk</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 10px; color: #1e293b; line-height: 1.5; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 3px solid #1e40af; padding-bottom: 15px; }
        .header h1 { font-size: 18px; font-weight: 800; color: #1e293b; margin-bottom: 3px; }
        .header h2 { font-size: 13px; font-weight: 600; color: #3b82f6; margin-bottom: 8px; }
        .header .period { font-size: 10px; color: #64748b; }
        .meta { display: table; width: 100%; margin-bottom: 15px; }
        .meta-left, .meta-right { display: table-cell; width: 50%; vertical-align: top; }
        .meta-right { text-align: right; }
        .meta p { font-size: 9px; color: #64748b; margin-bottom: 2px; }
        .meta strong { color: #1e293b; }
        .summary-row { background-color: #f0f9ff; border: 1px solid #bae6fd; border-radius: 4px; padding: 10px 15px; margin-bottom: 15px; }
        .summary-row td { padding: 4px 10px; }
        .summary-label { font-size: 9px; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px; font-weight: 600; }
        .summary-value { font-size: 14px; font-weight: 800; color: #1e293b; }
        table.data { width: 100%; border-collapse: collapse; margin-bottom: 15px; }
        table.data th { background-color: #1e293b; color: #ffffff; font-size: 8px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; padding: 8px 10px; text-align: left; }
        table.data td { padding: 6px 10px; border-bottom: 1px solid #e2e8f0; font-size: 9px; }
        table.data tr:nth-child(even) { background-color: #f8fafc; }
        table.data tr:hover { background-color: #f1f5f9; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .text-green { color: #16a34a; font-weight: 700; }
        .mono { font-family: 'DejaVu Sans Mono', monospace; font-size: 8px; }
        .footer { margin-top: 25px; border-top: 1px solid #cbd5e1; padding-top: 10px; text-align: center; font-size: 8px; color: #94a3b8; }
        .page-break { page-break-after: always; }
    </style>
</head>
<body>
    <div class="header">
        <h1>WAREHOUSE MANAGEMENT SYSTEM</h1>
        <h2>Laporan Barang Masuk</h2>
        <p class="period">Periode: {{ \Carbon\Carbon::parse($date_from)->format('d M Y') }} s/d {{ \Carbon\Carbon::parse($date_to)->format('d M Y') }}</p>
    </div>

    <div class="meta">
        <div class="meta-left">
            <p>Dicetak oleh: <strong>{{ Auth::user()->name ?? 'Administrator' }}</strong></p>
            <p>Tanggal Cetak: <strong>{{ now()->format('d M Y, H:i') }} WIB</strong></p>
        </div>
        <div class="meta-right">
            <p>Total Transaksi: <strong>{{ number_format($total_transactions) }}</strong></p>
            <p>Total Kuantitas Masuk: <strong>{{ number_format($total_quantity) }} unit</strong></p>
        </div>
    </div>

    <table class="data">
        <thead>
            <tr>
                <th style="width: 5%;" class="text-center">No</th>
                <th style="width: 11%;">Tanggal</th>
                <th style="width: 10%;">Kode</th>
                <th style="width: 18%;">Nama Barang</th>
                <th style="width: 12%;">Kategori</th>
                <th style="width: 7%;" class="text-center">Satuan</th>
                <th style="width: 8%;" class="text-center">Jumlah</th>
                <th style="width: 12%;">Operator</th>
                <th style="width: 17%;">Catatan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transactions as $index => $t)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $t->transaction_date->format('d M Y') }}</td>
                    <td class="mono">{{ $t->item->code }}</td>
                    <td><strong>{{ $t->item->name }}</strong></td>
                    <td>{{ $t->item->category->name ?? '-' }}</td>
                    <td class="text-center">{{ $t->item->unit->symbol ?? '-' }}</td>
                    <td class="text-center text-green">+{{ $t->quantity }}</td>
                    <td>{{ $t->user->name ?? '-' }}</td>
                    <td>{{ $t->note ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="text-center" style="padding: 20px; color: #94a3b8;">Tidak ada data transaksi barang masuk di periode ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <p>Dokumen ini dicetak secara otomatis oleh sistem Warehouse Management System — {{ now()->format('Y') }}</p>
    </div>
</body>
</html>
