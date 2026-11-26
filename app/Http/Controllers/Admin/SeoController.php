<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Models\Post;
use App\Models\SeoRedirect;
use App\Models\Setting;
use Illuminate\Http\Request;

/** Pusat SEO: pengaturan global, audit otomatis halaman & berita, sitemap, dan pengalihan URL. */
class SeoController extends Controller
{
    /** Skor 0–100 + daftar saran untuk satu konten. */
    private function audit(string $title, ?string $seoTitle, ?string $desc, ?string $keywords, ?string $content, bool $hasImage): array
    {
        $issues = [];
        $score = 100;
        $t = trim($seoTitle ?: $title);
        $len = mb_strlen($t);
        if (! $seoTitle) { $score -= 5; $issues[] = 'Judul SEO belum diisi (memakai judul konten).'; }
        if ($len < 25) { $score -= 15; $issues[] = "Judul terlalu pendek ({$len} karakter, ideal 40–60)."; }
        elseif ($len > 65) { $score -= 10; $issues[] = "Judul terlalu panjang ({$len} karakter, ideal 40–60)."; }
        $dl = mb_strlen(trim((string) $desc));
        if ($dl === 0) { $score -= 30; $issues[] = 'Deskripsi SEO kosong.'; }
        elseif ($dl < 70) { $score -= 15; $issues[] = "Deskripsi terlalu pendek ({$dl} karakter, ideal 120–160)."; }
        elseif ($dl > 170) { $score -= 8; $issues[] = "Deskripsi terlalu panjang ({$dl} karakter, ideal 120–160)."; }
        if (! trim((string) $keywords)) { $score -= 8; $issues[] = 'Kata kunci belum diisi.'; }
        $words = str_word_count(strip_tags((string) $content));
        if ($words < 150) { $score -= 12; $issues[] = "Isi konten pendek ({$words} kata, disarankan ≥ 150)."; }
        if (! $hasImage) { $score -= 10; $issues[] = 'Belum ada gambar (berpengaruh pada pratinjau media sosial).'; }

        return [max(0, $score), $issues];
    }

    public function index()
    {
        $rows = collect();
        foreach (Page::where('is_published', true)->get() as $p) {
            [$score, $issues] = $this->audit($p->title, $p->seo_title, $p->seo_description, $p->seo_keywords, $p->content, (bool) $p->image);
            $rows->push(['type' => 'Halaman', 'title' => $p->title, 'url' => $p->url(), 'edit' => route('pages.edit', $p->id), 'score' => $score, 'issues' => $issues]);
        }
        foreach (Post::published()->latest('published_at')->limit(60)->get() as $p) {
            [$score, $issues] = $this->audit($p->title, $p->seo_title, $p->seo_description ?: $p->excerpt, $p->seo_keywords, $p->content, (bool) $p->cover);
            $rows->push(['type' => Post::TYPES[$p->type] ?? 'Berita', 'title' => $p->title, 'url' => $p->url(), 'edit' => route('posts.edit', $p->id), 'score' => $score, 'issues' => $issues]);
        }

        return view('seo.index', [
            'rows' => $rows->sortBy('score')->values(), 'avg' => (int) round($rows->avg('score') ?? 0),
            'redirects' => SeoRedirect::count(), 'canManage' => auth()->user()->can('seo.manage'),
        ]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'seo_title' => ['required', 'string', 'max:160'],
            'seo_description' => ['required', 'string', 'max:300'],
            'seo_keywords' => ['nullable', 'string', 'max:300'],
            'google_verification' => ['nullable', 'string', 'max:120', 'regex:/^[A-Za-z0-9_\-]*$/'],
            'analytics_id' => ['nullable', 'string', 'max:30', 'regex:/^[A-Za-z0-9\-]*$/'],
            'seo_og_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], ['google_verification.regex' => 'Hanya huruf, angka, strip, dan garis bawah.', 'analytics_id.regex' => 'Format ID tidak valid (contoh G-XXXXXXXXXX).'],
            ['seo_title' => 'judul SEO', 'seo_description' => 'deskripsi SEO', 'analytics_id' => 'ID Google Analytics']);

        unset($data['seo_og_image']);
        foreach ($data as $k => $v) {
            Setting::put($k, $v);
        }
        if ($request->hasFile('seo_og_image')) {
            delete_upload(setting('seo_og_image'));
            Setting::put('seo_og_image', upload_image($request->file('seo_og_image'), 'branding'));
        }
        activity('update', 'Mengubah pengaturan SEO');

        return back()->with('success', 'Pengaturan SEO disimpan.');
    }
}
