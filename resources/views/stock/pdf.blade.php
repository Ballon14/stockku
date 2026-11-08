<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Kartu Stok - Laporan Mutasi</title>
    <style>
        body { font-family: sans-serif; font-size: 11px; color: #1e293b; line-height: 1.4; }
        .header { text-align: center; margin-bottom: 15px; padding-bottom: 10px; border-bottom: 2px solid #334155; position: relative; }
        .company-name { font-size: 20px; font-weight: bold; color: #0f172a; margin-bottom: 2px; }
        .company-sub { font-size: 10px; color: #64748b; margin-bottom: 2px; }
        .report-title { font-size: 14px; font-weight: bold; color: #1e293b; border-top: 1px dashed #cbd5e1; padding-top: 8px; margin-top: 8px; letter-spacing: 0.5px; }
        .report-period { font-size: 11px; color: #475569; margin-top: 3px; }
        
        .summary-box { margin-bottom: 15px; background: #f8fafc; padding: 10px 15px; border-radius: 6px; border: 1px solid #e2e8f0; }
        .summary-grid { width: 100%; border-collapse: collapse; }
        .summary-grid td { border: none; padding: 4px 8px; font-size: 11px; }
        .summary-val { font-size: 13px; font-weight: bold; }
        .text-emerald { color: #059669; }
        .text-rose { color: #e11d48; }

        table.data-table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        table.data-table th, table.data-table td { border: 1px solid #cbd5e1; padding: 6px 7px; font-size: 10px; }
        table.data-table th { background-color: #f1f5f9; text-align: left; font-weight: bold; color: #334155; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .badge { font-weight: bold; padding: 2px 4px; border-radius: 3px; font-size: 9px; }
        .badge-in { background-color: #d1fae5; color: #065f46; }
        .badge-out { background-color: #ffe4e6; color: #9f1239; }
        .badge-adj { background-color: #fef3c7; color: #92400e; }
        .badge-ret { background-color: #ede9fe; color: #5b21b6; }
    </style>
</head>
<body>
    <div class="header">
        @if(file_exists(public_path('logo.png')))
            <img src="{{ public_path('logo.png') }}" alt="Logo" style="position: absolute; left: 0; top: 5px; height: 55px; width: 55px; object-fit: contain; filter: invert(1);">
        @endif
        
        <div class="company-name">TOKO MAKMUR</div>
        <div class="company-sub">Kaliboto, Kec. Bener, Kabupaten Purworejo, Jawa Tengah &bull; Telp/WA: +62 821-3583-0272</div>
        
        <div class="report-title">KARTU STOK & RIWAYAT MUTASI STOK</div>
        <div class="report-period">
            @if($startDate && $endDate)
                Periode: {{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }} s/d {{ \Carbon\Carbon::parse($endDate)->format('d/m/Y') }}
            @elseif($startDate)
                Sejak: {{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }}
            @elseif($endDate)
                Sampai: {{ \Carbon\Carbon::parse($endDate)->format('d/m/Y') }}
            @else
                Periode: Semua Riwayat
            @endif
            @if($category)
                &bull; Kategori: <strong>{{ $category->name }}</strong>
            @endif
            @if($product)
                &bull; Produk: <strong>[{{ $product->sku }}] {{ $product->name }}</strong>
            @endif
        </div>
    </div>

    <!-- Summary Box -->
    <div class="summary-box">
        <table class="summary-grid">
            <tr>
                <td>
                    <span style="color: #64748b;">Total Mutasi:</span><br>
                    <span class="summary-val">{{ count($movements) }} Catatan</span>
                </td>
                <td>
                    <span style="color: #64748b;">Total Qty Masuk:</span><br>
                    <span class="summary-val text-emerald">+{{ number_format($totalIn, 0, ',', '.') }}</span>
                </td>
                <td>
                    <span style="color: #64748b;">Total Qty Keluar:</span><br>
                    <span class="summary-val text-rose">-{{ number_format($totalOut, 0, ',', '.') }}</span>
                </td>
                @if($product)
                <td>
                    <span style="color: #64748b;">Sisa Stok Terkini:</span><br>
                    <span class="summary-val" style="color: #4f46e5;">{{ $product->stok }} {{ $product->satuan }}</span>
                </td>
                @endif
            </tr>
        </table>
    </div>

    <!-- Data Table -->
    <table class="data-table">
        <thead>
            <tr>
                <th class="text-center" style="width: 25px;">No</th>
                <th style="width: 95px;">Waktu</th>
                <th style="width: 80px;">SKU</th>
                <th>Nama Produk</th>
                <th style="width: 90px;">Kategori</th>
                <th class="text-center" style="width: 75px;">Tipe</th>
                <th class="text-center" style="width: 55px;">Masuk</th>
                <th class="text-center" style="width: 55px;">Keluar</th>
                <th class="text-center" style="width: 60px;">Sisa</th>
                <th>Keterangan</th>
                <th style="width: 75px;">Petugas</th>
            </tr>
        </thead>
        <tbody>
            @forelse($movements as $idx => $m)
            @php
                $isMasuk = ($m->type === 'in' || $m->type === 'return' || ($m->type === 'adjustment' && $m->qty > 0));
                $isKeluar = ($m->type === 'out' || ($m->type === 'adjustment' && $m->qty < 0));
                $badgeClass = match($m->type) {
                    'in' => 'badge-in',
                    'out' => 'badge-out',
                    'adjustment' => 'badge-adj',
                    'return' => 'badge-ret',
                    default => '',
                };
            @endphp
            <tr>
                <td class="text-center">{{ $idx + 1 }}</td>
                <td>{{ $m->created_at->format('d/m/Y H:i') }}</td>
                <td style="font-family: monospace;">{{ $m->product?->sku ?? '-' }}</td>
                <td><strong>{{ $m->product?->name ?? '-' }}</strong></td>
                <td>{{ $m->product?->category?->name ?? '-' }}</td>
                <td class="text-center">
                    <span class="badge {{ $badgeClass }}">{{ $m->type_label }}</span>
                </td>
                <td class="text-center" style="color: #059669; font-weight: bold;">
                    {{ $isMasuk ? '+' . $m->qty : '-' }}
                </td>
                <td class="text-center" style="color: #e11d48; font-weight: bold;">
                    {{ $isKeluar ? '-' . abs($m->qty) : '-' }}
                </td>
                <td class="text-center" style="font-weight: bold;">{{ $m->stok_sesudah }}</td>
                <td style="color: #475569;">{{ $m->keterangan ?: '-' }}</td>
                <td>{{ $m->user?->name ?? 'Sistem' }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="11" class="text-center" style="padding: 20px; color: #94a3b8;">Tidak ada data riwayat mutasi stok untuk kriteria filter ini.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div style="margin-top: 30px; text-align: right; font-size: 10px; color: #64748b;">
        <p>Dicetak pada: {{ now()->translatedFormat('l, d F Y H:i:s') }} &bull; Oleh: {{ auth()->user()->name ?? 'Administrator' }}</p>
    </div>
</body>
</html>
