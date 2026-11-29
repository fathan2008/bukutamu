<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kartu Kunjungan - {{ $visit->visit_number }}</title>
    <style>
        body { font-family: 'Inter', sans-serif; margin: 0; padding: 0; background: white; }
        .pass-card {
            width: 340px;
            min-height: 210px;
            background: #fff;
            border: 1px solid #E2E8F0;
            border-radius: 16px;
            box-shadow: 0 10px 25px -5px rgba(0,0,0,0.1);
            overflow: hidden;
            margin: 20px auto;
            position: relative;
        }
        .pass-header { background: #C2410C; color: white; padding: 16px; display: flex; justify-content: space-between; align-items: center; }
        .pass-body { padding: 16px; }
        .pass-field { display: flex; justify-content: space-between; font-size: 13px; margin-bottom: 8px; }
        .pass-label { color: #64748B; font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px; }
        .pass-value { font-weight: 600; color: #0F172A; }
        .pass-qr { text-align: center; margin-top: 12px; }
        .pass-status { display: inline-block; padding: 4px 8px; border-radius: 4px; font-size: 11px; font-weight: 600; background: #D1FAE5; color: #065F46; }
        .school-name { font-weight: 700; font-size: 15px; letter-spacing: 0.5px; }
    </style>
</head>
<body>
    <div class="pass-card">
        <div class="pass-header">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 bg-white/20 rounded flex items-center justify-center">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 15v2a6 6 0 0 1-6 6H5a6 6 0 0 1-6-6V5a6 6 0 0 1 6-6h2a6 6 0 0 1 6 6z"></path><polyline points="18 9 12 15 6 9"></polyline></svg>
                </div>
                <div>
                    <div class="school-name">{{ config('services.school.name', 'Sekolah') }}</div>
                    <div style="font-size:10px; opacity:0.9">Kartu Kunjungan Tamu</div>
                </div>
            </div>
            <div style="text-align:right">
                <div style="font-weight:bold; font-size:13px">{{ $visit->visit_number }}</div>
            </div>
        </div>
        <div class="pass-body">
            <div class="pass-field">
                <span class="pass-label">Nama Tamu</span>
                <span class="pass-value">{{ $visit->visitor->name }}</span>
            </div>
            <div class="pass-field">
                <span class="pass-label">Lembaga</span>
                <span class="pass-value">{{ $visit->visitor->organization ?? '-' }}</span>
            </div>
            <div class="pass-field">
                <span class="pass-label">Yang Diunjungi</span>
                <span class="pass-value">{{ $visit->staff->name }}</span>
            </div>
            <div class="pass-field">
                <span class="pass-label">Kategori</span>
                <span class="pass-value">{{ $visit->category->name }}</span>
            </div>
            <div class="pass-field">
                <span class="pass-label">Tanggal</span>
                <span class="pass-value">{{ $visit->check_in_at?->format('d/m/Y') }}</span>
            </div>
            <div class="pass-field">
                <span class="pass-label">Check-In</span>
                <span class="pass-value">{{ $visit->check_in_at?->format('H:i:s') }}</span>
            </div>
            <div class="pass-qr">
                <div style="font-size:10px; color:#64748B; margin-bottom:6px">Scan untuk verifikasi</div>
                <img src="data:image/svg+xml;base64,{{ base64_encode('<svg xmlns="http://www.w3.org/2000/svg" width="128" height="128" viewBox="0 0 128 128"><rect width="128" height="128" fill="#fff"/><path d="M20 20h20v20H20zM60 20h20v20H60zM100 20h20v20h-20zM20 60h20v20H20zM60 60h20v20H60zM100 60h20v20h-20zM20 100h20v20H20zM60 100h20v20H60zM100 100h20v20h-20z" fill="#0F172A"/></svg>') }}" style="width:80px; height:80px"/>
            </div>
            <span class="pass-status">AKTIF</span>
        </div>
    </div>
</body>
</html>
