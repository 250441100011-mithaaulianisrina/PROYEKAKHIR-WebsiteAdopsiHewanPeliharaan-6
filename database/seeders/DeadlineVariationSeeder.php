<?php

namespace Database\Seeders;

use App\Models\AdoptionAnnouncement;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class DeadlineVariationSeeder extends Seeder
{
    public function run(): void
    {
        $nowWib = Carbon::now('Asia/Jakarta');
        $appTz = config('app.timezone', 'UTC');

        // Ambil pengumuman katalog aktif (approved + published) untuk variasi Mendesak, Sangat Mendesak, Terlewati
        $activeAnnouncements = AdoptionAnnouncement::query()
            ->where('review_status', 'approved')
            ->where('publication_status', 'published')
            ->orderBy('id')
            ->get();

        // Target tepat: 1 Terlewati, 5 Sangat Mendesak (0-14 hari), 7 Mendesak (15-21 hari), sisanya Normal (2/3/4 bulan)
        $expiredOffsets = [-2]; // 1 hewan Terlewati
        $veryUrgentOffsets = [1, 3, 5, 10, 14]; // 5 hewan Sangat Mendesak (termasuk H-5, H-3, H-1 untuk notifikasi)
        $urgentOffsets = [15, 16, 17, 18, 19, 20, 21]; // 7 hewan Mendesak
        $normalOffsets = [60, 90, 120]; // ~2 bulan, ~3 bulan, ~4 bulan

        $activeIndex = 0;
        $assignedIds = [];

        foreach ($activeAnnouncements as $announcement) {
            if ($activeIndex < count($expiredOffsets)) {
                $days = $expiredOffsets[$activeIndex];
            } elseif ($activeIndex < count($expiredOffsets) + count($veryUrgentOffsets)) {
                $days = $veryUrgentOffsets[$activeIndex - count($expiredOffsets)];
            } elseif ($activeIndex < count($expiredOffsets) + count($veryUrgentOffsets) + count($urgentOffsets)) {
                $days = $urgentOffsets[$activeIndex - count($expiredOffsets) - count($veryUrgentOffsets)];
            } else {
                $days = $normalOffsets[$activeIndex % count($normalOffsets)];
            }

            $deadlineWib = $nowWib->copy()->addDays($days)->endOfDay();
            $announcement->update([
                'expires_at' => $deadlineWib->copy()->timezone($appTz),
                'h5_notified_at' => null,
                'h5_notified_deadline' => null,
                'expired_notified_at' => null,
                'expired_notified_deadline' => null,
            ]);

            $assignedIds[] = $announcement->id;
            $activeIndex++;
        }

        // Pastikan pengumuman lain (pending/revision/adopted) memiliki deadline Normal (>21 hari)
        $otherAnnouncements = AdoptionAnnouncement::query()
            ->whereNotIn('id', $assignedIds)
            ->orderBy('id')
            ->get();

        foreach ($otherAnnouncements as $idx => $announcement) {
            $days = $normalOffsets[$idx % count($normalOffsets)];
            $deadlineWib = $nowWib->copy()->addDays($days)->endOfDay();
            $announcement->update([
                'expires_at' => $deadlineWib->copy()->timezone($appTz),
            ]);
        }
    }
}
