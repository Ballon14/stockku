<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Struk - {{ $sale->invoice_number }}</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: 'Courier New', Courier, monospace; 
            font-size: {{ ($storeSettings['paper_width'] ?? '58mm') === '80mm' ? '12px' : '11px' }}; 
            width: 100%; 
            max-width: {{ ($storeSettings['paper_width'] ?? '58mm') === '80mm' ? '360px' : '280px' }}; 
            margin: 0 auto; 
            padding: 8px 10px; 
            color: #000;
            background: #fff;
        }
        .center { text-align: center; }
        .right { text-align: right; }
        .bold { font-weight: bold; }
        .line { border-top: 1px dashed #000; margin: 5px 0; }
        .double-line { border-top: 2px double #000; margin: 5px 0; }
        table { width: 100%; border-collapse: collapse; }
        td { padding: 2px 0; vertical-align: top; }
        .logo { 
            font-size: {{ ($storeSettings['paper_width'] ?? '58mm') === '80mm' ? '18px' : '16px' }}; 
            font-weight: bold; 
            margin-bottom: 2px; 
            text-transform: uppercase;
        }
        @media print { 
            body { 
                width: {{ ($storeSettings['paper_width'] ?? '58mm') === '80mm' ? '80mm' : '58mm' }} !important; 
                max-width: {{ ($storeSettings['paper_width'] ?? '58mm') === '80mm' ? '80mm' : '58mm' }} !important; 
                padding: 0 !important; 
                margin: 0 !important; 
            } 
            .no-print { display: none !important; } 
        }
    </style>
</head>
<body>
    <div class="center">
        @if(($storeSettings['show_logo'] ?? true) && file_exists(public_path('logo.png')))
        <div style="margin-bottom: 4px;">
            <img src="{{ asset('logo.png') }}" style="max-height: 38px; filter: invert(1) grayscale(100%); object-fit: contain;">
        </div>
        @endif
        <div class="logo">{{ $storeSettings['name'] ?? 'TOKO MAKMUR' }}</div>
        @if(!empty($storeSettings['tagline']))
        <div style="font-size: 9px; margin-bottom: 2px; text-transform: uppercase;">{{ $storeSettings['tagline'] }}</div>
        @endif
        <div style="font-size: 9.5px; line-height: 1.2;">{{ $storeSettings['address'] ?? 'Kaliboto, Kec. Bener, Kabupaten Purworejo, Jawa Tengah' }}</div>
        @if(!empty($storeSettings['phone']))
        <div style="font-size: 9.5px; margin-top: 2px;">Telp/WA: {{ $storeSettings['phone'] }}</div>
        @endif
    </div>
    
    <div class="double-line"></div>
    
    <table>
        <tr><td style="width: 45px;">No</td><td>: {{ $sale->invoice_number }}</td></tr>
        <tr><td>Tgl</td><td>: {{ $sale->created_at->format('d/m/Y H:i') }}</td></tr>
        <tr><td>Kasir</td><td>: {{ $sale->user->name }}</td></tr>
        @if($sale->payment_method === 'bon' && $sale->customer_id)
        <tr><td>Plg</td><td>: {{ $sale->customer->name }}</td></tr>
        @endif
    </table>
    
    <div class="line"></div>
    
    @foreach($sale->items as $item)
    <div style="margin-bottom: 3px;">
        <div class="bold">{{ $item->product->name }}</div>
        <table>
            <tr>
                <td>{{ $item->qty }} x Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                <td class="right">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
            </tr>
            @if($item->diskon > 0)
            <tr>
                <td colspan="2" style="font-size: 9.5px; color: #333;">  Diskon Item: -Rp {{ number_format($item->diskon, 0, ',', '.') }}</td>
            </tr>
            @endif
        </table>
    </div>
    @endforeach
    
    <div class="line"></div>
    
    <table>
        <tr><td>Subtotal</td><td class="right">Rp {{ number_format($sale->subtotal, 0, ',', '.') }}</td></tr>
        @if($sale->diskon > 0)
        <tr><td>Diskon</td><td class="right">- Rp {{ number_format($sale->diskon, 0, ',', '.') }}</td></tr>
        @endif
        <tr class="bold"><td>TOTAL</td><td class="right">Rp {{ number_format($sale->grand_total, 0, ',', '.') }}</td></tr>
        @if($sale->payment_method === 'bon')
        <tr><td>Terbayar / DP</td><td class="right">Rp {{ number_format($sale->paid_amount, 0, ',', '.') }}</td></tr>
        <tr class="bold"><td>SISA BON</td><td class="right">Rp {{ number_format($sale->remaining_bon, 0, ',', '.') }}</td></tr>
        <tr><td>Status</td><td class="right">{{ $sale->payment_status === 'paid' ? 'LUNAS' : 'BELUM LUNAS (BON)' }}</td></tr>
        @if($sale->due_date)
        <tr><td>Jatuh Tempo</td><td class="right">{{ $sale->due_date->format('d/m/Y') }}</td></tr>
        @endif
        @else
        <tr><td>Bayar</td><td class="right">Rp {{ number_format($sale->bayar, 0, ',', '.') }}</td></tr>
        <tr class="bold"><td>Kembalian</td><td class="right">Rp {{ number_format($sale->kembalian, 0, ',', '.') }}</td></tr>
        <tr><td>Metode</td><td class="right">{{ $sale->payment_method === 'qris' ? 'QRIS' : 'Tunai' }}</td></tr>
        @endif
    </table>
    
    @if(($storeSettings['show_notes'] ?? true) && $sale->catatan)
    <div class="line"></div>
    <div style="margin: 4px 0; font-size: 10px; word-break: break-word;">
        <span class="bold">Catatan:</span><br>
        <span>{{ $sale->catatan }}</span>
    </div>
    @endif
    
    <div class="double-line"></div>
    
    <div class="center" style="font-size: 9.5px; line-height: 1.3; margin-top: 8px;">
        {!! nl2br(e($storeSettings['footer'] ?? "Terima kasih atas kunjungan Anda!\nBarang yang sudah dibeli\ntidak dapat ditukar/dikembalikan")) !!}
    </div>
    
    <div class="no-print center" style="margin-top: 20px; padding-bottom: 20px;">
        <button onclick="window.print()" style="padding: 9px 24px; font-size: 13px; font-weight: bold; background: #4f46e5; color: white; border: none; border-radius: 8px; cursor: pointer; box-shadow: 0 4px 6px -1px rgba(79, 70, 229, 0.2);"><i class="fa-solid fa-print"></i> Cetak Struk</button>
        <button onclick="window.close()" style="padding: 9px 20px; font-size: 13px; background: #64748b; color: white; border: none; border-radius: 8px; cursor: pointer; margin-left: 8px;">Tutup</button>
    </div>
</body>
</html>
