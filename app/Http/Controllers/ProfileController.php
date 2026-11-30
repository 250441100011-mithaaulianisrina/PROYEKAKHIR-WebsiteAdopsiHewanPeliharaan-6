<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form with full details.
     */
    public function edit(Request $request): View
    {
        $user = $request->user();

        return view('profile.edit', [
            'user' => $user,
            'roleName' => $user->getRoleNames()->first() ?? 'Member',
        ]);
    }

    public function editForUser(Request $request, User $user): View
    {
        $this->ensureOwnUser($request, $user);

        return $this->edit($request);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();
        $validated = $request->validated();

        $wantsRemoveAvatar = $request->boolean('remove_avatar') && !empty($user->avatar);

        if (!$this->hasFormChanges([
            [$user->name, $validated['name']],
            [$user->email, $validated['email']],
            [$user->phone, $validated['phone'] ?? null],
            [$user->address, $validated['address'] ?? null],
            [$user->city, $validated['city'] ?? null],
            [$user->province, $validated['province'] ?? null],
            [false, $wantsRemoveAvatar, 'bool'],
        ], $request, ['avatar'])) {
            return $this->noChangesRedirect('profile.edit');
        }

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->phone = $validated['phone'] ?? null;
        $user->address = $validated['address'] ?? null;
        $user->city = $validated['city'] ?? null;
        $user->province = $validated['province'] ?? null;

        // Reset email verification if email changed
        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        // Handle avatar removal
        if ($request->boolean('remove_avatar')) {
            if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
                Storage::disk('public')->delete($user->avatar);
            }
            $user->avatar = null;
        }

        // Handle new avatar upload
        if ($request->hasFile('avatar')) {
            // Delete old avatar if exists
            if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
                Storage::disk('public')->delete($user->avatar);
            }

            $path = $request->file('avatar')->store('avatars/' . $user->id, 'public');
            $user->avatar = $path;
        }

        $user->save();

        // Record activity log
        if (class_exists(ActivityLog::class)) {
            ActivityLog::record(
                'updated',
                'Pengguna memperbarui informasi profil dan kontak akun.',
                $user
            );
        }

        return Redirect::route('profile.edit')->with('success', 'Profil akun berhasil diperbarui.');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ], [
            'password.required' => 'Password wajib diisi untuk mengonfirmasi penghapusan akun.',
            'password.current_password' => 'Password yang dimasukkan tidak sesuai.',
        ]);

        $user = $request->user();

        // Prevent Super Admin from deleting themselves accidentally
        if ($user->hasRole('Super Admin')) {
            return back()->with('error', 'Akun Super Admin utama tidak dapat dihapus demi keamanan sistem.');
        }

        // Delete avatar file if exists
        if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
            Storage::disk('public')->delete($user->avatar);
        }

        if (class_exists(ActivityLog::class)) {
            ActivityLog::record(
                'deleted',
                'Pengguna menghapus akun pribadi.',
                $user
            );
        }

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/')->with('success', 'Akun Anda berhasil dihapus.');
    }
}
