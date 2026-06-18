<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Ledger Inventaris</title>
    <style>
        *{margin:0;padding:0;box-sizing:border-box}
        body{font-family:'DejaVu Sans',sans-serif;font-size:10px;color:#1e293b;line-height:1.5}
        .header{text-align:center;margin-bottom:20px;border-bottom:3px solid #1e40af;padding-bottom:15px}
        .header h1{font-size:18px;font-weight:800;color:#1e293b;margin-bottom:3px}
        .header h2{font-size:13px;font-weight:600;color:#3b82f6;margin-bottom:8px}
        .header .period{font-size:10px;color:#64748b}
        .meta{display:table;width:100%;margin-bottom:15px}
        .meta-left,.meta-right{display:table-cell;width:50%;vertical-align:top}
        .meta-right{text-align:right}
        .meta p{font-size:9px;color:#64748b;margin-bottom:2px}
        .meta strong{color:#1e293b}
        table.data{width:100%;border-collapse:collapse;margin-bottom:15px}
        table.data th{background:#1e293b;color:#fff;font-size:8px;font-weight:700;text-transform:uppercase;letter-spacing:.5px;padding:8px 10px;text-align:left}
        table.data td{padding:6px 10px;border-bottom:1px solid #e2e8f0;font-size:9px}
        table.data tr:nth-child(even){background:#f8fafc}
        table.data tr:hover{background:#f1f5f9}
        .text-center{text-align:center}
        .text-right{text-align:right}
        .badge{display:inline-block;padding:2px 6px;border-radius:4px;font-size:8px}
        .badge-in{background:#d1fae5;color:#047857}
        .badge-out{background:#fee2e2;color:#b91c1c}
        .badge-mutation{background:#e0e7ff;color:#4f46e5}
        .footer{margin-top:25px;border-top:1px solid #cbd5e1;padding-top:10px;text-align:center;font-size:8px;color:#94a3b8}
    </style>
</head>
<body>
    <div class="header">
        <h1>WAREHOUSE MANAGEMENT SYSTEM</h1>
        <h2>Laporan Ledger Inventaris</h2>
        <p class="period">Periode: {{ \Carbon\Carbon::parse($date_from)->format('d M Y') }} – {{ \Carbon\Carbon::parse($date_to)->format('d M Y') }}</p>
    </div>
    <div class="meta">
        <div class="meta-left">
            <p>Dicetak oleh: <strong>{{ Auth::user()->name ?? 'Administrator' }}</strong></p>
            <p>Tanggal Cetak: <strong>{{ now()->format('d M Y, H:i') }} WIB</strong></p>
        </div>
        <div class="meta-right">
            <p>Total Log: <strong>{{ number_format($total) }}</strong></p>
        </div>
    </div>
    <table class="data">
        <thead>
            <tr>
                <th class="text-center" style="width:5%">No</th>
                <th style="width:12%">Waktu</th>
                <th style="width:10%">Kode</th>
                <th style="width:20%">Nama Barang</th>
                <th style="width:12%">Jenis</th>
                <th class="text-center" style="width:8%">Stok Awal</th>
                <th class="text-center" style="width:8%">Perubahan</th>
                <th class="text-center" style="width:8%">Stok Akhir</th>
                <th style="width:12%">Operator</th>
                <th style="width:15%">Catatan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($histories as $i => $h)
                <tr>
                    <td class="text-center">{{ $i+1 }}</td>
                    <td>{{ $h->created_at->format('d M Y H:i') }}</td>
                    <td class="mono">{{ $h->item->code ?? '-' }}</td>
                    <td>{{ $h->item->name ?? '-' }}</td>
                    <td>
                        @php
                            $badgeClass = match($h->type) {
                                'in'       => 'badge-in',
                                'out'      => 'badge-out',
                                'mutation' => 'badge-mutation',
                                default    => 'badge'
                            };
                            $label = match($h->type) {
                                'in'       => 'Masuk',
                                'out'      => 'Keluar',
                                'mutation' => 'Mutasi',
                                default    => 'Lainnya'
                            };
                        @endphp
                        <span class="badge {{ $badgeClass }}">{{ $label }}</span>
                    </td>
                    <td class="text-center">{{ $h->quantity_before }}</td>
                    <td class="text-center">
                        @if($h->quantity_change > 0)
                            <span class="text-green">+{{ $h->quantity_change }}</span>
                        @elseif($h->quantity_change < 0)
                            <span class="text-red">{{ $h->quantity_change }}</span>
                        @else
                            0
                        @endif
                    </td>
                    <td class="text-center">{{ $h->quantity_after }}</td>
                    <td>{{ $h->user->name ?? '-' }}</td>
                    <td>{{ $h->note ?? '-' }}</td>
                </tr>
            @empty
                <tr><td colspan="10" class="text-center" style="padding:20px;color:#94a3b8;">Tidak ada log inventaris untuk periode ini.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="footer"><p>Dicetak otomatis oleh WMS — {{ now()->format('Y') }}</p></div>
</body>
</html>
