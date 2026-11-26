<?php

/*
|--------------------------------------------------------------------------
| Role & Hak Akses (Permission)
|--------------------------------------------------------------------------
| Seluruh hak akses aplikasi dipusatkan di file ini. Tambah / ubah hak akses
| setiap role pada bagian 'matrix'. Tanda '*' = semua hak akses.
| Setiap permission otomatis terdaftar sebagai Gate (lihat AppServiceProvider).
*/

return [

    'roles' => [
        'admin' => [
            'label' => 'Administrator',
            'color' => 'rose',
            'desc' => 'Pengelola sistem. Akses penuh ke seluruh modul, pengguna, pengaturan, dan log aktivitas.',
        ],
        'kepsek' => [
            'label' => 'Kepala Sekolah',
            'color' => 'violet',
            'desc' => 'Pimpinan sekolah. Memantau seluruh data & laporan, mengumumkan hasil PPDB, mengirim pengumuman.',
        ],
        'ketua_ppdb' => [
            'label' => 'Ketua Panitia PPDB',
            'color' => 'indigo',
            'desc' => 'Mengatur gelombang, jalur, kuota, syarat dokumen, seleksi, pengumuman, daftar ulang, dan kepanitiaan.',
        ],
        'panitia' => [
            'label' => 'Panitia / Verifikator PPDB',
            'color' => 'sky',
            'desc' => 'Memeriksa berkas pendaftar, memberi catatan perbaikan, dan memverifikasi pendaftaran.',
        ],
        'bendahara' => [
            'label' => 'Bendahara',
            'color' => 'amber',
            'desc' => 'Mengelola tagihan, memverifikasi bukti bayar, mencatat pembayaran tunai, dan laporan keuangan.',
        ],
        'operator' => [
            'label' => 'Operator Sekolah (TU)',
            'color' => 'teal',
            'desc' => 'Tata usaha: data siswa, guru, kelas, alumni, tahun ajaran, e-arsip, dan cetak dokumen resmi.',
        ],
        'humas' => [
            'label' => 'Humas & Konten Web',
            'color' => 'pink',
            'desc' => 'Mengelola website: halaman, berita, galeri, SEO, agenda, pusat unduhan, dan menanggapi pengaduan.',
        ],
        'pustakawan' => [
            'label' => 'Pustakawan',
            'color' => 'orange',
            'desc' => 'Mengelola koleksi buku, peminjaman, pengembalian, perpanjangan, dan denda perpustakaan.',
        ],
        'pendaftar' => [
            'label' => 'Calon Peserta Didik',
            'color' => 'emerald',
            'desc' => 'Pendaftar PPDB. Hanya dapat mengakses portal pendaftar miliknya sendiri.',
        ],
    ],

    'permissions' => [
        // PPDB
        'ppdb.view' => 'Melihat data pendaftar PPDB',
        'ppdb.verify' => 'Memverifikasi berkas pendaftar',
        'ppdb.select' => 'Menjalankan seleksi & menetapkan penerimaan',
        'ppdb.announce' => 'Mengumumkan hasil seleksi',
        'ppdb.enroll' => 'Memproses daftar ulang menjadi siswa',
        'ppdb.settings' => 'Mengatur gelombang, jalur, kuota, syarat dokumen',
        'committee.manage' => 'Mengelola kepanitiaan PPDB',
        // Keuangan
        'payments.view' => 'Melihat pembayaran',
        'payments.verify' => 'Memverifikasi / menolak bukti bayar',
        'payments.manage' => 'Membuat tagihan, mencatat pembayaran, jenis & rekening',
        // Akademik
        'academic.view' => 'Melihat tahun ajaran & jurusan',
        'academic.manage' => 'Mengelola tahun ajaran & jurusan',
        'students.view' => 'Melihat data siswa',
        'students.manage' => 'Mengelola data siswa',
        'teachers.view' => 'Melihat data guru',
        'teachers.manage' => 'Mengelola data guru',
        'classes.view' => 'Melihat data kelas',
        'classes.manage' => 'Mengelola kelas, kenaikan kelas & kelulusan',
        'alumni.view' => 'Melihat data alumni',
        'alumni.manage' => 'Mengelola data alumni',
        // Konten web
        'pages.manage' => 'Mengelola halaman statis',
        'posts.manage' => 'Mengelola berita & pengumuman',
        'media.manage' => 'Mengelola slider, galeri, fasilitas, ekskul, prestasi',
        'seo.manage' => 'Mengelola SEO & pengalihan URL',
        // Layanan
        'events.manage' => 'Mengelola agenda sekolah',
        'downloads.manage' => 'Mengelola pusat unduhan',
        'complaints.view' => 'Melihat pengaduan',
        'complaints.manage' => 'Menanggapi & mengelola pengaduan',
        'archives.view' => 'Melihat e-arsip',
        'archives.manage' => 'Mengelola e-arsip',
        'library.view' => 'Melihat perpustakaan & peminjaman',
        'library.manage' => 'Mengelola buku & peminjaman',
        'documents.issue' => 'Mencetak dokumen resmi',
        // Analisis & administrasi
        'reports.view' => 'Melihat laporan',
        'reports.export' => 'Ekspor laporan (PDF / CSV)',
        'notifications.broadcast' => 'Mengirim pengumuman notifikasi ke pengguna',
        'logs.view' => 'Melihat log aktivitas',
        'users.manage' => 'Mengelola pengguna',
        'settings.manage' => 'Mengelola pengaturan sekolah',
        // Portal pendaftar
        'portal.access' => 'Mengakses portal pendaftar',
    ],

    'matrix' => [
        'admin' => ['*'],

        'kepsek' => [
            'ppdb.view', 'ppdb.announce',
            'payments.view',
            'academic.view', 'students.view', 'teachers.view', 'classes.view', 'alumni.view',
            'complaints.view', 'archives.view', 'library.view',
            'documents.issue',
            'reports.view', 'reports.export',
            'notifications.broadcast', 'logs.view',
        ],

        'ketua_ppdb' => [
            'ppdb.view', 'ppdb.verify', 'ppdb.select', 'ppdb.announce', 'ppdb.enroll', 'ppdb.settings', 'committee.manage',
            'payments.view',
            'academic.view', 'students.view', 'classes.view',
            'events.manage',
            'documents.issue',
            'reports.view', 'reports.export',
            'notifications.broadcast',
        ],

        'panitia' => [
            'ppdb.view', 'ppdb.verify',
            'payments.view',
            'academic.view',
            'reports.view',
        ],

        'bendahara' => [
            'ppdb.view',
            'payments.view', 'payments.verify', 'payments.manage',
            'students.view',
            'documents.issue',
            'reports.view', 'reports.export',
        ],

        'operator' => [
            'ppdb.view', 'ppdb.enroll',
            'academic.view', 'academic.manage',
            'students.view', 'students.manage',
            'teachers.view', 'teachers.manage',
            'classes.view', 'classes.manage',
            'alumni.view', 'alumni.manage',
            'archives.view', 'archives.manage',
            'library.view',
            'events.manage', 'downloads.manage',
            'documents.issue',
            'reports.view', 'reports.export',
        ],

        'humas' => [
            'ppdb.view',
            'alumni.view', 'alumni.manage',
            'pages.manage', 'posts.manage', 'media.manage', 'seo.manage',
            'events.manage', 'downloads.manage',
            'complaints.view', 'complaints.manage',
            'reports.view',
            'notifications.broadcast',
        ],

        'pustakawan' => [
            'students.view', 'teachers.view',
            'library.view', 'library.manage',
            'reports.view', 'reports.export',
        ],

        'pendaftar' => ['portal.access'],
    ],
];
