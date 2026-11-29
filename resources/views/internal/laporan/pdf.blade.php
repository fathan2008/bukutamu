<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Kunjungan - {{ config('app.name') }}</title>
    <style>
        body { font-family: 'Inter', sans-serif; font-size: 12px; color: #0F172A; }
        .header { border-bottom: 2px solid #C2410C; padding-bottom: 10px; margin-bottom: 20px; }
        .school-name { font-size: 18px; font-weight: 700; }
        .title { font-size: 14px; font-weight: 600; margin-top: 4px; }
        table { width: 100%; border-collapse: collapse; margin-top: 16px; }
        th, td { border: 1px solid #E2E8F0; padding: 6px 8px; text-align: left; font-size: 11px; }
        th { background: #F8FAFC; font-weight: 600; color: #64748B; text-transform: uppercase; }
        .stats { margin-bottom: 20px; font-size: 11px; color: #64748B; }
        .footer { margin-top: 30px; border-top: 1px solid #E2E8F0; padding-top: 10px; font-size: 9px; color: #94A3B8; }
    </style>
</head>
<body>
    <div class="header">
        <div class="school-name">{{ config('services.school.name', 'Sekolah') }}</div>
        <div class="title">Laporan Kunjungan Tamu</div>
        <div class="title">Periode: {{ $request->date_from ?? '-' }} s.d {{ $request->date_to ?? '-' }}</div>
    </div>

    <div class="stats">
        Total: {{ $visits->count() }} | Check-In: {{ $visits->where('status', 'checked_in')->count() }} | Check-Out: {{ $visits->where('status', 'checked_out')->count() }}
    </div>

    <table>
        <thead>
            <tr>
                <th>Nomor</th>
                <th>Nama Tamu</th>
                <th>Lembaga</th>
                <th>Yang Diunjungi</th>
                <th>Kategori</th>
                <th>Check-In</th>
                <th>Durasi</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($visits as $v)
                <tr>
                    <td>{{ $v->visit_number }}</td>
                    <td>{{ $v->visitor->name }}</td>
                    <td>{{ $v->visitor->organization ?? '-' }}</td>
                    <td>{{ $v->staff->name }}</td>
                    <td>{{ $v->category->name }}</td>
                    <td>{{ $v->check_in_at?->format('d/m/Y H:i') }}</td>
                    <td>{{ $v->duration_minutes ?? '-' }}</td>
                    <td>{{ ucfirst($v->status) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Dicetak oleh SCHOOL GUESTBOOK pada {{ now()->format('d/m/Y H:i:s') }}. Konfidensial - untuk keperluan internal sekolah.
    </div>
</body>
</html>
