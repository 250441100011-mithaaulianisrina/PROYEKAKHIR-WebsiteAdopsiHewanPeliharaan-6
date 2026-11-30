<?php

namespace App\Http\Controllers;

use App\Models\AdoptionAnnouncement;
use App\Models\AdoptionApplication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdoptionApplicationController extends Controller
{
    /**
     * Menampilkan formulir pengajuan adopsi.
     */
    public function create(string $slug)
    {
        $announcement = AdoptionAnnouncement::with('animal')
            ->where('slug', $slug)
            ->where('review_status', 'approved')
            ->where('publication_status', 'published')
            ->where(function ($query) {
                $query->whereNull('expires_at')
                    ->orWhereDate('expires_at', '>=', now()->toDateString());
            })
            ->firstOrFail();

        if ($announcement->animal->user_id === auth()->id()) {
            return redirect()
                ->route('public.announcements.show', $slug)
                ->with('error', 'Kamu tidak dapat mengajukan adopsi untuk hewan yang kamu promosikan sendiri.');
        }

        return view('applications.create', compact('announcement'));
    }

    /**
     * Menyimpan pengajuan adopsi Member.
     */
    public function store(Request $request, string $slug)
    {
        $announcement = AdoptionAnnouncement::with('animal')
            ->where('slug', $slug)
            ->where('review_status', 'approved')
            ->where('publication_status', 'published')
            ->where(function ($query) {
                $query->whereNull('expires_at')
                    ->orWhereDate('expires_at', '>=', now()->toDateString());
            })
            ->firstOrFail();

        if ($announcement->animal->user_id === auth()->id()) {
            return redirect()
                ->route('public.announcements.show', $slug)
                ->with('error', 'Kamu tidak dapat mengajukan adopsi untuk hewan yang kamu promosikan sendiri.');
        }

        $validated = $request->validate([
            'reason' => ['required', 'string', new \App\Rules\ContainsLetters(), 'min:20', 'max:5000'],
            'experience' => ['nullable', 'string', new \App\Rules\ContainsLetters(), 'max:3000'],
            'living_environment' => ['nullable', 'string', new \App\Rules\ContainsLetters(), 'max:3000'],
            'care_plan' => ['nullable', 'string', new \App\Rules\ContainsLetters(), 'max:5000'],
        ], [
            'reason.required' => 'Alasan mengadopsi wajib diisi.',
            'reason.min' => 'Alasan mengadopsi minimal 20 karakter.',
        ]);

        $existingApplication = AdoptionApplication::where(
            'adoption_announcement_id',
            $announcement->id
        )
            ->where('applicant_id', auth()->id())
            ->whereNotIn('status', ['rejected', 'cancelled'])
            ->exists();

        if ($existingApplication) {
            return redirect()
                ->route('public.announcements.show', $slug)
                ->with('error', 'Kamu sudah memiliki pengajuan aktif untuk hewan ini.');
        }

        DB::transaction(function () use ($validated, $announcement) {
            $application = AdoptionApplication::create([
                'adoption_announcement_id' => $announcement->id,
                'applicant_id' => auth()->id(),
                'reason' => $validated['reason'],
                'experience' => $validated['experience'] ?? null,
                'living_environment' => $validated['living_environment'] ?? null,
                'care_plan' => $validated['care_plan'] ?? null,
                'status' => 'pending',
                'submitted_at' => now(),
            ]);

            $application->statusHistories()->create([
                'changed_by' => auth()->id(),
                'old_status' => null,
                'new_status' => 'pending',
                'notes' => 'Pengajuan adopsi berhasil dikirim.',
            ]);
        });

        return redirect()
            ->route('member.applications.index')
            ->with('success', 'Pengajuan adopsi berhasil dikirim. Silakan pantau status pengajuanmu.');
    }
}
