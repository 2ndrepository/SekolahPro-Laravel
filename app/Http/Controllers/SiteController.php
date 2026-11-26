<?php

namespace App\Http\Controllers;

use App\Models\Achievement;
use App\Models\AcademicYear;
use App\Models\Alumnus;
use App\Models\Applicant;
use App\Models\Book;
use App\Models\BookCategory;
use App\Models\Download;
use App\Models\Event;
use App\Models\Extracurricular;
use App\Models\Facility;
use App\Models\Gallery;
use App\Models\Major;
use App\Models\Page;
use App\Models\Post;
use App\Models\PostCategory;
use App\Models\PpdbBatch;
use App\Models\SeoRedirect;
use App\Models\Slider;
use App\Models\Student;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

/** Website publik sekolah. */
class SiteController extends Controller
{
    public function home()
    {
        $batch = PpdbBatch::openBatch() ?? PpdbBatch::where('is_active', true)->where('start_date', '>', today())->orderBy('start_date')->first();
        $stats = [
            ['Siswa Aktif', Student::where('status', 'active')->count(), 'graduation-cap'],
            ['Guru & Staf', Teacher::where('is_active', true)->where('show_on_site', true)->count(), 'briefcase-business'],
            ['Alumni', Alumnus::count(), 'award'],
            ['Prestasi', Achievement::where('is_published', true)->count(), 'trophy'],
        ];

        return view('site.home', [
            'sliders' => Slider::where('is_active', true)->orderBy('sort_order')->get(),
            'batch' => $batch, 'stats' => $stats,
            'majors' => Major::where('is_active', true)->orderBy('name')->get(),
            'news' => Post::published()->where('type', '!=', 'pengumuman')->with('category')->orderByDesc('is_featured')->latest('published_at')->limit(4)->get(),
            'announcements' => Post::published()->where('type', 'pengumuman')->latest('published_at')->limit(5)->get(),
            'events' => Event::where('is_public', true)->whereDate('start_date', '>=', today())->orderBy('start_date')->limit(4)->get(),
            'facilities' => Facility::where('is_active', true)->orderBy('sort_order')->limit(6)->get(),
            'achievements' => Achievement::where('is_published', true)->orderByDesc('year')->limit(4)->get(),
            'galleries' => Gallery::where('is_published', true)->withCount('photos')->latest('event_date')->limit(6)->get(),
            'testimonials' => Alumnus::where('is_published', true)->whereNotNull('testimonial')->inRandomOrder()->limit(3)->get(),
            'headmaster' => Teacher::where('position', 'Kepala Sekolah')->first(),
        ]);
    }

    public function page(string $slug)
    {
        $page = Page::where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('site.page', ['page' => $page, 'others' => Page::where('is_published', true)->where('show_in_menu', true)->orderBy('sort_order')->get()]);
    }

    public function newsIndex(Request $request)
    {
        $q = trim((string) $request->query('q'));
        $posts = Post::published()->with('category')
            ->when($request->filled('jenis') && isset(Post::TYPES[$request->query('jenis')]), fn ($w) => $w->where('type', $request->query('jenis')))
            ->when($request->filled('kategori'), fn ($w) => $w->whereHas('category', fn ($c) => $c->where('slug', $request->query('kategori'))))
            ->when($q !== '', fn ($w) => $w->where(fn ($x) => $x->where('title', 'like', "%{$q}%")->orWhere('excerpt', 'like', "%{$q}%")->orWhere('content', 'like', "%{$q}%")))
            ->latest('published_at')->paginate(9)->withQueryString();

        return view('site.news-index', ['posts' => $posts, 'categories' => PostCategory::withCount(['posts' => fn ($p) => $p->published()])->get(), 'q' => $q,
            'popular' => Post::published()->orderByDesc('views')->limit(5)->get()]);
    }

    public function newsShow(string $slug)
    {
        $post = Post::published()->with(['category', 'author'])->where('slug', $slug)->firstOrFail();
        $key = 'viewed_post_'.$post->id;
        if (! session()->has($key)) {
            $post->increment('views');
            session()->put($key, true);
        }

        return view('site.news-show', ['post' => $post, 'related' => Post::published()->where('id', '!=', $post->id)->when($post->category_id, fn ($q) => $q->where('category_id', $post->category_id))->latest('published_at')->limit(3)->get()]);
    }

