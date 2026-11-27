<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\AnimalType;
use App\Models\AnimalTypeRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AnimalTypeRequestController extends Controller
{
    /**
     * Menampilkan daftar permohonan jenis hewan baru dari Member ("Lainnya")
     */
    public function index(Request $request)
    {
        $status = $request->query('status', 'pending');
        $search = trim((string) $request->query('q', ''));

        $baseQuery = AnimalTypeRequest::with(['category', 'requester', 'reviewer']);

        if ($search !== '') {
            $baseQuery->where(function ($q) use ($search) {
                $q->where('requested_name', 'like', "%{$search}%")
                    ->orWhere('reason', 'like', "%{$search}%")
                    ->orWhereHas('category', fn ($c) => $c->where('name', 'like', "%{$search}%"))
                    ->orWhereHas('requester', fn ($r) => $r->where('name', 'like', "%{$search}%"));
            });
        }

        $counts = [
            'pending' => (clone $baseQuery)->where('status', 'pending')->count(),
            'approved' => (clone $baseQuery)->where('status', 'approved')->count(),
            'rejected' => (clone $baseQuery)->where('status', 'rejected')->count(),
            'all' => (clone $baseQuery)->count(),
        ];

        $query = clone $baseQuery;
        if ($status !== 'all') {
            $query->where('status', $status);
        }

        $requests = $query->latest()->paginate(15)->withQueryString();

        return view('petugas.type-requests.index', compact('requests', 'status', 'counts', 'search'));
    }

    /**
     * Menyetujui jenis hewan baru dan memasukkannya ke master data AnimalType
     */
    public function approve(Request $request, AnimalTypeRequest $typeRequest)
    {
        $validated = $request->validate([
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        DB::transaction(function () use ($typeRequest, $validated) {
            $locked = AnimalTypeRequest::lockForUpdate()->findOrFail($typeRequest->id);

            // Buat record jenis hewan baru di database jika belum ada
            $type = AnimalType::firstOrCreate(
                [
                    'animal_category_id' => $locked->animal_category_id,
                    'name' => trim($locked->requested_name),
                ],
                [
                    'slug' => Str::slug($locked->requested_name) . '-' . rand(100, 999),
                    'description' => 'Ditambahkan dari permohonan member: ' . $locked->requester->name,
                ]
            );

            $locked->update([
                'status' => 'approved',
                'reviewer_id' => auth()->id(),
                'reviewer_notes' => $validated['notes'] ?? 'Permohonan jenis hewan disetujui dan ditambahkan ke master data.',
                'reviewed_at' => now(),
            ]);

            ActivityLog::record(
                'animal_type_approved',
                "Menyetujui jenis hewan baru '{$locked->requested_name}' di bawah kategori '{$locked->category->name}'",
                $type,
                ['requested_by' => $locked->requester->name]
            );
        });

        return redirect()
            ->route('petugas.type-requests.index')
            ->with('success', "Jenis satwa '{$typeRequest->requested_name}' berhasil disetujui dan ditambahkan ke master data!");
    }

    /**
     * Menolak permohonan jenis hewan baru
     */
    public function reject(Request $request, AnimalTypeRequest $typeRequest)
    {
        $validated = $request->validate([
            'notes' => ['required', 'string', 'min:5', 'max:1000'],
        ], [
            'notes.required' => 'Alasan penolakan jenis hewan wajib diisi.',
            'notes.min' => 'Alasan penolakan minimal 5 karakter.',
        ]);

        DB::transaction(function () use ($typeRequest, $validated) {
            $locked = AnimalTypeRequest::lockForUpdate()->findOrFail($typeRequest->id);

            $locked->update([
                'status' => 'rejected',
                'reviewer_id' => auth()->id(),
                'reviewer_notes' => $validated['notes'],
                'reviewed_at' => now(),
            ]);

            ActivityLog::record(
                'animal_type_rejected',
                "Menolak permohonan jenis hewan '{$locked->requested_name}'",
                $locked,
                ['notes' => $validated['notes']]
            );
        });

        return redirect()
            ->route('petugas.type-requests.index')
            ->with('success', "Permohonan jenis satwa berhasil ditolak dengan catatan edukatif.");
    }
}
