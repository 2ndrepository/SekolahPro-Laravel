@php
    $u = auth()->user();
    $pendingApplicants = $u->can('ppdb.verify') ? \App\Models\Applicant::where('status', 'submitted')->count() : 0;
    $pendingPayments = $u->can('payments.verify') ? \App\Models\Payment::where('status', 'pending')->count() : 0;
    $newComplaints = $u->can('complaints.view') ? \App\Models\Complaint::where('status', 'new')->count() : 0;
    $overdueLoans = $u->can('library.view') ? \App\Models\Loan::where('status', 'borrowed')->whereDate('due_date', '<', today())->count() : 0;
    $is = fn (string ...$p) => request()->routeIs(...$p);

    // [label, ikon, url, permission, aktif?, badge]
    $groups = [
        'Utama' => [
            ['Dashboard', 'layout-dashboard', route('dashboard'), null, $is('dashboard')],
            ['Notifikasi', 'bell', route('notifications.index'), null, $is('notifications.*')],
        ],
        'PPDB Online' => [
            ['Data Pendaftar', 'users', route('applicants.index'), 'ppdb.view', $is('applicants.*'), $pendingApplicants ?: null],
            ['Seleksi & Pengumuman', 'clipboard-check', route('selection.index'), 'ppdb.select', $is('selection.*')],
            ['Gelombang', 'calendar-range', route('batches.index'), 'ppdb.settings', $is('batches.*')],
            ['Jalur Pendaftaran', 'route', route('tracks.index'), 'ppdb.settings', $is('tracks.*')],
            ['Kuota Penerimaan', 'gauge', route('quotas.index'), 'ppdb.settings', $is('quotas.*')],
            ['Syarat Dokumen', 'file-check', route('document-types.index'), 'ppdb.settings', $is('document-types.*')],
            ['Panitia PPDB', 'shield-check', route('committees.index'), 'committee.manage', $is('committees.*')],
        ],
        'Keuangan' => [
            ['Pembayaran', 'wallet', route('payments.index'), 'payments.view', $is('payments.*'), $pendingPayments ?: null],
            ['Jenis Pembayaran', 'receipt', route('payment-types.index'), 'payments.manage', $is('payment-types.*')],
            ['Rekening Bank', 'landmark', route('bank-accounts.index'), 'payments.manage', $is('bank-accounts.*')],
        ],
        'Akademik' => [
            ['Tahun Ajaran', 'calendar-days', route('years.index'), 'academic.view', $is('years.*')],
            ['Jurusan', 'book-open', route('majors.index'), 'academic.view', $is('majors.*')],
            ['Data Siswa', 'graduation-cap', route('students.index'), 'students.view', $is('students.*')],
            ['Data Guru & Staf', 'briefcase-business', route('teachers.index'), 'teachers.view', $is('teachers.*')],
            ['Data Kelas', 'school', route('classrooms.index'), 'classes.view', $is('classrooms.*')],
            ['Data Alumni', 'award', route('alumni.index'), 'alumni.view', $is('alumni.*')],
        ],
        'Konten Website' => [
            ['Halaman', 'file-text', route('pages.index'), 'pages.manage', $is('pages.*')],
            ['Berita & Pengumuman', 'newspaper', route('posts.index'), 'posts.manage', $is('posts.*', 'post-categories.*')],
            ['Slider Beranda', 'images', route('sliders.index'), 'media.manage', $is('sliders.*')],
            ['Galeri Foto', 'image', route('galleries.index'), 'media.manage', $is('galleries.*')],
            ['Fasilitas', 'building-2', route('facilities.index'), 'media.manage', $is('facilities.*')],
            ['Ekstrakurikuler', 'trophy', route('extracurriculars.index'), 'media.manage', $is('extracurriculars.*')],
            ['Prestasi', 'medal', route('achievements.index'), 'media.manage', $is('achievements.*')],
            ['SEO', 'search-check', route('seo.index'), 'seo.manage', $is('seo.*', 'redirects.*')],
        ],
        'Layanan Sekolah' => [
            ['Agenda Sekolah', 'calendar-check', route('events.index'), 'events.manage', $is('events.*')],
            ['Pengaduan', 'message-square-warning', route('complaints.index'), 'complaints.view', $is('complaints.*'), $newComplaints ?: null],
            ['Pusat Unduhan', 'file-down', route('downloads.index'), 'downloads.manage', $is('downloads.*')],
            ['E-Arsip', 'archive', route('archives.index'), 'archives.view', $is('archives.*', 'archive-categories.*')],
            ['Cetak Dokumen', 'printer', route('documents.index'), 'documents.issue', $is('documents.*')],
        ],
        'Perpustakaan' => [
            ['Koleksi Buku', 'library', route('books.index'), 'library.view', $is('books.*', 'book-categories.*')],
            ['Peminjaman', 'repeat', route('loans.index'), 'library.view', $is('loans.*'), $overdueLoans ?: null],
        ],
        'Analisis' => [
            ['Laporan', 'chart-column', route('reports.index'), 'reports.view', $is('reports.*')],
        ],
        'Administrasi' => [
            ['Kirim Pengumuman', 'megaphone', route('notifications.broadcast'), 'notifications.broadcast', $is('notifications.broadcast*')],
            ['Pengguna & Role', 'users-round', route('users.index'), 'users.manage', $is('users.*')],
            ['Log Aktivitas', 'history', route('logs.index'), 'logs.view', $is('logs.*')],
            ['Pengaturan Sekolah', 'settings', route('settings'), 'settings.manage', $is('settings*')],
        ],
    ];
@endphp
@foreach ($groups as $heading => $links)
    @php $visible = collect($links)->filter(fn ($l) => ! $l[3] || $u->can($l[3])); @endphp
    @if ($visible->isNotEmpty())
        <p class="nav-heading">{{ $heading }}</p>
        <div class="space-y-0.5">
            @foreach ($visible as $l)
                <a href="{{ $l[2] }}" class="nav-link {{ $l[4] ? 'active' : '' }}" @click="sidebar = false">
                    <x-icon :name="$l[1]" class="size-[18px] shrink-0 {{ $l[4] ? 'text-emerald-300' : '' }}" />
                    <span class="flex-1 truncate">{{ $l[0] }}</span>
                    @if (! empty($l[5]))<span class="rounded-full bg-amber-500 px-1.5 py-0.5 text-[10px] font-bold text-white">{{ $l[5] }}</span>@endif
                </a>
            @endforeach
        </div>
    @endif
@endforeach
