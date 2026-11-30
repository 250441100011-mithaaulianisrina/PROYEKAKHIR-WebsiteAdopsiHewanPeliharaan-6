<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ArticleController extends Controller
{
    /**
     * Halaman Publik: Daftar Artikel & Edukasi Satwa
     */
    public function publicIndex(Request $request)
    {
        $category = $request->query('kategori', 'all');
        $search = $request->query('q');

        $query = Article::with('author')->published();

        if ($category !== 'all' && !empty($category)) {
            $query->where('category', $category);
        }

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('excerpt', 'like', "%{$search}%")
                    ->orWhere('content', 'like', "%{$search}%");
            });
        }

        $articles = $query->latest('published_at')->paginate(9)->withQueryString();
        $categories = ['Kesehatan', 'Nutrisi', 'Perawatan', 'Pelatihan', 'Edukasi'];

        return view('articles.index', compact('articles', 'category', 'search', 'categories'));
    }

    /**
     * Halaman Publik: Detail Artikel (dengan pencegahan duplikasi view per sesi)
     */
    public function publicShow($slug)
    {
        $article = Article::with('author')->published()->where('slug', $slug)->firstOrFail();

        $viewedArticles = session()->get('viewed_articles', []);
        if (!in_array($article->id, $viewedArticles)) {
            $article->increment('views_count');
            $viewedArticles[] = $article->id;
            session()->put('viewed_articles', $viewedArticles);
        }

        $relatedArticles = Article::published()
            ->where('id', '!=', $article->id)
            ->where('category', $article->category)
            ->latest('published_at')
            ->limit(3)
            ->get();

        return view('articles.show', compact('article', 'relatedArticles'));
    }

    /**
     * Super Admin: Manajemen Data Artikel
     */
    public function adminIndex(Request $request)
    {
        $category = $request->query('category', 'all');
        $search = $request->query('q');

        $query = Article::with('author');

        if ($category !== 'all' && !empty($category)) {
            $query->where('category', $category);
        }

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('excerpt', 'like', "%{$search}%");
            });
        }

        $articles = $query->latest()->paginate(12)->withQueryString();

        $counts = [
            'all' => Article::count(),
            'published' => Article::published()->count(),
            'total_views' => Article::sum('views_count'),
        ];

        $categories = collect(['Kesehatan', 'Nutrisi', 'Perawatan', 'Pelatihan', 'Edukasi'])
            ->merge(Article::distinct()->pluck('category')->filter()->map(fn ($c) => ucfirst(trim($c))))
            ->unique()
            ->values()
            ->all();

        return view('super-admin.articles.index', compact('articles', 'counts', 'categories', 'category', 'search'));
    }

    /**
     * Menyimpan artikel baru (langsung diterbitkan)
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', new \App\Rules\ContainsLetters(), 'max:255'],
            'slug' => ['nullable', 'string', new \App\Rules\ContainsLetters(), 'max:255', 'unique:articles,slug'],
            'category' => ['required', 'string', new \App\Rules\ContainsLetters(), 'max:100'],
            'excerpt' => ['required', 'string', new \App\Rules\ContainsLetters(), 'max:500'],
            'content' => ['required', 'string', new \App\Rules\ContainsLetters()],
            'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'published_at' => ['nullable', 'date'],
            'scheduled_at' => ['nullable', 'date'],
        ], $this->articleValidationMessages());

        $thumbPath = null;
        if ($request->hasFile('thumbnail')) {
            $thumbPath = $request->file('thumbnail')->store('articles', 'public');
        }

        $slug = !empty($validated['slug'])
            ? Str::slug($validated['slug'])
            : Str::slug($validated['title']) . '-' . rand(100, 999);

        $article = Article::create([
            'author_id' => auth()->id(),
            'title' => $validated['title'],
            'slug' => $slug,
            'category' => $validated['category'],
            'excerpt' => $validated['excerpt'],
            'content' => $validated['content'],
            'thumbnail_path' => $thumbPath,
            'status' => 'published',
            'is_published' => true,
            'published_at' => $validated['published_at'] ?? now(),
            'scheduled_at' => $validated['scheduled_at'] ?? null,
        ]);

        ActivityLog::record(
            'article_created',
            "Membuat dan menerbitkan artikel edukasi: '{$article->title}'",
            $article
        );

        return redirect()
            ->route('super-admin.articles.index')
            ->with('success', "Artikel '{$article->title}' berhasil diterbitkan!");
    }

    /**
     * Memperbarui artikel yang sudah ada
     */
    public function update(Request $request, Article $article)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', new \App\Rules\ContainsLetters(), 'max:255'],
            'slug' => ['nullable', 'string', new \App\Rules\ContainsLetters(), 'max:255', Rule::unique('articles', 'slug')->ignore($article->id)],
            'category' => ['required', 'string', new \App\Rules\ContainsLetters(), 'max:100'],
            'excerpt' => ['required', 'string', new \App\Rules\ContainsLetters(), 'max:500'],
            'content' => ['required', 'string', new \App\Rules\ContainsLetters()],
            'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'published_at' => ['nullable', 'date'],
            'scheduled_at' => ['nullable', 'date'],
        ], $this->articleValidationMessages());

        $newSlug = !empty($validated['slug']) ? Str::slug($validated['slug']) : $article->slug;
        $newPublishedAt = \array_key_exists('published_at', $validated)
            ? ($validated['published_at'] ?? $article->published_at)
            : $article->published_at;
        $newScheduledAt = \array_key_exists('scheduled_at', $validated)
            ? $validated['scheduled_at']
            : $article->scheduled_at;

        if (!$this->hasFormChanges([
            [$article->title, $validated['title']],
            [$article->slug, $newSlug],
            [$article->category, $validated['category']],
            [$article->excerpt, $validated['excerpt']],
            [$article->content, $validated['content']],
            [$article->published_at, $newPublishedAt, 'datetime'],
            [$article->scheduled_at, $newScheduledAt, 'datetime'],
        ], $request, ['thumbnail'])) {
            return $this->noChangesRedirect('super-admin.articles.index');
        }

        $thumbPath = $article->thumbnail_path;
        if ($request->hasFile('thumbnail')) {
            if ($article->thumbnail_path && Storage::disk('public')->exists($article->thumbnail_path)) {
                Storage::disk('public')->delete($article->thumbnail_path);
            }
            $thumbPath = $request->file('thumbnail')->store('articles', 'public');
        }

        $article->update([
            'title' => $validated['title'],
            'slug' => !empty($validated['slug']) ? Str::slug($validated['slug']) : $article->slug,
            'category' => $validated['category'],
            'excerpt' => $validated['excerpt'],
            'content' => $validated['content'],
            'thumbnail_path' => $thumbPath,
            'status' => 'published',
            'is_published' => true,
            'published_at' => $newPublishedAt ?? now(),
            'scheduled_at' => $newScheduledAt,
        ]);

        ActivityLog::record(
            'article_updated',
            "Memperbarui artikel: '{$article->title}'",
            $article
        );

        return redirect()
            ->route('super-admin.articles.index')
            ->with('success', "Artikel '{$article->title}' berhasil diperbarui!");
    }

    /**
     * Menghapus artikel
     */
    public function destroy(Article $article)
    {
        $title = $article->title;

        if ($article->thumbnail_path && Storage::disk('public')->exists($article->thumbnail_path)) {
            Storage::disk('public')->delete($article->thumbnail_path);
        }

        $article->delete();

        ActivityLog::record(
            'article_deleted',
            "Menghapus artikel: '{$title}'"
        );

        return redirect()
            ->route('super-admin.articles.index')
            ->with('success', "Artikel '{$title}' telah dihapus.");
    }

    /**
     * Pesan validasi khusus berbahasa Indonesia untuk form artikel edukasi.
     */
    private function articleValidationMessages(): array
    {
        return [
            'title.required' => 'Judul artikel wajib diisi.',
            'title.max' => 'Judul artikel maksimal 255 karakter.',
            'slug.unique' => 'Slug artikel tersebut sudah digunakan oleh artikel lain.',
            'category.required' => 'Silakan pilih atau isi kategori artikel terlebih dahulu.',
            'category.max' => 'Kategori artikel maksimal 100 karakter.',
            'excerpt.required' => 'Ringkasan singkat artikel wajib diisi.',
            'excerpt.max' => 'Ringkasan artikel maksimal 500 karakter.',
            'content.required' => 'Isi konten artikel wajib diisi.',
            'thumbnail.image' => 'Gambar sampul harus berupa file gambar.',
            'thumbnail.mimes' => 'Format gambar sampul yang didukung: JPG, JPEG, PNG, atau WebP.',
            'thumbnail.max' => 'Ukuran gambar sampul maksimal 2 MB.',
            'published_at.date' => 'Format tanggal publikasi tidak valid.',
            'scheduled_at.date' => 'Format tanggal jadwal publikasi tidak valid.',
        ];
    }
}
