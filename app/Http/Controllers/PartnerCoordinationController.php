<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\AdoptionAnnouncement;
use App\Models\Partner;
use App\Models\PartnerCoordination;
use Illuminate\Http\Request;

class PartnerCoordinationController extends Controller
{
    /**
     * Dashboard pemantauan kasus satwa mendesak dan riwayat koordinasi mitra
     */
    public function index(Request $request)
    {
        // Satwa dengan tingkat urgensi mendesak (urgent / very_urgent) yang aktif — urutkan Sangat Mendesak lebih dulu
        $urgentAnnouncements = AdoptionAnnouncement::with(['animal.photos', 'animal.animalType', 'animal.user'])
            ->whereIn('urgency_level', ['urgent', 'very_urgent'])
            ->where('publication_status', 'published')
            ->orderByRaw("CASE WHEN urgency_level = 'very_urgent' THEN 0 ELSE 1 END")
            ->orderBy('expires_at', 'asc')
            ->latest()
            ->get();

        // Riwayat log koordinasi mitra
        $coordinations = PartnerCoordination::with(['partner', 'announcement.animal', 'staff'])
            ->latest()
            ->paginate(12);

        // Daftar mitra aktif untuk form pencatatan
        $partners = Partner::where('partnership_status', 'active')->orderBy('name')->get();

        return view('petugas.coordinations.index', compact('urgentAnnouncements', 'coordinations', 'partners'));
    }

    /**
     * Menyimpan catatan koordinasi baru dengan mitra terkait satwa mendesak
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'partner_id' => ['required', 'exists:partners,id'],
            'adoption_announcement_id' => ['required', 'exists:adoption_announcements,id'],
            'contact_method' => ['required', 'in:whatsapp,telepon,email,kunjungan_langsung'],
            'contact_date' => ['required', 'date'],
            'purpose' => ['required', 'string', new \App\Rules\ContainsLetters(), 'max:255'],
            'outcome' => ['nullable', 'string', new \App\Rules\ContainsLetters()],
            'staff_notes' => ['nullable', 'string', new \App\Rules\ContainsLetters()],
            'follow_up_status' => ['required', 'in:pending,in_progress,resolved,cancelled'],
        ], [
            'partner_id.required' => 'Silakan pilih mitra terlebih dahulu.',
            'partner_id.exists' => 'Mitra yang dipilih tidak valid.',
            'adoption_announcement_id.required' => 'Silakan pilih pengumuman hewan terlebih dahulu.',
            'adoption_announcement_id.exists' => 'Pengumuman hewan yang dipilih tidak valid.',
            'contact_method.required' => 'Silakan pilih metode komunikasi terlebih dahulu.',
            'contact_method.in' => 'Metode komunikasi tidak valid.',
            'contact_date.required' => 'Tanggal koordinasi wajib diisi.',
            'contact_date.date' => 'Format tanggal koordinasi tidak valid.',
            'purpose.required' => 'Tujuan koordinasi wajib diisi.',
            'purpose.max' => 'Tujuan koordinasi maksimal 255 karakter.',
            'follow_up_status.required' => 'Silakan pilih status tindak lanjut.',
            'follow_up_status.in' => 'Status tindak lanjut tidak valid.',
        ]);

        $coordination = PartnerCoordination::create([
            'partner_id' => $validated['partner_id'],
            'adoption_announcement_id' => $validated['adoption_announcement_id'],
            'staff_id' => auth()->id(),
            'contact_date' => $validated['contact_date'],
            'contact_method' => $validated['contact_method'],
            'purpose' => $validated['purpose'],
            'outcome' => $validated['outcome'] ?? 'pending_confirmation',
            'staff_notes' => $validated['staff_notes'] ?? null,
            'follow_up_status' => $validated['follow_up_status'],
        ]);

        ActivityLog::record(
            'partner_coordination_logged',
            "Mencatat koordinasi kasus dengan mitra '{$coordination->partner->name}' untuk satwa '{$coordination->announcement->animal->name}'",
            $coordination
        );

        return redirect()
            ->route('petugas.coordinations.index')
            ->with('success', 'Catatan koordinasi kasus dengan mitra berhasil disimpan!');
    }
}
