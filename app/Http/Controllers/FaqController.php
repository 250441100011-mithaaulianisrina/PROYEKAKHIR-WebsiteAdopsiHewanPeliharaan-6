<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Faq;
use Illuminate\Http\Request;

class FaqController extends Controller
{
    /**
     * Halaman Publik: Tanya Jawab Sering Ditanyakan (FAQ)
     */
    public function publicIndex()
    {
        $faqs = Faq::where('is_active', true)
            ->orderBy('sort_order')
            ->get()
            ->groupBy('category');

        return view('faqs.index', compact('faqs'));
    }

    /**
     * Super Admin: Manajemen FAQ
     */
    public function adminIndex(Request $request)
    {
        $search = $request->query('q');
        $category = $request->query('category', 'all');
        $status = $request->query('status', 'all');

        $query = Faq::query();

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('question', 'like', "%{$search}%")
                    ->orWhere('answer', 'like', "%{$search}%");
            });
        }

        if ($category !== 'all' && !empty($category)) {
            $query->where('category', $category);
        }

        if ($status === 'active') {
            $query->where('is_active', true);
        } elseif ($status === 'inactive') {
            $query->where('is_active', false);
        }

        $faqs = $query
            ->orderByRaw('CASE WHEN category REGEXP "^[0-9]+" THEN 0 ELSE 1 END, CAST(category AS UNSIGNED) ASC')
            ->orderBy('category')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->paginate(20)
            ->withQueryString();
        $categories = Faq::distinct()->pluck('category')->filter()->sort(SORT_NATURAL | SORT_FLAG_CASE)->values();

        $counts = [
            'all' => Faq::count(),
            'active' => Faq::where('is_active', true)->count(),
            'inactive' => Faq::where('is_active', false)->count(),
        ];

        return view('super-admin.faqs.index', compact('faqs', 'categories', 'counts', 'search', 'category', 'status'));
    }

    /**
     * Menyimpan FAQ baru
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'question' => ['required', 'string', new \App\Rules\ContainsLetters(), 'max:500'],
            'answer' => ['required', 'string', new \App\Rules\ContainsLetters()],
            'category' => ['required', 'string', new \App\Rules\ContainsLetters(), 'max:100'],
            'sort_order' => ['nullable', 'integer'],
            'is_active' => ['nullable', 'boolean'],
        ], $this->faqValidationMessages());

        $faq = Faq::create([
            'question' => $validated['question'],
            'answer' => $validated['answer'],
            'category' => $validated['category'],
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_active' => $request->boolean('is_active', true),
        ]);

        ActivityLog::record(
            'faq_created',
            "Menambahkan FAQ baru: '{$faq->question}'",
            $faq
        );

        return redirect()
            ->route('super-admin.faqs.index')
            ->with('success', 'Pertanyaan FAQ baru berhasil disimpan!');
    }

    /**
     * Memperbarui FAQ
     */
    public function update(Request $request, Faq $faq)
    {
        $validated = $request->validate([
            'question' => ['required', 'string', new \App\Rules\ContainsLetters(), 'max:500'],
            'answer' => ['required', 'string', new \App\Rules\ContainsLetters()],
            'category' => ['required', 'string', new \App\Rules\ContainsLetters(), 'max:100'],
            'sort_order' => ['nullable', 'integer'],
            'is_active' => ['nullable', 'boolean'],
        ], $this->faqValidationMessages());

        $newSortOrder = $validated['sort_order'] ?? 0;
        $newIsActive = $request->boolean('is_active', true);

        if (!$this->hasFormChanges([
            [$faq->question, $validated['question']],
            [$faq->answer, $validated['answer']],
            [$faq->category, $validated['category']],
            [$faq->sort_order, $newSortOrder],
            [$faq->is_active, $newIsActive, 'bool'],
        ])) {
            return $this->noChangesRedirect('super-admin.faqs.index');
        }

        $faq->update([
            'question' => $validated['question'],
            'answer' => $validated['answer'],
            'category' => $validated['category'],
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_active' => $request->boolean('is_active', true),
        ]);

        ActivityLog::record(
            'faq_updated',
            "Memperbarui FAQ #{$faq->id}: '{$faq->question}'",
            $faq
        );

        return redirect()
            ->route('super-admin.faqs.index')
            ->with('success', 'FAQ berhasil diperbarui!');
    }

    /**
     * Mengaktifkan atau menonaktifkan FAQ
     */
    public function toggleActive(Faq $faq)
    {
        $faq->is_active = !$faq->is_active;
        $faq->save();

        $label = $faq->is_active ? 'diaktifkan' : 'dinonaktifkan';

        ActivityLog::record(
            'faq_toggled',
            "FAQ #{$faq->id} {$label}",
            $faq
        );

        return back()->with('success', "FAQ berhasil {$label}.");
    }

    /**
     * Menghapus FAQ
     */
    public function destroy(Faq $faq)
    {
        $question = $faq->question;
        $faq->delete();

        ActivityLog::record('faq_deleted', "Menghapus FAQ: '{$question}'");

        return redirect()
            ->route('super-admin.faqs.index')
            ->with('success', 'Pertanyaan FAQ telah dihapus.');
    }

    /**
     * Pesan validasi khusus berbahasa Indonesia untuk form FAQ.
     */
    private function faqValidationMessages(): array
    {
        return [
            'question.required' => 'Pertanyaan FAQ wajib diisi.',
            'question.max' => 'Pertanyaan FAQ maksimal 500 karakter.',
            'answer.required' => 'Jawaban FAQ wajib diisi.',
            'category.required' => 'Silakan pilih atau isi kategori FAQ terlebih dahulu.',
            'category.max' => 'Kategori FAQ maksimal 100 karakter.',
            'sort_order.integer' => 'Urutan tampilan harus berupa angka bulat.',
        ];
    }
}