    public function agenda(Request $request)
    {
        $month = rescue(fn () => Carbon::createFromFormat('Y-m', (string) $request->query('bulan', now()->format('Y-m')))->startOfMonth(), now()->startOfMonth(), false);
        $first = $month->copy();
        $last = $month->copy()->endOfMonth();
        $events = Event::where('is_public', true)->whereDate('start_date', '<=', $last)
            ->where(fn ($q) => $q->whereDate('start_date', '>=', $first)->orWhereDate('end_date', '>=', $first))->orderBy('start_date')->get();

        // Sisipkan jadwal PPDB sebagai agenda otomatis
        foreach (PpdbBatch::where('is_active', true)->get() as $b) {
            foreach ([['Pendaftaran PPDB '.$b->name, $b->start_date, $b->end_date], ['Pengumuman Hasil PPDB '.$b->name, $b->announcement_date, null], ['Daftar Ulang PPDB '.$b->name, $b->reregistration_start, $b->reregistration_end]] as [$t, $s, $e]) {
                if ($s && $s->lte($last) && ($e ?? $s)->gte($first)) {
                    $events->push(new Event(['title' => $t, 'category' => 'ppdb', 'start_date' => $s, 'end_date' => $e, 'is_public' => true, 'description' => 'Jadwal resmi PPDB.']));
                }
            }
        }

        $gridStart = $first->copy()->startOfWeek(Carbon::MONDAY);
        $gridEnd = $last->copy()->endOfWeek(Carbon::SUNDAY);
        $days = [];
        for ($d = $gridStart->copy(); $d->lte($gridEnd); $d->addDay()) {
            $day = $d->copy();
            $days[] = ['date' => $day, 'in_month' => $day->month === $month->month, 'events' => $events->filter(fn ($e) => $day->betweenIncluded($e->start_date, $e->end_date ?? $e->start_date))->values()];
        }

        return view('site.agenda', [
            'month' => $month, 'days' => $days, 'prev' => $month->copy()->subMonth()->format('Y-m'), 'next' => $month->copy()->addMonth()->format('Y-m'),
            'upcoming' => Event::where('is_public', true)->whereDate('start_date', '>=', today())->orderBy('start_date')->limit(8)->get(),
        ]);
    }

    public function galleryIndex()
    {
        return view('site.gallery-index', ['galleries' => Gallery::where('is_published', true)->withCount('photos')->latest('event_date')->paginate(12)]);
    }

    public function galleryShow(int $id)
    {
        $g = Gallery::where('is_published', true)->with('photos')->findOrFail($id);

        return view('site.gallery-show', ['gallery' => $g]);
    }

    public function teachers(Request $request)
    {
        $q = trim((string) $request->query('q'));
        $teachers = Teacher::where('is_active', true)->where('show_on_site', true)
            ->when($q !== '', fn ($w) => $w->where(fn ($x) => $x->where('name', 'like', "%{$q}%")->orWhere('subject', 'like', "%{$q}%")))
            ->orderByRaw("FIELD(position, 'Kepala Sekolah', 'Wakil Kepala Sekolah') DESC")->orderBy('name')->get();

        return view('site.teachers', ['teachers' => $teachers, 'q' => $q]);
    }

    public function facilities()
    {
        return view('site.facilities', ['facilities' => Facility::where('is_active', true)->orderBy('sort_order')->get()]);
    }

    public function extracurriculars()
    {
        return view('site.extracurriculars', ['items' => Extracurricular::where('is_active', true)->orderBy('category')->orderBy('sort_order')->get()->groupBy('category')]);
    }

    public function achievements(Request $request)
    {
        $items = Achievement::where('is_published', true)->when($request->filled('tingkat'), fn ($q) => $q->where('level', $request->query('tingkat')))
            ->orderByDesc('year')->latest('id')->paginate(12)->withQueryString();

        return view('site.achievements', ['items' => $items]);
    }

    public function alumni(Request $request)
    {
        $items = Alumnus::with('major')->where('is_published', true)
            ->when($request->filled('angkatan'), fn ($q) => $q->where('graduation_year', $request->query('angkatan')))
            ->orderByDesc('graduation_year')->orderBy('name')->paginate(12)->withQueryString();

        return view('site.alumni', ['items' => $items, 'years' => Alumnus::where('is_published', true)->distinct()->orderByDesc('graduation_year')->pluck('graduation_year')]);
    }

    public function library(Request $request)
    {
        $q = trim((string) $request->query('q'));
        $books = Book::with('category')->where('is_active', true)
            ->when($q !== '', fn ($w) => $w->where(fn ($x) => $x->where('title', 'like', "%{$q}%")->orWhere('author', 'like', "%{$q}%")->orWhere('isbn', 'like', "%{$q}%")->orWhere('publisher', 'like', "%{$q}%")))
            ->when($request->filled('kategori'), fn ($w) => $w->where('category_id', $request->query('kategori')))
            ->when($request->query('tersedia') === '1', fn ($w) => $w->where('available', '>', 0))
            ->orderBy('title')->paginate(12)->withQueryString();

        return view('site.library', ['books' => $books, 'categories' => BookCategory::orderBy('name')->get(), 'q' => $q,
            'totals' => ['titles' => Book::where('is_active', true)->count(), 'copies' => (int) Book::where('is_active', true)->sum('stock')]]);
    }

    public function downloads(Request $request)
    {
        $q = trim((string) $request->query('q'));
        $items = Download::where('is_public', true)->when($q !== '', fn ($w) => $w->where(fn ($x) => $x->where('title', 'like', "%{$q}%")->orWhere('description', 'like', "%{$q}%")))
            ->when($request->filled('kategori'), fn ($w) => $w->where('category', $request->query('kategori')))->orderBy('category')->latest('id')->get();

        return view('site.downloads', ['groups' => $items->groupBy('category'), 'q' => $q, 'categories' => Download::where('is_public', true)->distinct()->pluck('category')]);
    }

