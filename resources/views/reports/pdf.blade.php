<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Resmi AnimalFriends — {{ $periodLabel }}</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 14mm 12mm 16mm 12mm;
        }
        * { box-sizing: border-box; }
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 9.5px;
            color: #2c1810;
            line-height: 1.45;
            background: #ffffff;
            margin: 0;
            padding: 0;
        }
        .header {
            background-color: #193027;
            color: #ffffff;
            padding: 16px 20px;
            border-bottom: 4px solid #d99b26;
            border-radius: 8px;
            margin-bottom: 14px;
        }
        .header-table { width: 100%; border-collapse: collapse; border: none; margin: 0; }
        .header-table td { border: none; padding: 0; background: transparent; vertical-align: middle; color: #ffffff; }
        .brand-title { font-size: 18px; font-weight: bold; color: #ffffff; margin: 0; }
        .brand-gold { color: #f3c87b; }
        .brand-sub { font-size: 9px; color: #d1fae5; margin-top: 2px; }
        .meta-box { text-align: right; font-size: 8.5px; color: #f3e8d2; line-height: 1.6; }

        .kpi-table { width: 100%; border-collapse: separate; border-spacing: 6px 0; margin: 0 -6px 14px -6px; }
        .kpi-cell { width: 25%; padding: 10px 8px; border-radius: 8px; text-align: center; color: #ffffff; vertical-align: middle; border: none; }
        .kpi-emerald { background-color: #193027; border-bottom: 3px solid #d99b26; }
        .kpi-navy { background-color: #162447; border-bottom: 3px solid #60a5fa; }
        .kpi-burgundy { background-color: #4a1525; border-bottom: 3px solid #f43f5e; }
        .kpi-plum { background-color: #311b47; border-bottom: 3px solid #c084fc; }
        .kpi-num { font-size: 18px; font-weight: bold; color: #f3c87b; display: block; margin-bottom: 2px; }
        .kpi-lbl { font-size: 8px; text-transform: uppercase; letter-spacing: 0.4px; color: #ffffff; }

        h2 {
            font-size: 11px;
            font-weight: bold;
            color: #193027;
            border-left: 4px solid #d99b26;
            background-color: #FAF0DC;
            padding: 5px 10px;
            margin: 14px 0 8px 0;
            border-radius: 0 6px 6px 0;
            page-break-after: avoid;
        }

        table.data-table { width: 100%; border-collapse: collapse; margin-bottom: 12px; }
        table.data-table th {
            background-color: #193027;
            color: #f3c87b;
            font-size: 8.5px;
            text-transform: uppercase;
            padding: 6px 8px;
            text-align: left;
            border: 1px solid #193027;
        }
        table.data-table td {
            border: 1px solid #d8ccb4;
            padding: 5px 8px;
            background-color: #FFFDF8;
            color: #2c1810;
            vertical-align: middle;
        }
        table.data-table tr:nth-child(even) td { background-color: #FAF0DC; }
        table.data-table tr { page-break-inside: avoid; }

        .chart-box {
            border: 1px solid #CDB58F;
            background-color: #FFFDF8;
            border-radius: 8px;
            padding: 10px 12px;
            margin-bottom: 12px;
            page-break-inside: avoid;
        }
        .chart-title { font-size: 9.5px; font-weight: bold; color: #193027; margin-bottom: 6px; }
        .bar-track { width: 100%; height: 10px; background-color: #EDE3CE; border-radius: 5px; overflow: hidden; }
        .bar-fill { height: 10px; border-radius: 5px; }
        .legend-row { font-size: 8px; color: #57534e; margin-top: 6px; }
        .legend-dot { display: inline-block; width: 8px; height: 8px; border-radius: 2px; margin-right: 4px; vertical-align: middle; }

        .badge { display: inline-block; padding: 2px 6px; border-radius: 4px; font-size: 8px; font-weight: bold; }
        .badge-emerald { background-color: #d1fae5; color: #065f46; }
        .badge-gold { background-color: #fef3c7; color: #92400e; }

        .conclusion {
            background-color: #FAF0DC;
            border: 1px solid #CDB58F;
            border-left: 4px solid #d99b26;
            border-radius: 6px;
            padding: 10px 14px;
            margin-top: 12px;
            page-break-inside: avoid;
        }
        .conclusion strong { color: #193027; font-size: 10px; }
        .conclusion ul { margin: 6px 0 0 16px; padding: 0; }
        .conclusion li { margin-bottom: 3px; }

        .footer {
            margin-top: 16px;
            border-top: 2px solid #193027;
            padding-top: 6px;
            font-size: 8px;
            color: #57534e;
        }
        .footer-table { width: 100%; border-collapse: collapse; }
        .footer-table td { border: none; padding: 0; background: transparent; }
    </style>
</head>
<body>
    @php
        $catColors = [
            'Mamalia' => '#193027',
            'Burung' => '#1f4f9c',
            'Reptil' => '#2d6a4f',
            'Ikan' => '#136f63',
            'Amfibi' => '#5b3482',
            'Invertebrata' => '#7a3a1e',
        ];
        $articlePalette = ['#193027', '#162447', '#3b6998', '#681e34', '#472866', '#d99b26', '#9b4628', '#b99a62', '#136f63'];
        $maxCat = max(1, (int) $categoryStats->max('animals_count'));
        $maxMonthly = max(1, (int) collect($monthlyAnnouncements)->merge($monthlyAdoptions)->max());
        $topArticles = $articleStats['top_articles'] ?? collect();
        $maxViews = max(1, (int) $topArticles->max('views_count'));
    @endphp

    {{-- Header Resmi --}}
    <div class="header">
        <table class="header-table">
            <tr>
                <td style="width: 56%;">
                    <div class="brand-title">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="#f3c87b" style="vertical-align: middle; margin-right: 6px;">
                            <circle cx="11" cy="4" r="2"/><circle cx="18" cy="8" r="2"/><circle cx="20" cy="16" r="2"/>
                            <path d="M9 10a5 5 0 0 1 5 5v3.5a3.5 3.5 0 0 1-6.84 1.045Q6.52 17.48 4.46 16.84A3.5 3.5 0 0 1 5.5 10Z"/>
                        </svg>
                        Animal<span class="brand-gold">Friends</span>
                    </div>
                    <div class="brand-sub">Laporan Resmi Operasional &amp; Statistik Platform Adopsi Satwa</div>
                </td>
                <td class="meta-box" style="width: 44%;">
                    <div><strong>Periode:</strong> {{ $periodLabel }}</div>
                    <div><strong>Dicetak:</strong> {{ $generatedAt }}</div>
                    <div><strong>Oleh:</strong> {{ $generatedBy }}</div>
                </td>
            </tr>
        </table>
    </div>

    {{-- 4 KPI Ringkasan --}}
    <table class="kpi-table">
        <tr>
            <td class="kpi-cell kpi-emerald">
                <span class="kpi-num">{{ $announcementStats['new_in_period'] }}</span>
                <span class="kpi-lbl">Pengumuman Baru</span>
            </td>
            <td class="kpi-cell kpi-navy">
                <span class="kpi-num">{{ $applicationStats['total'] }}</span>
                <span class="kpi-lbl">Permohonan Masuk</span>
            </td>
            <td class="kpi-cell kpi-plum">
                <span class="kpi-num">{{ $applicationStats['completed'] }}</span>
                <span class="kpi-lbl">Adopsi Selesai</span>
            </td>
            <td class="kpi-cell kpi-burgundy">
                <span class="kpi-num">{{ $urgentReport['very_urgent_active'] + $urgentReport['urgent_active'] }}</span>
                <span class="kpi-lbl">Satwa Mendesak Aktif</span>
            </td>
        </tr>
    </table>

    {{-- 1. Ringkasan Pengumuman & Permohonan --}}
    <h2>1. Ringkasan Pengumuman &amp; Permohonan Adopsi</h2>
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 34%;">Metrik Pengumuman</th>
                <th style="width: 16%; text-align: center;">Jumlah</th>
                <th style="width: 34%;">Metrik Permohonan</th>
                <th style="width: 16%; text-align: center;">Jumlah</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Total Pengumuman Keseluruhan</td><td style="text-align:center;"><strong>{{ $announcementStats['total_all'] }}</strong></td>
                <td>Permohonan Masuk (Periode)</td><td style="text-align:center;"><strong>{{ $applicationStats['total'] }}</strong></td>
            </tr>
            <tr>
                <td>Disetujui (Periode)</td><td style="text-align:center;">{{ $announcementStats['approved'] }}</td>
                <td>Disetujui</td><td style="text-align:center;">{{ $applicationStats['approved'] }}</td>
            </tr>
            <tr>
                <td>Perlu Perbaikan (Periode)</td><td style="text-align:center;">{{ $announcementStats['revision_requested'] }}</td>
                <td>Menunggu / Diproses</td><td style="text-align:center;">{{ $applicationStats['pending'] + $applicationStats['in_review'] }}</td>
            </tr>
            <tr>
                <td>Ditolak (Periode)</td><td style="text-align:center;">{{ $announcementStats['rejected'] }}</td>
                <td>Ditolak</td><td style="text-align:center;">{{ $applicationStats['rejected'] }}</td>
            </tr>
        </tbody>
    </table>

    {{-- 2. Grafik Perkembangan 6 Bulan --}}
    <h2>2. Grafik Perkembangan Pengumuman &amp; Adopsi Selesai (6 Bulan Terakhir)</h2>
    <div class="chart-box">
        <table style="width:100%; border-collapse:collapse;">
            @foreach ($monthlyLabels as $idx => $mLabel)
                @php
                    $annVal = (int) ($monthlyAnnouncements[$idx] ?? 0);
                    $adoVal = (int) ($monthlyAdoptions[$idx] ?? 0);
                    $annPct = round(($annVal / $maxMonthly) * 100);
                    $adoPct = round(($adoVal / $maxMonthly) * 100);
                @endphp
                <tr>
                    <td style="width:18%; padding:3px 6px 3px 0; font-weight:bold; color:#193027; border:none;">{{ $mLabel }}</td>
                    <td style="width:72%; padding:3px 8px; border:none;">
                        <div class="bar-track" style="margin-bottom:2px;">
                            <div class="bar-fill" style="width: {{ max($annVal > 0 ? 4 : 0, $annPct) }}%; background-color:#193027;"></div>
                        </div>
                        <div class="bar-track">
                            <div class="bar-fill" style="width: {{ max($adoVal > 0 ? 4 : 0, $adoPct) }}%; background-color:#d99b26;"></div>
                        </div>
                    </td>
                    <td style="width:10%; padding:3px 0; text-align:right; font-size:8.5px; border:none;">
                        <span style="color:#193027; font-weight:bold;">{{ $annVal }}</span> /
                        <span style="color:#b45309; font-weight:bold;">{{ $adoVal }}</span>
                    </td>
                </tr>
            @endforeach
        </table>
        <div class="legend-row">
            <span class="legend-dot" style="background-color:#193027;"></span>Pengumuman Baru &nbsp;&nbsp;&nbsp;
            <span class="legend-dot" style="background-color:#d99b26;"></span>Adopsi Selesai
        </div>
    </div>

    {{-- 3. Grafik & Distribusi Kategori Satwa --}}
    <h2>3. Distribusi Kategori Satwa &amp; Keberhasilan Adopsi</h2>
    <div class="chart-box">
        <table style="width:100%; border-collapse:collapse;">
            @forelse ($categoryStats as $idx => $cat)
                @php
                    $cColor = $catColors[$cat->name] ?? $articlePalette[$idx % count($articlePalette)];
                    $pct = round(($cat->animals_count / $maxCat) * 100);
                @endphp
                <tr>
                    <td style="width:22%; padding:3px 6px 3px 0; font-weight:bold; border:none;">
                        <span class="legend-dot" style="background-color:{{ $cColor }};"></span>{{ $cat->name }}
                    </td>
                    <td style="width:58%; padding:3px 8px; border:none;">
                        <div class="bar-track">
                            <div class="bar-fill" style="width:{{ max($cat->animals_count > 0 ? 4 : 0, $pct) }}%; background-color:{{ $cColor }};"></div>
                        </div>
                    </td>
                    <td style="width:20%; padding:3px 0; text-align:right; font-size:8.5px; border:none;">
                        <strong>{{ $cat->animals_count }}</strong> satwa ({{ $cat->adopted_count }} adopsi)
                    </td>
                </tr>
            @empty
                <tr><td style="border:none; color:#78716c;">Belum ada data kategori satwa.</td></tr>
            @endforelse
        </table>
    </div>

    {{-- 4. Grafik Artikel Paling Banyak Dibaca --}}
    <h2>4. Artikel Edukasi Paling Banyak Dibaca</h2>
    <div class="chart-box">
        @if ($topArticles->isNotEmpty())
            <table style="width:100%; border-collapse:collapse;">
                @foreach ($topArticles as $idx => $art)
                    @php
                        $aColor = $articlePalette[$idx % count($articlePalette)];
                        $aPct = round(($art->views_count / $maxViews) * 100);
                    @endphp
                    <tr>
                        <td style="width:42%; padding:3px 6px 3px 0; border:none; font-size:8.5px;">
                            <span class="legend-dot" style="background-color:{{ $aColor }};"></span>
                            {{ \Illuminate\Support\Str::limit($art->title, 42) }}
                        </td>
                        <td style="width:43%; padding:3px 8px; border:none;">
                            <div class="bar-track">
                                <div class="bar-fill" style="width:{{ max($art->views_count > 0 ? 4 : 0, $aPct) }}%; background-color:{{ $aColor }};"></div>
                            </div>
                        </td>
                        <td style="width:15%; padding:3px 0; text-align:right; font-weight:bold; font-size:8.5px; border:none;">
                            {{ number_format($art->views_count) }} tayangan
                        </td>
                    </tr>
                @endforeach
            </table>
        @else
            <p style="margin:0; color:#78716c;">Belum ada data artikel edukasi yang dibaca.</p>
        @endif
    </div>

    {{-- 5. Ringkasan Pengguna, Mitra & Artikel --}}
    <h2>5. Ringkasan Pengguna, Mitra, Hewan Mendesak &amp; Artikel</h2>
    <table class="data-table">
        <thead>
            <tr><th style="width: 26%;">Sektor</th><th>Rincian Data Aktual</th></tr>
        </thead>
        <tbody>
            <tr><td><strong>Pengguna Platform</strong></td><td>Total {{ $userStats['total'] }} (Super Admin: {{ $userStats['super_admin'] }}, Petugas: {{ $userStats['petugas'] }}, Member: {{ $userStats['member'] }}, Member Baru Periode Ini: {{ $userStats['new_members_in_period'] }})</td></tr>
            <tr><td><strong>Mitra &amp; Koordinasi</strong></td><td>Total Mitra: {{ $partnerStats['total'] }} ({{ $partnerStats['active'] }} aktif, {{ $partnerStats['verified'] }} terverifikasi) | Koordinasi Periode Ini: {{ $urgentReport['coordinations_in_period'] }}</td></tr>
            <tr><td><strong>Artikel Edukasi</strong></td><td>Total {{ $articleStats['total'] }} artikel ({{ $articleStats['published'] }} terbit) | Total Tayangan: {{ number_format($articleStats['total_views']) }}</td></tr>
        </tbody>
    </table>

    {{-- 6. Daftar Adopsi Selesai --}}
    <h2>6. Daftar Adopsi Selesai ({{ $periodLabel }})</h2>
    <table class="data-table">
        <thead>
            <tr><th>No.</th><th>Nama Satwa</th><th>Jenis</th><th>Pemilik Asal</th><th>Adopter Baru</th><th>Tanggal Selesai</th></tr>
        </thead>
        <tbody>
            @forelse ($completedHandovers as $i => $ho)
                <tr>
                    <td style="text-align:center;">{{ $i + 1 }}</td>
                    <td><strong>{{ $ho->application->announcement->animal->name ?? '-' }}</strong></td>
                    <td>{{ $ho->application->announcement->animal->animalType->name ?? '-' }}</td>
                    <td>{{ $ho->application->announcement->animal->user->name ?? '-' }}</td>
                    <td>{{ $ho->application->applicant->name ?? '-' }}</td>
                    <td>{{ $ho->completed_at ? $ho->completed_at->format('d/m/Y H:i') : '-' }}</td>
                </tr>
            @empty
                <tr><td colspan="6" style="text-align:center; color:#78716c;">Belum ada adopsi yang selesai pada periode ini.</td></tr>
            @endforelse
        </tbody>
    </table>

    {{-- Kesimpulan --}}
    <div class="conclusion">
        <strong>Kesimpulan &amp; Analisis Data Aktual:</strong>
        <ul>
            @foreach ($summaryNotes as $note)
                <li>{{ $note }}</li>
            @endforeach
        </ul>
    </div>

    <div class="footer">
        <table class="footer-table">
            <tr>
                <td>Dokumen Resmi AnimalFriends &bull; Periode {{ $periodLabel }}</td>
                <td style="text-align: right;">Dihasilkan otomatis pada {{ $generatedAt }}</td>
            </tr>
        </table>
    </div>

    <script type="text/php">
        if (isset($pdf)) {
            $font = $fontMetrics->getFont("DejaVu Sans", "normal");
            $pdf->page_text(505, 815, "Halaman {PAGE_NUM} dari {PAGE_COUNT}", $font, 8, array(0.35, 0.33, 0.31));
        }
    </script>
</body>
</html>
