<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Laporan Booking - Cinema Express</title>
<style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body { font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; font-size: 10px; color: #1a1a2e; background: #fff; }
    
    .header { background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%); color: white; padding: 20px 24px; margin-bottom: 20px; }
    .header-top { display: flex; justify-content: space-between; align-items: flex-start; }
    .brand { font-size: 22px; font-weight: 900; letter-spacing: -0.5px; text-transform: uppercase; }
    .brand span { color: #d4af37; }
    .report-title { font-size: 13px; font-weight: 300; margin-top: 4px; opacity: 0.8; }
    .generated { font-size: 9px; opacity: 0.65; text-align: right; }
    
    .summary-grid { display: flex; gap: 12px; padding: 0 24px; margin-bottom: 18px; }
    .summary-card { flex: 1; background: #f8f9fa; border: 1px solid #e9ecef; border-radius: 8px; padding: 12px 16px; border-left: 4px solid #d4af37; }
    .summary-card .label { font-size: 8px; text-transform: uppercase; letter-spacing: 0.08em; color: #6c757d; font-weight: 600; margin-bottom: 4px; }
    .summary-card .value { font-size: 18px; font-weight: 800; color: #1a1a2e; }
    .summary-card.green { border-left-color: #28a745; }
    .summary-card.blue  { border-left-color: #007bff; }

    .filter-bar { padding: 0 24px; margin-bottom: 14px; }
    .filter-bar p { font-size: 8.5px; color: #6c757d; }
    .filter-bar strong { color: #1a1a2e; }

    .table-wrap { padding: 0 24px 24px; }
    table { width: 100%; border-collapse: collapse; }
    thead tr { background: #1a1a2e; color: white; }
    thead th { padding: 8px 10px; font-size: 8px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.06em; text-align: left; }
    thead th.right { text-align: right; }
    thead th.center { text-align: center; }
    tbody tr { border-bottom: 1px solid #f1f3f5; }
    tbody tr:nth-child(even) { background: #f8f9fa; }
    tbody td { padding: 7px 10px; font-size: 9px; color: #343a40; vertical-align: middle; }
    tbody td.right { text-align: right; }
    tbody td.center { text-align: center; }
    .code { font-family: monospace; font-weight: 700; font-size: 8.5px; color: #0f3460; }
    .amount { font-weight: 700; color: #28a745; }
    .badge { display: inline-block; padding: 2px 8px; border-radius: 20px; font-size: 7.5px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.06em; }
    .badge-paid     { background: #d4edda; color: #155724; }
    .badge-pending  { background: #fff3cd; color: #856404; }
    .badge-approved { background: #cce5ff; color: #004085; }
    .badge-cancelled, .badge-rejected { background: #f8d7da; color: #721c24; }
    .badge-expired  { background: #e2e3e5; color: #383d41; }

    .footer { padding: 10px 24px; border-top: 2px solid #e9ecef; text-align: center; font-size: 8px; color: #adb5bd; }
</style>
</head>
<body>

<div class="header">
    <div class="header-top">
        <div>
            <div class="brand">Cinema <span>Express</span></div>
            <div class="report-title">Laporan Data Booking</div>
        </div>
        <div class="generated">
            Digenerate pada: <?= $generatedAt ?><br>
            <?php if (!empty($filters['date'])): ?>Tanggal: <?= date('d M Y', strtotime($filters['date'])) ?><?php endif; ?>
            <?php if (!empty($filters['status'])): ?> | Status: <?= strtoupper($filters['status']) ?><?php endif; ?>
        </div>
    </div>
</div>

<div class="summary-grid">
    <div class="summary-card">
        <div class="label">Total Booking</div>
        <div class="value"><?= number_format($totalBookings) ?></div>
    </div>
    <div class="summary-card green">
        <div class="label">Total Tiket Terjual</div>
        <div class="value"><?= number_format($totalTickets) ?></div>
    </div>
    <div class="summary-card blue">
        <div class="label">Total Pendapatan</div>
        <div class="value">Rp <?= number_format($totalRevenue, 0, ',', '.') ?></div>
    </div>
</div>

<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Booking Code</th>
                <th>Customer</th>
                <th>Film</th>
                <th>Cinema</th>
                <th class="center">Tgl Tayang</th>
                <th class="center">Jam</th>
                <th class="center">Tiket</th>
                <th class="right">Total (Rp)</th>
                <th class="right">Diskon (Rp)</th>
                <th class="right">Final (Rp)</th>
                <th class="center">Status</th>
                <th class="center">Waktu Pesan</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($bookings)): ?>
            <tr><td colspan="13" style="text-align:center;padding:20px;color:#aaa;">Tidak ada data booking.</td></tr>
            <?php else: ?>
            <?php foreach ($bookings as $i => $b): ?>
            <?php
                $badgeClass = 'badge badge-' . $b->status;
            ?>
            <tr>
                <td><?= $i + 1 ?></td>
                <td><span class="code"><?= esc($b->booking_code) ?></span></td>
                <td>
                    <strong><?= esc($b->user_name) ?></strong><br>
                    <span style="color:#6c757d;font-size:8px;"><?= esc($b->user_email) ?></span>
                </td>
                <td><?= esc($b->movie_title) ?></td>
                <td><?= esc($b->cinema_name ?? '-') ?></td>
                <td class="center"><?= isset($b->show_date) ? date('d/m/Y', strtotime($b->show_date)) : '-' ?></td>
                <td class="center"><?= isset($b->start_time) ? date('H:i', strtotime($b->start_time)) : '-' ?></td>
                <td class="center"><?= $b->total_tickets ?></td>
                <td class="right"><?= number_format($b->total_price, 0, ',', '.') ?></td>
                <td class="right"><?= number_format($b->discount_amount ?? 0, 0, ',', '.') ?></td>
                <td class="right amount"><?= number_format($b->final_amount, 0, ',', '.') ?></td>
                <td class="center"><span class="<?= $badgeClass ?>"><?= $b->status ?></span></td>
                <td class="center"><?= date('d/m H:i', strtotime($b->created_at)) ?></td>
            </tr>
            <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<div class="footer">
    Cinema Express &mdash; Dokumen ini digenerate secara otomatis oleh sistem. &copy; <?= date('Y') ?>
</div>

</body>
</html>
