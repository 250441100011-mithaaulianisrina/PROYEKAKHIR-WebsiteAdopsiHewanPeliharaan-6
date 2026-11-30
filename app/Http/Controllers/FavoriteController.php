<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\AdoptionAnnouncement;
use App\Models\AdoptionFavorite;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FavoriteController extends Controller
{
    /**
     * Menampilkan daftar satwa favorit yang disimpan oleh Member
     */
    public function index()
    {
        $favorites = AdoptionFavorite::with([
            'announcement.animal.photos',
            'announcement.animal.animalType',
            'announcement.animal.user',
        ])
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(12);

        return view('member.favorites.index', compact('favorites'));
    }

    /**
     * Menampilkan favorit sendiri melalui URL dengan ID member.
     */
    public function show(Request $request, User $user): View
    {
        $this->ensureOwnUser($request, $user);

        return $this->index();
    }

    /**
     * Menambahkan atau menghapus satwa dari daftar favorit (Toggle)
     */
    public function toggle(AdoptionAnnouncement $announcement)
    {
        $userId = auth()->id();

        $existing = AdoptionFavorite::where('user_id', $userId)
            ->where('adoption_announcement_id', $announcement->id)
            ->first();

        if ($existing) {
            $existing->delete();
            $status = 'removed';
            $message = "{$announcement->animal->name} telah dihapus dari daftar favorit.";
        } else {
            AdoptionFavorite::create([
                'user_id' => $userId,
                'adoption_announcement_id' => $announcement->id,
            ]);
            $status = 'added';
            $message = "{$announcement->animal->name} berhasil ditambahkan ke daftar favorit!";

            ActivityLog::record(
                'favorite_added',
                "Menambahkan satwa '{$announcement->animal->name}' ke favorit",
                $announcement
            );
        }

        if (request()->wantsJson()) {
            return response()->json([
                'status' => $status,
                'message' => $message,
                'is_favorite' => $status === 'added',
            ]);
        }

        return back()->with('success', $message);
    }
}
