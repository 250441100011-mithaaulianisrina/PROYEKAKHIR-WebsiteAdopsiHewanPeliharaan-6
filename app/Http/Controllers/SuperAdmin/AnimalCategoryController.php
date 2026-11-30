<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\AnimalCategory;
use App\Models\AnimalType;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AnimalCategoryController extends Controller
{
    private function categoriesRoute(): string
    {
        return auth()->user()?->hasRole('Super Admin')
            ? 'super-admin.categories.index'
            : 'petugas.categories.index';
    }

    /**
     * Menampilkan master data kategori dan jenis satwa
     */
    public function index()
    {
        $categories = AnimalCategory::with(['animalTypes' => function ($q) {
            $q->orderBy('name');
        }])->withCount('animalTypes')->orderBy('name')->get();

        return view('super-admin.categories.index', compact('categories'));
    }

    /**
     * Menambah kategori baru
     */
    public function storeCategory(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', new \App\Rules\ContainsLetters(), 'max:100', 'unique:animal_categories,name'],
            'description' => ['nullable', 'string', new \App\Rules\ContainsLetters(), 'max:500'],
        ], [
            'name.required' => 'Nama kategori satwa wajib diisi.',
            'name.max' => 'Nama kategori satwa maksimal 100 karakter.',
            'name.unique' => 'Nama kategori satwa tersebut sudah terdaftar.',
            'description.max' => 'Deskripsi kategori maksimal 500 karakter.',
        ]);

        $category = AnimalCategory::create([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
            'description' => $validated['description'] ?? null,
            'is_active' => true,
        ]);

        ActivityLog::record(
            'animal_category_created',
            "Menambahkan kategori satwa baru: {$category->name}",
            $category
        );

        return redirect()
            ->route($this->categoriesRoute())
            ->with('success', "Kategori '{$category->name}' berhasil ditambahkan!");
    }

    /**
     * Memperbarui kategori
     */
    public function updateCategory(Request $request, AnimalCategory $category)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', new \App\Rules\ContainsLetters(), 'max:100'],
            'description' => ['nullable', 'string', new \App\Rules\ContainsLetters(), 'max:500'],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'name.required' => 'Nama kategori satwa wajib diisi.',
            'name.max' => 'Nama kategori satwa maksimal 100 karakter.',
            'description.max' => 'Deskripsi kategori maksimal 500 karakter.',
        ]);

        $newIsActive = $request->boolean('is_active', true);

        if (!$this->hasFormChanges([
            [$category->name, $validated['name']],
            [$category->description, $validated['description'] ?? null],
            [$category->is_active, $newIsActive, 'bool'],
        ])) {
            return $this->noChangesRedirect($this->categoriesRoute());
        }

        $category->update([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
            'description' => $validated['description'] ?? null,
            'is_active' => $newIsActive,
        ]);

        ActivityLog::record(
            'animal_category_updated',
            "Memperbarui kategori satwa: {$category->name}",
            $category
        );

        return redirect()
            ->route($this->categoriesRoute())
            ->with('success', "Kategori '{$category->name}' berhasil diperbarui!");
    }

    /**
     * Menghapus kategori (cegah jika masih digunakan)
     */
    public function destroyCategory(AnimalCategory $category)
    {
        if ($category->animalTypes()->exists()) {
            return redirect()
                ->route($this->categoriesRoute())
                ->with('error', "Kategori '{$category->name}' masih memiliki jenis satwa di dalamnya. Hapus atau pindahkan jenis satwa terlebih dahulu.");
        }

        $name = $category->name;
        $category->delete();

        ActivityLog::record(
            'animal_category_deleted',
            "Menghapus kategori satwa: {$name}"
        );

        return redirect()
            ->route($this->categoriesRoute())
            ->with('success', "Kategori '{$name}' telah dihapus.");
    }

    /**
     * Menambah jenis hewan baru di bawah kategori
     */
    public function storeType(Request $request)
    {
        $validated = $request->validate([
            'animal_category_id' => ['required', 'exists:animal_categories,id'],
            'name' => ['required', 'string', new \App\Rules\ContainsLetters(), 'max:100'],
            'description' => ['nullable', 'string', new \App\Rules\ContainsLetters(), 'max:500'],
        ], [
            'animal_category_id.required' => 'Silakan pilih kategori satwa terlebih dahulu.',
            'animal_category_id.exists' => 'Kategori satwa yang dipilih tidak valid.',
            'name.required' => 'Nama jenis satwa wajib diisi.',
            'name.max' => 'Nama jenis satwa maksimal 100 karakter.',
            'description.max' => 'Deskripsi jenis satwa maksimal 500 karakter.',
        ]);

        $exists = AnimalType::where('animal_category_id', $validated['animal_category_id'])
            ->whereRaw('LOWER(name) = ?', [strtolower(trim($validated['name']))])
            ->exists();

        if ($exists) {
            return redirect()
                ->route($this->categoriesRoute())
                ->with('error', "Jenis satwa '{$validated['name']}' sudah ada pada kategori tersebut.");
        }

        $type = AnimalType::create([
            'animal_category_id' => $validated['animal_category_id'],
            'name' => trim($validated['name']),
            'slug' => Str::slug($validated['name']) . '-' . rand(10, 99),
            'description' => $validated['description'] ?? null,
            'is_active' => true,
        ]);

        ActivityLog::record(
            'animal_type_created',
            "Menambahkan jenis satwa baru '{$type->name}' di bawah {$type->animalCategory->name}",
            $type
        );

        return redirect()
            ->route($this->categoriesRoute())
            ->with('success', "Jenis satwa '{$type->name}' berhasil ditambahkan!");
    }

    /**
     * Memperbarui jenis satwa
     */
    public function updateType(Request $request, AnimalType $type)
    {
        $validated = $request->validate([
            'animal_category_id' => ['required', 'exists:animal_categories,id'],
            'name' => ['required', 'string', new \App\Rules\ContainsLetters(), 'max:100'],
            'description' => ['nullable', 'string', new \App\Rules\ContainsLetters(), 'max:500'],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'animal_category_id.required' => 'Silakan pilih kategori satwa terlebih dahulu.',
            'animal_category_id.exists' => 'Kategori satwa yang dipilih tidak valid.',
            'name.required' => 'Nama jenis satwa wajib diisi.',
            'name.max' => 'Nama jenis satwa maksimal 100 karakter.',
            'description.max' => 'Deskripsi jenis satwa maksimal 500 karakter.',
        ]);

        $newIsActive = $request->boolean('is_active', true);

        if (!$this->hasFormChanges([
            [$type->animal_category_id, $validated['animal_category_id']],
            [$type->name, trim($validated['name'])],
            [$type->description, $validated['description'] ?? null],
            [$type->is_active, $newIsActive, 'bool'],
        ])) {
            return $this->noChangesRedirect($this->categoriesRoute());
        }

        $type->update([
            'animal_category_id' => $validated['animal_category_id'],
            'name' => trim($validated['name']),
            'slug' => Str::slug($validated['name']) . '-' . $type->id,
            'description' => $validated['description'] ?? null,
            'is_active' => $newIsActive,
        ]);

        ActivityLog::record(
            'animal_type_updated',
            "Memperbarui jenis satwa: {$type->name}",
            $type
        );

        return redirect()
            ->route($this->categoriesRoute())
            ->with('success', "Jenis satwa '{$type->name}' berhasil diperbarui!");
    }

    /**
     * Menghapus jenis hewan (cegah jika masih digunakan oleh data hewan)
     */
    public function destroyType(AnimalType $type)
    {
        if ($type->animals()->exists()) {
            return redirect()
                ->route($this->categoriesRoute())
                ->with('error', "Jenis satwa '{$type->name}' masih digunakan oleh data hewan. Nonaktifkan saja jika tidak ingin ditampilkan lagi.");
        }

        $name = $type->name;
        $type->delete();

        ActivityLog::record(
            'animal_type_deleted',
            "Menghapus jenis satwa: {$name}"
        );

        return redirect()
            ->route($this->categoriesRoute())
            ->with('success', "Jenis satwa '{$name}' telah dihapus.");
    }
}
