<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    /**
     * Menampilkan daftar pengguna dengan filter role, status, pencarian, dan pengurutan.
     */
    public function index(Request $request)
    {
        $role = $request->query('role', 'all');
        $status = $request->query('status', 'all');
        $sort = $request->query('sort', 'role_name');
        $search = $request->query('q');

        $query = User::with('roles');

        if ($role !== 'all' && !empty($role)) {
            $query->role($role);
        }

        if ($status === 'active') {
            $query->where('is_active', true);
        } elseif ($status === 'inactive') {
            $query->where('is_active', false);
        }

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('city', 'like', "%{$search}%");
            });
        }

        if ($sort === 'oldest') {
            $query->oldest();
        } elseif ($sort === 'latest') {
            $query->latest();
        } elseif ($sort === 'name_asc') {
            $query->orderBy('name', 'asc');
        } elseif ($sort === 'name_desc') {
            $query->orderBy('name', 'desc');
        } else {
            // Default: Urutkan berdasarkan Role (Super Admin -> Petugas -> Member) lalu Nama alfabetis
            $query->orderByRaw("
                CASE (
                    SELECT r.name FROM model_has_roles mhr
                    INNER JOIN roles r ON r.id = mhr.role_id
                    WHERE mhr.model_id = users.id AND mhr.model_type = ?
                    LIMIT 1
                )
                    WHEN 'Super Admin' THEN 1
                    WHEN 'Petugas' THEN 2
                    WHEN 'Member' THEN 3
                    ELSE 4
                END ASC, users.name ASC
            ", [User::class]);
        }

        $users = $query->paginate(15)->withQueryString();
        $roles = Role::orderBy('id')->get();

        $counts = [
            'all' => User::count(),
            'admin' => User::role('Super Admin')->count(),
            'petugas' => User::role('Petugas')->count(),
            'member' => User::role('Member')->count(),
            'active' => User::where('is_active', true)->count(),
            'inactive' => User::where('is_active', false)->count(),
        ];

        return view('super-admin.users.index', compact(
            'users',
            'role',
            'status',
            'sort',
            'search',
            'roles',
            'counts'
        ));
    }

    /**
     * Membuat akun baru oleh Super Admin.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', new \App\Rules\ContainsLetters(), 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role' => ['required', 'exists:roles,name'],
            'phone' => ['nullable', 'string', 'max:25'],
            'city' => ['nullable', 'string', new \App\Rules\ContainsLetters(), 'max:100'],
            'province' => ['nullable', 'string', new \App\Rules\ContainsLetters(), 'max:100'],
            'is_active' => ['nullable', 'boolean'],
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'name.required' => 'Nama lengkap pengguna wajib diisi.',
            'email.required' => 'Alamat email pengguna wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'email.unique' => 'Email ini sudah terdaftar di sistem.',
            'password.required' => 'Password pengguna wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'role.required' => 'Silakan pilih peran (role) pengguna terlebih dahulu.',
            'role.exists' => 'Peran yang dipilih tidak ditemukan.',
            'avatar.image' => 'Foto profil harus berupa file gambar.',
            'avatar.mimes' => 'Format foto profil yang didukung: JPG, JPEG, PNG, atau WebP.',
            'avatar.max' => 'Ukuran foto profil maksimal 2 MB.',
        ]);

        $avatarPath = null;
        if ($request->hasFile('avatar')) {
            $avatarPath = $request->file('avatar')->store('avatars', 'public');
        }

        $user = DB::transaction(function () use ($validated, $request, $avatarPath) {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'phone' => $validated['phone'] ?? null,
                'city' => $validated['city'] ?? null,
                'province' => $validated['province'] ?? null,
                'avatar_path' => $avatarPath,
                'is_active' => $request->boolean('is_active', true),
                'email_verified_at' => now(),
            ]);

            $user->assignRole($validated['role']);

            ActivityLog::record(
                'user_created_by_admin',
                "Super Admin membuat akun baru: {$user->name} ({$user->email}) dengan role {$validated['role']}",
                $user,
                ['role' => $validated['role'], 'is_active' => $user->is_active]
            );

            return $user;
        });

        return redirect()
            ->route('super-admin.users.index')
            ->with('success', "Akun untuk {$user->name} ({$validated['role']}) berhasil dibuat!");
    }

    /**
     * Memperbarui Role dan Status Akun pengguna oleh Super Admin.
     * Data pribadi (nama, email, telepon, alamat, password, foto) hanya diubah oleh pengguna di Profil Saya.
     */
    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'role' => ['required', 'exists:roles,name'],
            'is_active' => ['required', 'boolean'],
        ], [
            'role.required' => 'Silakan pilih peran (role) pengguna terlebih dahulu.',
            'role.exists' => 'Peran yang dipilih tidak valid.',
            'is_active.required' => 'Silakan pilih status aktif pengguna.',
        ]);

        $oldRole = $user->getRoleNames()->first();
        $newRole = $validated['role'];
        $oldActive = (bool) $user->is_active;
        $newActive = (bool) $validated['is_active'];

        if ($oldRole === $newRole && $oldActive === $newActive) {
            return $this->noChangesRedirect('super-admin.users.index');
        }

        // Proteksi: jangan biarkan sistem kehilangan Super Admin aktif terakhir
        if ($oldRole === 'Super Admin' && ($newRole !== 'Super Admin' || !$newActive)) {
            $otherActiveSuperAdmins = User::role('Super Admin')
                ->where('id', '!=', $user->id)
                ->where('is_active', true)
                ->count();

            if ($otherActiveSuperAdmins === 0) {
                return redirect()
                    ->route('super-admin.users.index')
                    ->with('error', 'Sistem harus memiliki minimal satu Super Admin aktif. Perubahan role/status dibatalkan.');
            }
        }

        // Proteksi: Super Admin tidak dapat menonaktifkan akunnya sendiri lewat form edit
        if ($user->id === auth()->id() && !$newActive) {
            return redirect()
                ->route('super-admin.users.index')
                ->with('error', 'Anda tidak dapat menonaktifkan akun Anda sendiri.');
        }

        DB::transaction(function () use ($user, $oldRole, $newRole, $oldActive, $newActive) {
            $user->update(['is_active' => $newActive]);
            $user->syncRoles([$newRole]);

            // Clear Spatie permission cache agar perubahan role langsung berlaku
            app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

            $changes = [];
            if ($oldRole !== $newRole) {
                $changes[] = "role dari {$oldRole} ke {$newRole}";
            }
            if ($oldActive !== $newActive) {
                $changes[] = 'status akun menjadi ' . ($newActive ? 'Aktif' : 'Nonaktif');
            }

            $desc = !empty($changes)
                ? "Super Admin mengubah " . implode(' dan ', $changes) . " untuk akun {$user->name}"
                : "Super Admin menyimpan pengaturan role & status akun {$user->name}";

            ActivityLog::record(
                $oldRole !== $newRole ? 'user_role_changed' : 'user_status_updated',
                $desc,
                $user,
                [
                    'before_role' => $oldRole,
                    'after_role' => $newRole,
                    'before_active' => $oldActive,
                    'after_active' => $newActive,
                ]
            );
        });

        return redirect()
            ->route('super-admin.users.index')
            ->with('success', "Role dan status akun {$user->name} berhasil diperbarui!");
    }

    /**
     * Menampilkan daftar pengguna (Read-Only) untuk Petugas.
     */
    public function petugasIndex(Request $request)
    {
        $role = $request->query('role', 'all');
        $status = $request->query('status', 'all');
        $sort = $request->query('sort', 'role_name');
        $search = $request->query('q');

        $query = User::with('roles');

        if ($role !== 'all' && !empty($role)) {
            $query->role($role);
        }

        if ($status === 'active') {
            $query->where('is_active', true);
        } elseif ($status === 'inactive') {
            $query->where('is_active', false);
        }

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('city', 'like', "%{$search}%");
            });
        }

        if ($sort === 'oldest') {
            $query->oldest();
        } elseif ($sort === 'latest') {
            $query->latest();
        } elseif ($sort === 'name_asc') {
            $query->orderBy('name', 'asc');
        } elseif ($sort === 'name_desc') {
            $query->orderBy('name', 'desc');
        } else {
            $query->orderByRaw("
                CASE (
                    SELECT r.name FROM model_has_roles mhr
                    INNER JOIN roles r ON r.id = mhr.role_id
                    WHERE mhr.model_id = users.id AND mhr.model_type = ?
                    LIMIT 1
                )
                    WHEN 'Super Admin' THEN 1
                    WHEN 'Petugas' THEN 2
                    WHEN 'Member' THEN 3
                    ELSE 4
                END ASC, users.name ASC
            ", [User::class]);
        }

        $users = $query->paginate(15)->withQueryString();
        $roles = Role::orderBy('id')->get();

        $counts = [
            'all'      => User::count(),
            'admin'    => User::role('Super Admin')->count(),
            'petugas'  => User::role('Petugas')->count(),
            'member'   => User::role('Member')->count(),
            'active'   => User::where('is_active', true)->count(),
            'inactive' => User::where('is_active', false)->count(),
        ];

        return view('petugas.users.index', compact(
            'users', 'role', 'status', 'sort', 'search', 'roles', 'counts'
        ));
    }

    /**
     * Menampilkan detail profil pengguna (Read-Only) untuk Petugas.
     */
    public function petugasShow(User $user)
    {
        $user->load('roles');
        return view('petugas.users.show', compact('user'));
    }

    /**
     * Mengaktifkan atau menonaktifkan status akun.
     */
    public function toggleActive(User $user)
    {
        if ($user->id === auth()->id()) {
            return redirect()
                ->route('super-admin.users.index')
                ->with('error', 'Anda tidak dapat menonaktifkan akun Anda sendiri.');
        }

        if ($user->hasRole('Super Admin') && $user->is_active) {
            $otherActiveSuperAdmins = User::role('Super Admin')
                ->where('id', '!=', $user->id)
                ->where('is_active', true)
                ->count();

            if ($otherActiveSuperAdmins === 0) {
                return redirect()
                    ->route('super-admin.users.index')
                    ->with('error', 'Tidak dapat menonaktifkan Super Admin aktif terakhir.');
            }
        }

        $user->is_active = !$user->is_active;
        $user->save();

        $statusText = $user->is_active ? 'diaktifkan kembali' : 'dinonaktifkan';

        ActivityLog::record(
            'user_status_toggled',
            "Akun {$user->name} telah {$statusText} oleh Super Admin",
            $user
        );

        return redirect()
            ->route('super-admin.users.index')
            ->with('success', "Akun {$user->name} berhasil {$statusText}.");
    }

    /**
     * Menghapus akun pengguna (cegah jika memiliki riwayat transaksi penting).
     */
    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return redirect()
                ->route('super-admin.users.index')
                ->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        if ($user->hasRole('Super Admin')) {
            $otherSuperAdmins = User::role('Super Admin')->where('id', '!=', $user->id)->count();
            if ($otherSuperAdmins === 0) {
                return redirect()
                    ->route('super-admin.users.index')
                    ->with('error', 'Tidak dapat menghapus satu-satunya akun Super Admin.');
            }
        }

        $hasHistory = $user->animals()->exists() || $user->adoptionApplications()->exists();
        if ($hasHistory) {
            $user->is_active = false;
            $user->save();

            ActivityLog::record(
                'user_deactivated_instead_of_delete',
                "Akun {$user->name} dinonaktifkan (bukan dihapus) karena memiliki riwayat hewan/permohonan adopsi.",
                $user
            );

            return redirect()
                ->route('super-admin.users.index')
                ->with('success', "Akun {$user->name} memiliki riwayat pengumuman/adopsi sehingga dinonaktifkan untuk menjaga integritas data.");
        }

        $name = $user->name;
        if ($user->avatar_path && Storage::disk('public')->exists($user->avatar_path)) {
            Storage::disk('public')->delete($user->avatar_path);
        }
        $user->delete();

        ActivityLog::record(
            'user_deleted_by_admin',
            "Super Admin menghapus akun: {$name}"
        );

        return redirect()
            ->route('super-admin.users.index')
            ->with('success', "Akun {$name} telah berhasil dihapus.");
    }
}