    public function downloadFile(int $id)
    {
        $d = Download::where('is_public', true)->findOrFail($id);
        $path = public_path('uploads/'.$d->file);
        abort_unless(is_file($path), 404);
        $d->increment('downloads_count');

        return response()->download($path, \Illuminate\Support\Str::slug($d->title).'.'.($d->file_ext ?: pathinfo($path, PATHINFO_EXTENSION)));
    }

    public function contact()
    {
        return view('site.contact');
    }

    public function search(Request $request)
    {
        $q = trim((string) $request->query('q'));
        $results = collect();
        if (mb_strlen($q) >= 2) {
            foreach (Post::published()->where(fn ($x) => $x->where('title', 'like', "%{$q}%")->orWhere('excerpt', 'like', "%{$q}%")->orWhere('content', 'like', "%{$q}%"))->latest('published_at')->limit(10)->get() as $p) {
                $results->push(['type' => Post::TYPES[$p->type] ?? 'Berita', 'title' => $p->title, 'text' => $p->excerpt ?: excerpt($p->content), 'url' => $p->url(), 'icon' => 'newspaper']);
            }
            foreach (Page::where('is_published', true)->where(fn ($x) => $x->where('title', 'like', "%{$q}%")->orWhere('content', 'like', "%{$q}%"))->limit(6)->get() as $p) {
                $results->push(['type' => 'Halaman', 'title' => $p->title, 'text' => excerpt($p->content), 'url' => $p->url(), 'icon' => 'file-text']);
            }
            foreach (Event::where('is_public', true)->where('title', 'like', "%{$q}%")->orderByDesc('start_date')->limit(5)->get() as $e) {
                $results->push(['type' => 'Agenda', 'title' => $e->title, 'text' => $e->dateRange().($e->location ? ' · '.$e->location : ''), 'url' => route('agenda.public'), 'icon' => 'calendar-check']);
            }
            foreach (Download::where('is_public', true)->where('title', 'like', "%{$q}%")->limit(5)->get() as $d) {
                $results->push(['type' => 'Unduhan', 'title' => $d->title, 'text' => $d->description ?: $d->category, 'url' => route('downloads.public'), 'icon' => 'file-down']);
            }
            foreach (Book::where('is_active', true)->where(fn ($x) => $x->where('title', 'like', "%{$q}%")->orWhere('author', 'like', "%{$q}%"))->limit(5)->get() as $b) {
                $results->push(['type' => 'Buku', 'title' => $b->title, 'text' => $b->author, 'url' => route('library.public', ['q' => $b->title]), 'icon' => 'library']);
            }
        }

        return view('site.search', ['q' => $q, 'results' => $results]);
    }

    public function sitemap()
    {
        $urls = [['loc' => route('home'), 'pri' => '1.0'], ['loc' => route('news.index'), 'pri' => '0.9'], ['loc' => route('ppdb.info'), 'pri' => '0.9'], ['loc' => route('agenda.public'), 'pri' => '0.6'],
            ['loc' => route('gallery.index'), 'pri' => '0.6'], ['loc' => route('teachers.public'), 'pri' => '0.6'], ['loc' => route('facilities.public'), 'pri' => '0.5'], ['loc' => route('extracurriculars.public'), 'pri' => '0.5'],
            ['loc' => route('achievements.public'), 'pri' => '0.5'], ['loc' => route('alumni.public'), 'pri' => '0.4'], ['loc' => route('library.public'), 'pri' => '0.4'], ['loc' => route('downloads.public'), 'pri' => '0.4'],
            ['loc' => route('complaint.form'), 'pri' => '0.3'], ['loc' => route('contact'), 'pri' => '0.5']];
        foreach (Page::where('is_published', true)->get() as $p) {
            $urls[] = ['loc' => $p->url(), 'pri' => '0.8', 'mod' => $p->updated_at];
        }
        foreach (Post::published()->latest('published_at')->limit(500)->get() as $p) {
            $urls[] = ['loc' => $p->url(), 'pri' => '0.7', 'mod' => $p->updated_at];
        }
        foreach (Gallery::where('is_published', true)->get() as $g) {
            $urls[] = ['loc' => route('gallery.show', $g->id), 'pri' => '0.4', 'mod' => $g->updated_at];
        }

        return response()->view('site.sitemap', ['urls' => $urls])->header('Content-Type', 'application/xml; charset=UTF-8');
    }

    public function robots()
    {
        $txt = "User-agent: *\nAllow: /\nDisallow: /admin\nDisallow: /pendaftar\nDisallow: /masuk\n\nSitemap: ".route('sitemap')."\n";

        return response($txt, 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }

    /** Fallback: pengalihan URL buatan admin (SEO), selain itu 404. */
    public function fallback(Request $request)
    {
        $path = '/'.ltrim($request->path(), '/');
        $r = SeoRedirect::where('is_active', true)->where('from_path', $path)->first();
        if ($r) {
            $r->increment('hits');

            return redirect()->to($r->to_url, $r->status_code);
        }
        abort(404);
    }
}
