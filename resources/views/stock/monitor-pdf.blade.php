<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Pantauan Stok Produk</title>
    <style>
        body { font-family: sans-serif; font-size: 10px; color: #1e293b; line-height: 1.4; margin: 0; padding: 0; }
        .header { text-align: center; margin-bottom: 12px; padding-bottom: 8px; border-bottom: 2px solid #334155; position: relative; }
        .company-name { font-size: 18px; font-weight: bold; color: #0f172a; margin-bottom: 2px; }
        .company-sub { font-size: 9px; color: #64748b; margin-bottom: 2px; }
        .report-title { font-size: 13px; font-weight: bold; color: #1e293b; border-top: 1px dashed #cbd5e1; padding-top: 6px; margin-top: 6px; letter-spacing: 0.5px; }
        .report-period { font-size: 9.5px; color: #475569; margin-top: 3px; }

        .summary-box { margin-bottom: 12px; background: #f8fafc; padding: 8px 12px; border-radius: 6px; border: 1px solid #e2e8f0; }
        .summary-grid { width: 100%; border-collapse: collapse; }
        .summary-grid td { border: none; padding: 3px 6px; font-size: 10px; }
        .summary-val { font-size: 11.5px; font-weight: bold; }
        .text-emerald { color: #059669; }
        .text-amber { color: #d97706; }
        .text-rose { color: #e11d48; }
        .text-indigo { color: #4f46e5; }

        table.data-table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        table.data-table th, table.data-table td { border: 1px solid #cbd5e1; padding: 5px 6px; font-size: 9px; }
        table.data-table th { background-color: #f1f5f9; text-align: left; font-weight: bold; color: #334155; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .badge { font-weight: bold; padding: 2px 5px; border-radius: 3px; font-size: 8.5px; display: inline-block; }
        .badge-safe { background-color: #d1fae5; color: #065f46; }
        .badge-low { background-color: #fef3c7; color: #92400e; }
        .badge-out { background-color: #ffe4e6; color: #9f1239; }

        .footer { margin-top: 15px; font-size: 8.5px; color: #64748b; width: 100%; }
        .footer table { width: 100%; border-collapse: collapse; }
        .footer td { border: none; padding: 0; }
    </style>
</head>
<body>
    <div class="header">
        @if(file_exists(public_path('logo.png')))
            <img src="{{ public_path('logo.png') }}" alt="Logo" style="position: absolute; left: 0; top: 0; height: 48px; width: 48px; object-fit: contain; filter: invert(1);">
        @endif

        <div class="company-name">TOKO MAKMUR</div>
        <div class="company-sub">Kaliboto, Kec. Bener, Kabupaten Purworejo, Jawa Tengah &bull; Telp/WA: +62 821-3583-0272</div>

        <div class="report-title">LAPORAN PANTAUAN &amp; MONITORING STOK PRODUK</div>
        <div class="report-period">
            Dicetak: {{ \Carbon\Carbon::now()->format('d/m/Y H:i') }} WIB
            &bull; Kategori: <strong>{{ $category ? $category->name : 'Semua Kategori' }}</strong>
            &bull; Status: <strong>{{ $status === 'safe' ? 'Aman' : ($status === 'low' ? 'Menipis' : ($status === 'out_of_stock' ? 'Habis' : 'Semua Status')) }}</strong>
            @if($q)
                &bull; Pencarian: <strong>"{{ $q }}"</strong>
            @endif
        </div>
    </div>

    <!-- Summary Box -->
    <div class="summary-box">
        <table class="summary-grid">
            <tr>
                <td>
                    <span style="color: #64748b;">Total Produk:</span><br>
                    <span class="summary-val text-indigo">{{ number_format($totalItems, 0, ',', '.') }} SKU</span>
                </td>
                <td>
                    <span style="color: #64748b;">Total Fisik Stok:</span><br>
                    <span class="summary-val">{{ number_format($totalQty, 0, ',', '.') }} Unit</span>
                </td>
                <td>
                    <span style="color: #64748b;">Stok Aman:</span><br>
                    <span class="summary-val text-emerald">{{ number_format($safeCount, 0, ',', '.') }}</span>
                </td>
                <td>
                    <span style="color: #64748b;">Stok Menipis:</span><br>
                    <span class="summary-val text-amber">{{ number_format($lowCount, 0, ',', '.') }}</span>
                </td>
                <td>
                    <span style="color: #64748b;">Stok Habis:</span><br>
                    <span class="summary-val text-rose">{{ number_format($outCount, 0, ',', '.') }}</span>
                </td>
                @if(auth()->check() && auth()->user()->hasRole('admin'))
                <td style="text-align: right;">
                    <span style="color: #64748b;">Valuasi Aset (Modal):</span><br>
                    <span class="summary-val text-emerald">Rp {{ number_format($totalAsset, 0, ',', '.') }}</span>
                </td>
                @endif
            </tr>
        </table>
    </div>

    <!-- Data Table -->
    <table class="data-table">
        <thead>
            <tr>
                <th class="text-center" style="width: 24px;">No</th>
                <th style="width: 75px;">Kode SKU</th>
                <th>Nama Produk</th>
                <th style="width: 85px;">Kategori</th>
                <th class="text-center" style="width: 55px;">Stok</th>
                <th class="text-center" style="width: 50px;">Min. Stok</th>
                <th class="text-center" style="width: 45px;">Satuan</th>
                <th class="text-center" style="width: 55px;">Status</th>
                <th class="text-right" style="width: 75px;">Harga Jual</th>
                @if(auth()->check() && auth()->user()->hasRole('admin'))
                <th class="text-right" style="width: 75px;">Harga Beli</th>
                <th class="text-right" style="width: 85px;">Total Nilai</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @forelse($products as $idx => $p)
            @php
                $statusClass = 'badge-safe';
                $statusText = 'Aman';
                if ($p->stok <= 0) {
                    $statusClass = 'badge-out';
                    $statusText = 'Habis';
                } elseif ($p->stok <= $p->min_stok) {
                    $statusClass = 'badge-low';
                    $statusText = 'Menipis';
                }
            @endphp
            <tr>
                <td class="text-center">{{ $idx + 1 }}</td>
                <td style="font-family: monospace;">{{ $p->sku }}</td>
                <td><strong>{{ $p->name }}</strong></td>
                <td>{{ $p->category?->name ?? '-' }}</td>
                <td class="text-center"><strong>{{ number_format($p->stok, 0, ',', '.') }}</strong></td>
                <td class="text-center">{{ number_format($p->min_stok, 0, ',', '.') }}</td>
                <td class="text-center">{{ $p->satuan }}</td>
                <td class="text-center">
                    <span class="badge {{ $statusClass }}">{{ $statusText }}</span>
                </td>
                <td class="text-right">Rp {{ number_format($p->harga_jual, 0, ',', '.') }}</td>
                @if(auth()->check() && auth()->user()->hasRole('admin'))
                <td class="text-right">Rp {{ number_format($p->harga_beli, 0, ',', '.') }}</td>
                <td class="text-right"><strong>Rp {{ number_format($p->stok * $p->harga_beli, 0, ',', '.') }}</strong></td>
                @endif
            </tr>
            @empty
            <tr>
                <td colspan="{{ (auth()->check() && auth()->user()->hasRole('admin')) ? 11 : 9 }}" class="text-center" style="padding: 20px; color: #64748b;">
                    Tidak ada data produk yang memenuhi kriteria filter.
                </td>
            </tr>
            @endforelse
        </tbody>
        @if(count($products) > 0 && auth()->check() && auth()->user()->hasRole('admin'))
        <tfoot>
            <tr style="background-color: #f8fafc; font-weight: bold;">
                <td colspan="4" class="text-right">TOTAL:</td>
                <td class="text-center">{{ number_format($totalQty, 0, ',', '.') }}</td>
                <td colspan="4"></td>
                <td class="text-right">Rp {{ number_format($products->sum('harga_beli'), 0, ',', '.') }}</td>
                <td class="text-right">Rp {{ number_format($totalAsset, 0, ',', '.') }}</td>
            </tr>
        </tfoot>
        @endif
    </table>

    <div class="footer">
        <table>
            <tr>
                <td>Laporan ini digenerate secara otomatis oleh Sistem POS Toko Makmur.</td>
                <td style="text-align: right;">Dicetak oleh: {{ auth()->user()?->name ?? 'Sistem' }}</td>
            </tr>
        </table>
    </div>
</body>
</html>
