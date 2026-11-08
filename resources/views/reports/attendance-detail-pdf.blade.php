<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Detail Absensi - {{ $employee->nama }}</title>
    <style>
        body { font-family: sans-serif; font-size: 10px; color: #333; }
        .header { text-align: center; margin-bottom: 15px; padding-bottom: 10px; border-bottom: 2px solid #333; }
        .title { font-size: 16px; font-weight: bold; margin-bottom: 3px; }
        .subtitle { color: #555; font-size: 10px; }
        .emp-info { margin-bottom: 15px; padding: 10px; background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 4px; }
        .emp-info table { width: 100%; border: none; margin: 0; }
        .emp-info td { border: none; padding: 3px 6px; }
        .summary-box { width: 100%; margin-bottom: 15px; }
        .summary-table { width: 100%; border-collapse: collapse; }
        .summary-table th, .summary-table td { border: 1px solid #cbd5e1; padding: 6px; text-align: center; font-size: 10px; }
        .summary-table th { background-color: #f1f5f9; font-weight: bold; }
        table.detail-table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        table.detail-table th, table.detail-table td { border: 1px solid #ddd; padding: 5px 6px; font-size: 9px; }
        table.detail-table th { background-color: #f1f5f9; text-align: center; font-weight: bold; }
        .text-left { text-align: left; }
        .text-center { text-align: center; }
        .badge { font-weight: bold; }
        .badge-hadir { color: #059669; }
        .badge-sakit { color: #d97706; }
        .badge-izin { color: #4f46e5; }
        .badge-cuti { color: #7c3aed; }
        .badge-libur { color: #059669; }
        .badge-alpha { color: #dc2626; }
    </style>
</head>
<body>
    <div class="header">
        <div class="title">TOKO MAKMUR</div>
        <div class="subtitle">Kaliboto, Kec. Bener, Kabupaten Purworejo, Jawa Tengah &bull; Telp/WA: +62 821-3583-0272</div>
        <div class="title" style="font-size: 13px; margin-top: 10px;">RINCIAN ABSENSI KARYAWAN (KALENDER)</div>
        <div class="subtitle">Periode: {{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }} - {{ \Carbon\Carbon::parse($endDate)->format('d/m/Y') }}</div>
    </div>

    <!-- Info Karyawan -->
    <div class="emp-info">
        <table>
            <tr>
                <td width="20%"><strong>Nama Karyawan:</strong></td>
                <td width="30%">{{ $employee->nama }}</td>
                <td width="20%"><strong>No. Telepon:</strong></td>
                <td width="30%">{{ $employee->no_kontak ?: '-' }}</td>
            </tr>
            <tr>
                <td><strong>Jabatan:</strong></td>
                <td>{{ $employee->jabatan }}</td>
                <td><strong>Tanggal Masuk:</strong></td>
                <td>{{ $employee->tanggal_masuk ? \Carbon\Carbon::parse($employee->tanggal_masuk)->format('d/m/Y') : '-' }}</td>
            </tr>
        </table>
    </div>

    <!-- Ringkasan Statistik -->
    <div class="summary-box">
        <table class="summary-table">
            <thead>
                <tr>
                    <th>Total Hari Kalender</th>
                    <th>Hadir</th>
                    <th>Sakit</th>
                    <th>Izin</th>
                    <th>Cuti</th>
                    <th>Alpha</th>
                    <th>Persentase Kehadiran</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><strong>{{ $detail['summary']['total_days'] }}</strong></td>
                    <td class="badge-hadir"><strong>{{ $detail['summary']['hadir'] }}</strong></td>
                    <td class="badge-sakit">{{ $detail['summary']['sakit'] }}</td>
                    <td class="badge-izin">{{ $detail['summary']['izin'] }}</td>
                    <td class="badge-cuti">{{ $detail['summary']['cuti'] }}</td>
                    <td class="badge-alpha"><strong>{{ $detail['summary']['alpha'] }}</strong></td>
                    <td><strong>{{ $detail['summary']['attendance_percentage'] }}%</strong></td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- Tabel Rincian -->
    <table class="detail-table">
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="22%" class="text-left">Hari, Tanggal</th>
                <th width="14%">Status</th>
                <th width="12%">Clock In</th>
                <th width="12%">Clock Out</th>
                <th width="13%">Shift</th>
                <th width="22%" class="text-left">Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @php $no = 1; @endphp
            @foreach($detail['days'] as $day)
            <tr>
                <td class="text-center">{{ $no++ }}</td>
                <td class="text-left">{{ $day['day_name'] }}, {{ $day['date_formatted'] }}</td>
                <td class="text-center">
                    @if($day['status'] === 'hadir')
                        <span class="badge badge-hadir">Hadir</span>
                    @elseif($day['status'] === 'izin')
                        <span class="badge badge-izin">Izin</span>
                    @elseif($day['status'] === 'sakit')
                        <span class="badge badge-sakit">Sakit</span>
                    @elseif($day['status'] === 'cuti')
                        <span class="badge badge-cuti">Cuti</span>
                    @elseif($day['status'] === 'libur')
                        <span class="badge badge-libur">Libur</span>
                    @elseif($day['status'] === 'alpha')
                        <span class="badge badge-alpha">Alpha</span>
                    @elseif($day['status'] === 'belum_berjalan')
                        <span style="color: #94a3b8;">Belum Berlangsung</span>
                    @elseif($day['status'] === 'belum_bergabung')
                        <span style="color: #94a3b8;">Belum Bergabung</span>
                    @endif
                </td>
                <td class="text-center">{{ $day['clock_in'] ?: '-' }}</td>
                <td class="text-center">{{ $day['clock_out'] ?: '-' }}</td>
                <td class="text-center">{{ $day['shift_name'] }}</td>
                <td class="text-left">{{ $day['keterangan'] ?: '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div style="margin-top: 30px; text-align: right; font-size: 9px;">
        <p>Dicetak pada: {{ now()->format('d/m/Y H:i') }} WIB &bull; Dicetak oleh: {{ auth()->user()->name }}</p>
    </div>
</body>
</html>
