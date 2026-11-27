<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Resmi AnimalFriends &ndash; {{ $periodLabel }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            font-size: 11.5px;
            color: #2c1810;
            background: #F4ECE0;
            line-height: 1.5;
        }
        .no-print {
            background: #193027;
            color: #ffffff;
            border-bottom: 3px solid #d99b26;
            padding: 14px 32px;
            display: flex;
            align-items: center;
            gap: 12px;
            position: sticky;
            top: 0;
            z-index: 20;
        }
        .no-print h2 { font-size: 14px; font-weight: 700; color: #f3c87b; flex: 1; margin: 0; }
        .btn-print {
            background: #f3c87b; color: #152820; border: none;
            padding: 9px 22px; border-radius: 8px; font-size: 12px;
            font-weight: 700; cursor: pointer;
        }
        .btn-print:hover { background: #e7b863; }
        .btn-close {
            background: transparent; color: #ffffff;
            border: 1px solid rgba(255,255,255,0.3); padding: 9px 18px;
            border-radius: 8px; font-size: 12px; font-weight: 600;
            text-decoration: none; display: inline-block;
        }

        .sheet {
            max-width: 900px;
            margin: 24px auto;
            background: #ffffff;
            box-shadow: 0 10px 30px rgba(25,48,39,0.12);
            border-radius: 12px;
            overflow: hidden;
        }
        .header {
            background: linear-gradient(135deg, #193027, #234739);
            color: #ffffff;
            padding: 22px 28px;
            border-bottom: 4px solid #d99b26;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .brand-row { display: flex; align-items: center; gap: 10px; }
        .header h1 { font-size: 20px; font-weight: 700; }
        .header h1 span { color: #f3c87b; }
        .header p { font-size: 11px; color: #d1fae5; margin-top: 2px; }
        .header-right { text-align: right; font-size: 11px; color: #f3e8d2; }

        .content { padding: 22px 28px; }

        .stats-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 12px; margin-bottom: 18px; }
        .stat-card { border-radius: 10px; padding: 14px; text-align: center; color: #ffffff; }
        .card-emerald { background: #193027; border-bottom: 3px solid #d99b26; }
        .card-navy { background: #162447; border-bottom: 3px solid #60a5fa; }
        .card-plum { background: #311b47; border-bottom: 3px solid #c084fc; }
        .card-burgundy { background: #4a1525; border-bottom: 3px solid #f43f5e; }
        .stat-label { font-size: 10px; text-transform: uppercase; letter-spacing: 0.05em; opacity: 0.9; }
        .stat-value { font-size: 24px; font-weight: 700; color: #f3c87b; margin: 4px 0; }
        .stat-desc { font-size: 10px; opacity: 0.8; }

        .section-title {
            font-size: 13px; font-weight: 700; color: #193027;
            border-left: 4px solid #d99b26;
            background: #FAF0DC;
            padding: 6px 12px;
            border-radius: 0 6px 6px 0;
            margin: 20px 0 10px;
            break-after: avoid;
        }

        table { width: 100%; border-collapse: collapse; margin-bottom: 12px; }
        th {
            background: #193027; color: #f3c87b; text-align: left;
            padding: 8px 10px; font-size: 10px; text-transform: uppercase;
            border: 1px solid #193027;
        }
        td { padding: 7px 10px; border: 1px solid #d8ccb4; background: #FFFDF8; }
        tr:nth-child(even) td { background: #FAF0DC; }
        tr { break-inside: avoid; }

        .chart-box {
            border: 1px solid #CDB58F;
            background: #FFFDF8;
            border-radius: 10px;
            padding: 14px 16px;
            margin-bottom: 14px;
            break-inside: avoid;
        }
        .bar-row { display: flex; align-items: center; gap: 10px; margin-bottom: 7px; }
        .bar-label { width: 32%; font-size: 11px; font-weight: 600; color: #193027; }
        .bar-track { flex: 1; height: 11px; background: #EDE3CE; border-radius: 6px; overflow: hidden; }
        .bar-fill { height: 100%; border-radius: 6px; }
        .bar-val { width: 18%; text-align: right; font-size: 11px; font-weight: 700; color: #2c1810; }
        .legend-dot { display: inline-block; width: 10px; height: 10px; border-radius: 3px; margin-right: 6px; vertical-align: middle; }

        .summary-box {
            margin-top: 18px; padding: 14px 18px;
            background: #FAF0DC; border: 1px solid #CDB58F; border-left: 4px solid #d99b26;
            border-radius: 8px; break-inside: avoid;
        }
        .summary-box ul { margin-top: 6px; padding-left: 18px; }
        .summary-box li { font-size: 11px; margin-bottom: 4px; }

        .footer-doc {
            padding: 14px 28px;
            border-top: 2px solid #193027;
            display: flex; justify-content: space-between;
            font-size: 10px; color: #57534e;
            background: #FAF0DC;
        }

        @media print {
            body { background: #ffffff; font-size: 10.5px; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            .no-print { display: none !important; }
            .sheet { margin: 0; box-shadow: none; border-radius: 0; max-width: 100%; }
            .stat-card, .chart-box, .summary-box { break-inside: avoid; }
        }
        @page { size: A4 portrait; margin: 12mm 12mm; }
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

    <div class="no-print">
        <h2>Pratinjau Cetak &mdash; Laporan Resmi AnimalFriends &mdash; {{ $periodLabel }}</h2>
        <button class="btn-print" onclick="window.print()">Cetak Laporan (A4)</button>
        <a href="{{ route((auth()->user()->hasRole('Super Admin') ? 'super-admin' : 'petugas') . '.reports.index') }}" class="btn-close">Kembali ke Laporan</a>
    </div>

    <div class="sheet">
        <div class="header">
            <div class="brand-row">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="#f3c87b">
                    <circle cx="11" cy="4" r="2"/><circle cx="18" cy="8" r="2"/><circle cx="20" cy="16" r="2"/>
                    <path d="M9 10a5 5 0 0 1 5 5v3.5a3.5 3.5 0 0 1-6.84 1.045Q6.52 17.48 4.46 16.84A3.5 3.5 0 0 1 5.5 10Z"/>
                </svg>
                <div>
                    <h1>Animal<span>Friends</span> &ndash; Laporan Operasional Resmi</h1>
                    <p>Platform Manajemen &amp; Perantara Adopsi Satwa Peliharaan</p>
                </div>
            </div>
            <div class="header-right">
                <div style="font-size:13px; font-weight:700; color:#f3c87b;">Periode: {{ $periodLabel }}</div>
                <div>Dicetak: {{ now('Asia/Jakarta')->translatedFormat('d F Y, H:i') }} WIB</div>
                <div>Oleh: {{ auth()->user()->name ?? 'Super Admin' }}</div>
            </div>
        </div>

        <div class="content">
            <div class="stats-grid">
                <div class="stat-card card-emerald">
                    <div class="stat-label">Pengumuman Baru</div>
                    <div class="stat-value">{{ $announcementStats['new_in_period'] }}</div>
                    <div class="stat-desc">Total semua: {{ $announcementStats['total_all'] }}</div>
                </div>
                <div class="stat-card card-navy">
                    <div class="stat-label">Permohonan Masuk</div>
                    <div class="stat-value">{{ $applicationStats['total'] }}</div>
                    <div class="stat-desc">Disetujui: {{ $applicationStats['approved'] }}</div>
                </div>
                <div class="stat-card card-plum">
                    <div class="stat-label">Adopsi Selesai</div>
                    <div class="stat-value">{{ $applicationStats['completed'] }}</div>
                    <div class="stat-desc">Rasio konversi: {{ $adoptionRate }}%</div>
                </div>
                <div class="stat-card card-burgundy">
                    <div class="stat-label">Satwa Mendesak Aktif</div>
                    <div class="stat-value">{{ $urgentReport['very_urgent_active'] + $urgentReport['urgent_active'] }}</div>
                    <div class="stat-desc">Sangat mendesak: {{ $urgentReport['very_urgent_active'] }}</div>
                </div>
            </div>

            <div class="section-title">1. Perkembangan Pengumuman &amp; Adopsi Selesai (6 Bulan Terakhir)</div>
            <div class="chart-box">
                @foreach ($monthlyLabels as $idx => $mLabel)
                    @php
                        $annVal = (int) ($monthlyAnnouncements[$idx] ?? 0);
                        $adoVal = (int) ($monthlyAdoptions[$idx] ?? 0);
                        $annPct = round(($annVal / $maxMonthly) * 100);
                        $adoPct = round(($adoVal / $maxMonthly) * 100);
                    @endphp
                    <div class="bar-row">
                        <div class="bar-label" style="width:18%;">{{ $mLabel }}</div>
                        <div style="flex:1;">
                            <div class="bar-track" style="margin-bottom:3px;">
                                <div class="bar-fill" style="width:{{ max($annVal > 0 ? 3 : 0, $annPct) }}%; background:#193027;"></div>
                            </div>
                            <div class="bar-track">
                                <div class="bar-fill" style="width:{{ max($adoVal > 0 ? 3 : 0, $adoPct) }}%; background:#d99b26;"></div>
                            </div>
                        </div>
                        <div class="bar-val" style="width:14%;">{{ $annVal }} / {{ $adoVal }}</div>
                    </div>
                @endforeach
                <div style="font-size:10px; color:#57534e; margin-top:6px;">
                    <span class="legend-dot" style="background:#193027;"></span>Pengumuman Baru &nbsp;&nbsp;&nbsp;
                    <span class="legend-dot" style="background:#d99b26;"></span>Adopsi Selesai
                </div>
            </div>

            <div class="section-title">2. Distribusi Kategori Satwa &amp; Keberhasilan Adopsi</div>
            <div class="chart-box">
                @forelse ($categoryStats as $idx => $cat)
                    @php
                        $cColor = $catColors[$cat->name] ?? $articlePalette[$idx % count($articlePalette)];
                        $pct = round(($cat->animals_count / $maxCat) * 100);
                    @endphp
                    <div class="bar-row">
                        <div class="bar-label" style="width:24%;">
                            <span class="legend-dot" style="background:{{ $cColor }};"></span>{{ $cat->name }}
                        </div>
                        <div class="bar-track">
                            <div class="bar-fill" style="width:{{ max($cat->animals_count > 0 ? 3 : 0, $pct) }}%; background:{{ $cColor }};"></div>
                        </div>
                        <div class="bar-val" style="width:22%;">{{ $cat->animals_count }} satwa ({{ $cat->adopted_count }} adopsi)</div>
                    </div>
                @empty
                    <p style="color:#78716c;">Belum ada data kategori satwa.</p>
                @endforelse
            </div>

            <div class="section-title">3. Artikel Edukasi Paling Banyak Dibaca</div>
            <div class="chart-box">
                @forelse ($topArticles as $idx => $art)
                    @php
                        $aColor = $articlePalette[$idx % count($articlePalette)];
                        $aPct = round(($art->views_count / $maxViews) * 100);
                    @endphp
                    <div class="bar-row">
                        <div class="bar-label" style="width:42%;">
                            <span class="legend-dot" style="background:{{ $aColor }};"></span>{{ \Illuminate\Support\Str::limit($art->title, 44) }}
                        </div>
                        <div class="bar-track">
                            <div class="bar-fill" style="width:{{ max($art->views_count > 0 ? 3 : 0, $aPct) }}%; background:{{ $aColor }};"></div>
                        </div>
                        <div class="bar-val" style="width:16%;">{{ number_format($art->views_count) }} tayangan</div>
                    </div>
                @empty
                    <p style="color:#78716c;">Belum ada data tayangan artikel.</p>
                @endforelse
            </div>

            <div class="section-title">4. Riwayat Adopsi Selesai &mdash; {{ $periodLabel }}</div>
            <table>
                <thead>
                    <tr>
                        <th>No.</th><th>Nama Satwa</th><th>Jenis</th><th>Pemilik Lama</th><th>Adopter Baru</th><th>Tanggal Selesai</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($completedHandovers as $i => $handover)
                        @php
                            $animal = $handover->application->announcement->animal ?? null;
                        @endphp
                        <tr>
                            <td style="text-align:center;">{{ $i + 1 }}</td>
                            <td><strong>{{ $animal?->name ?? '-' }}</strong></td>
                            <td>{{ $animal?->animalType?->name ?? '-' }}</td>
                            <td>{{ $animal?->user?->name ?? '-' }}</td>
                            <td>{{ $handover->application->applicant?->name ?? '-' }}</td>
                            <td>{{ $handover->completed_at?->translatedFormat('d M Y H:i') ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" style="text-align:center; color:#78716c;">Belum ada adopsi yang diselesaikan pada periode ini.</td></tr>
                    @endforelse
                </tbody>
            </table>

            @if (!empty($summaryNotes))
                <div class="summary-box">
                    <strong style="color:#193027;">Kesimpulan &amp; Ringkasan Data Aktual:</strong>
                    <ul>
                        @foreach ($summaryNotes as $note)
                            <li>{{ $note }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>

        <div class="footer-doc">
            <div>AnimalFriends &ndash; Platform Adopsi Hewan Peliharaan &middot; &copy; {{ date('Y') }}</div>
            <div>Laporan Resmi Periode: {{ $periodLabel }}</div>
        </div>
    </div>
</body>
</html>
