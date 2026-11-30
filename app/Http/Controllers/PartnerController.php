<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Partner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PartnerController extends Controller
{
    /**
     * Halaman Publik: Menampilkan direktori mitra shelter, klinik hewan, dan komunitas satwa.
     */
    public function publicIndex(Request $request)
    {
        $type = $request->query('type', 'all');
        $city = $request->query('city');
        $search = $request->query('q');

        $query = Partner::where('partnership_status', 'active');

        if ($type !== 'all' && !empty($type)) {
            $typeAliases = match ($type) {
                'klinik', 'clinic' => ['klinik', 'clinic'],
                'komunitas', 'rescue_community' => ['komunitas', 'rescue_community'],
                'organisasi', 'organization' => ['organisasi', 'organization'],
                default => [$type],
            };
            $query->whereIn('type', $typeAliases);
        }

        if (!empty($city)) {
            $query->where('city', 'like', "%{$city}%");
        }

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('services_description', 'like', "%{$search}%");
            });
        }

        $partners = $query->orderBy('is_verified', 'desc')->latest()->paginate(9)->withQueryString();
        $cities = Partner::where('partnership_status', 'active')->distinct()->pluck('city')->filter()->sort()->values();
        $totalPartners = Partner::where('partnership_status', 'active')->count();
        $verifiedCount = Partner::where('partnership_status', 'active')->where('is_verified', true)->count();

        return view('partners.index', compact('partners', 'type', 'city', 'search', 'cities', 'totalPartners', 'verifiedCount'));
    }

    /**
     * Halaman Publik: Detail profil organisasi mitra.
     */
    public function publicShow(string $slug)
    {
        $partner = Partner::where('slug', $slug)
            ->where('partnership_status', 'active')
            ->firstOrFail();

        $relatedPartners = Partner::where('partnership_status', 'active')
            ->where('id', '!=', $partner->id)
            ->orderByDesc('is_verified')
            ->latest()
            ->limit(3)
            ->get();

        return view('partners.show', compact('partner', 'relatedPartners'));
    }

    /**
     * Super Admin: Manajemen data seluruh mitra
     */
    public function adminIndex(Request $request)
    {
        $status = $request->query('status', 'all');
        $search = $request->query('q');

        $query = Partner::withCount('coordinations');

        if ($status !== 'all' && !empty($status)) {
            $query->where('partnership_status', $status);
        }

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('city', 'like', "%{$search}%")
                    ->orWhere('contact_person', 'like', "%{$search}%");
            });
        }

        $partners = $query->latest()->paginate(12)->withQueryString();

        return view('super-admin.partners.index', compact('partners', 'status', 'search'));
    }

    /**
     * Menyimpan mitra baru oleh Super Admin
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', new \App\Rules\ContainsLetters(), 'max:255'],
            'type' => ['required', 'in:shelter,klinik,komunitas,organisasi'],
            'contact_person' => ['required', 'string', new \App\Rules\ContainsLetters(), 'max:255'],
            'phone' => ['required', 'string', 'max:25'],
            'whatsapp' => ['nullable', 'string', 'max:25'],
            'email' => ['nullable', 'email', 'max:255'],
            'website' => ['nullable', 'url', 'max:255'],
            'address' => ['required', 'string', new \App\Rules\ContainsLetters(), 'max:500'],
            'city' => ['required', 'string', new \App\Rules\ContainsLetters(), 'max:100'],
            'province' => ['required', 'string', new \App\Rules\ContainsLetters(), 'max:100'],
            'description' => ['required', 'string', new \App\Rules\ContainsLetters()],
            'services_description' => ['nullable', 'string', new \App\Rules\ContainsLetters()],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'cover_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'social_links' => ['nullable', 'array'],
            'is_verified' => ['nullable', 'boolean'],
        ], $this->partnerValidationMessages());

        $logoPath = null;
        if ($request->hasFile('logo')) {
            $logoPath = $request->file('logo')->store('partners', 'public');
        }

        $coverPath = null;
        if ($request->hasFile('cover_photo')) {
            $coverPath = $request->file('cover_photo')->store('partners/covers', 'public');
        }

        $socialLinks = array_filter($validated['social_links'] ?? [], fn ($v) => !empty($v));

        $partner = Partner::create([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']) . '-' . rand(100, 999),
            'type' => $validated['type'],
            'contact_person' => $validated['contact_person'],
            'phone' => $validated['phone'],
            'whatsapp' => $validated['whatsapp'] ?? $validated['phone'],
            'email' => $validated['email'] ?? null,
            'website' => $validated['website'] ?? null,
            'social_links' => !empty($socialLinks) ? $socialLinks : null,
            'address' => $validated['address'],
            'city' => $validated['city'],
            'province' => $validated['province'],
            'description' => $validated['description'],
            'services_description' => $validated['services_description'] ?? null,
            'logo_path' => $logoPath,
            'cover_photo_path' => $coverPath,
            'partnership_status' => 'active',
            'is_verified' => $request->boolean('is_verified', true),
        ]);

        ActivityLog::record(
            'partner_created',
            "Menambahkan mitra baru: '{$partner->name}' ({$partner->type})",
            $partner
        );

        return redirect()
            ->route('super-admin.partners.index')
            ->with('success', "Mitra '{$partner->name}' berhasil ditambahkan!");
    }

    /**
     * Memperbarui data mitra oleh Super Admin
     */
    public function update(Request $request, Partner $partner)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', new \App\Rules\ContainsLetters(), 'max:255'],
            'type' => ['required', 'in:shelter,klinik,komunitas,organisasi'],
            'contact_person' => ['required', 'string', new \App\Rules\ContainsLetters(), 'max:255'],
            'phone' => ['required', 'string', 'max:25'],
            'whatsapp' => ['nullable', 'string', 'max:25'],
            'email' => ['nullable', 'email', 'max:255'],
            'website' => ['nullable', 'url', 'max:255'],
            'address' => ['required', 'string', new \App\Rules\ContainsLetters(), 'max:500'],
            'city' => ['required', 'string', new \App\Rules\ContainsLetters(), 'max:100'],
            'province' => ['required', 'string', new \App\Rules\ContainsLetters(), 'max:100'],
            'description' => ['required', 'string', new \App\Rules\ContainsLetters()],
            'services_description' => ['nullable', 'string', new \App\Rules\ContainsLetters()],
            'partnership_status' => ['required', 'in:active,inactive,pending'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'cover_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'social_links' => ['nullable', 'array'],
            'is_verified' => ['nullable', 'boolean'],
        ], $this->partnerValidationMessages());

        $socialLinks = array_filter($validated['social_links'] ?? [], fn ($v) => !empty($v));
        $normalizedLinks = !empty($socialLinks) ? $socialLinks : null;
        $newVerified = $request->boolean('is_verified');

        if (!$this->hasFormChanges([
            [$partner->name, $validated['name']],
            [$partner->type, $validated['type']],
            [$partner->contact_person, $validated['contact_person']],
            [$partner->phone, $validated['phone']],
            [$partner->whatsapp, $validated['whatsapp'] ?? null],
            [$partner->email, $validated['email'] ?? null],
            [$partner->website, $validated['website'] ?? null],
            [$partner->address, $validated['address']],
            [$partner->city, $validated['city']],
            [$partner->province, $validated['province']],
            [$partner->description, $validated['description']],
            [$partner->services_description, $validated['services_description'] ?? null],
            [$partner->partnership_status, $validated['partnership_status']],
            [$partner->social_links ?? [], $normalizedLinks ?? [], 'array'],
            [$partner->is_verified, $newVerified, 'bool'],
        ], $request, ['logo', 'cover_photo'])) {
            return $this->noChangesRedirect('super-admin.partners.index');
        }

        if ($request->hasFile('logo')) {
            if ($partner->logo_path && Storage::disk('public')->exists($partner->logo_path)) {
                Storage::disk('public')->delete($partner->logo_path);
            }
            $validated['logo_path'] = $request->file('logo')->store('partners', 'public');
        }

        if ($request->hasFile('cover_photo')) {
            if ($partner->cover_photo_path && Storage::disk('public')->exists($partner->cover_photo_path)) {
                Storage::disk('public')->delete($partner->cover_photo_path);
            }
            $validated['cover_photo_path'] = $request->file('cover_photo')->store('partners/covers', 'public');
        }

        $socialLinks = array_filter($validated['social_links'] ?? [], fn ($v) => !empty($v));
        $validated['social_links'] = !empty($socialLinks) ? $socialLinks : null;
        $validated['is_verified'] = $request->boolean('is_verified');

        $partner->update($validated);

        ActivityLog::record(
            'partner_updated',
            "Memperbarui data mitra: '{$partner->name}'",
            $partner
        );

        return redirect()
            ->route('super-admin.partners.index')
            ->with('success', "Data mitra '{$partner->name}' berhasil diperbarui!");
    }

    /**
     * Mengaktifkan atau menonaktifkan status kemitraan
     */
    public function toggleStatus(Partner $partner)
    {
        $partner->partnership_status = $partner->partnership_status === 'active' ? 'inactive' : 'active';
        $partner->save();

        $label = $partner->partnership_status === 'active' ? 'diaktifkan' : 'dinonaktifkan';

        ActivityLog::record(
            'partner_status_toggled',
            "Mitra '{$partner->name}' {$label}",
            $partner
        );

        return back()->with('success', "Status mitra '{$partner->name}' berhasil {$label}.");
    }

    /**
     * Menghapus mitra oleh Super Admin (cegah jika memiliki riwayat koordinasi)
     */
    public function destroy(Partner $partner)
    {
        if ($partner->coordinations()->exists()) {
            $partner->partnership_status = 'inactive';
            $partner->save();

            ActivityLog::record(
                'partner_deactivated_instead_of_delete',
                "Mitra '{$partner->name}' dinonaktifkan karena memiliki riwayat koordinasi satwa.",
                $partner
            );

            return redirect()
                ->route('super-admin.partners.index')
                ->with('success', "Mitra '{$partner->name}' memiliki riwayat koordinasi sehingga dinonaktifkan (bukan dihapus).");
        }

        $name = $partner->name;

        if ($partner->logo_path && Storage::disk('public')->exists($partner->logo_path)) {
            Storage::disk('public')->delete($partner->logo_path);
        }
        if ($partner->cover_photo_path && Storage::disk('public')->exists($partner->cover_photo_path)) {
            Storage::disk('public')->delete($partner->cover_photo_path);
        }

        $partner->delete();

        ActivityLog::record(
            'partner_deleted',
            "Menghapus mitra: '{$name}'"
        );

        return redirect()
            ->route('super-admin.partners.index')
            ->with('success', "Mitra '{$name}' telah dihapus dari sistem.");
    }

    /**
     * Pesan validasi khusus berbahasa Indonesia untuk form mitra & shelter.
     */
    private function partnerValidationMessages(): array
    {
        return [
            'name.required' => 'Nama mitra atau shelter wajib diisi.',
            'name.max' => 'Nama mitra maksimal 255 karakter.',
            'type.required' => 'Silakan pilih jenis mitra terlebih dahulu.',
            'type.in' => 'Jenis mitra yang dipilih tidak valid.',
            'contact_person.required' => 'Nama narahubung (contact person) wajib diisi.',
            'phone.required' => 'Nomor telepon mitra wajib diisi.',
            'email.email' => 'Format alamat email mitra tidak valid.',
            'website.url' => 'Format tautan situs web tidak valid (harus diawali http:// atau https://).',
            'address.required' => 'Alamat lengkap mitra wajib diisi.',
            'city.required' => 'Kota/Kabupaten lokasi mitra wajib diisi.',
            'province.required' => 'Provinsi lokasi mitra wajib diisi.',
            'description.required' => 'Deskripsi atau profil mitra wajib diisi.',
            'partnership_status.required' => 'Silakan pilih status kemitraan.',
            'partnership_status.in' => 'Status kemitraan tidak valid.',
            'logo.image' => 'Logo mitra harus berupa file gambar.',
            'logo.mimes' => 'Format logo yang didukung: JPG, JPEG, PNG, atau WebP.',
            'logo.max' => 'Ukuran logo maksimal 2 MB.',
            'cover_photo.image' => 'Foto sampul mitra harus berupa file gambar.',
            'cover_photo.mimes' => 'Format foto sampul yang didukung: JPG, JPEG, PNG, atau WebP.',
            'cover_photo.max' => 'Ukuran foto sampul maksimal 4 MB.',
        ];
    }
}
