<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifikasi Kunjungan Tamu</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #C2410C; color: white; padding: 20px; border-radius: 8px 8px 0 0; }
        .content { background: #F8FAFC; padding: 20px; border-radius: 0 0 8px 8px; border: 1px solid #E2E8F0; }
        .badge { display: inline-block; background: #16A34A; color: white; padding: 6px 12px; border-radius: 4px; font-size: 14px; }
        .detail { margin: 10px 0; padding: 10px; background: white; border-left: 4px solid #C2410C; border-radius: 4px; }
        .label { font-weight: 600; color: #64748B; font-size: 13px; text-transform: uppercase; }
        .value { color: #0F172A; font-size: 15px; }
        .footer { margin-top: 20px; font-size: 12px; color: #64748B; border-top: 1px solid #E2E8F0; padding-top: 15px; }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <h2 style="margin:0;">📋 Notifikasi Kunjungan Tamu</h2>
        <p style="margin:5px 0 0; opacity:0.9;">{{ config('app.name') }}</p>
    </div>
    <div class="content">
        <span class="badge">STATUS: TAMU SUDAH DATANG</span>
        <div class="detail">
            <div class="label">Nama Tamu</div>
            <div class="value">{{ $visit->visitor->name }}</div>
        </div>
        <div class="detail">
            <div class="label">Lembaga / Instansi</div>
            <div class="value">{{ $visit->visitor->organization ?? '-' }}</div>
        </div>
        <div class="detail">
            <div class="label">Telepon</div>
            <div class="value">{{ $visit->visitor->phone }}</div>
        </div>
        <div class="detail">
            <div class="label">Yang Diunjungi</div>
            <div class="value">{{ $visit->staff->name }}</div>
        </div>
        <div class="detail">
            <div class="label">Kategori Kunjungan</div>
            <div class="value">{{ $visit->category->name }}</div>
        </div>
        <div class="detail">
            <div class="label">Tujuan Kunjungan</div>
            <div class="value">{{ $visit->purpose }}</div>
        </div>
        <div class="detail">
            <div class="label">Waktu Kedatangan</div>
            <div class="value">{{ $visit->check_in_at?->format('d/m/Y H:i:s') }}</div>
        </div>
        <div class="detail">
            <div class="label">Nomor Kunjungan</div>
            <div class="value">{{ $visit->visit_number }}</div>
        </div>
        <div class="footer">
            <p>Notifikasi ini dikirim secara otomatis oleh sistem SCHOOL GUESTBOOK. Anda tidak perlu memberikan persetujuan atau penolakan terhadap kunjungan ini.</p>
        </div>
    </div>
</div>
</body>
</html>
