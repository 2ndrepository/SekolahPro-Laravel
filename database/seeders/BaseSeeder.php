<?php

namespace Database\Seeders;

use App\Models\AcademicYear;
use App\Models\ActivityLog;
use App\Models\ArchiveCategory;
use App\Models\BankAccount;
use App\Models\BookCategory;
use App\Models\DocumentType;
use App\Models\Major;
use App\Models\Page;
use App\Models\PaymentType;
use App\Models\PostCategory;
use App\Models\PpdbTrack;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;

/** Data wajib (juga dipakai pada instalasi bersih): akun admin, pengaturan, dan master bawaan. */
class BaseSeeder extends Seeder
{
    public function run(): void
    {
        ActivityLog::$muted = true;

        User::updateOrCreate(['email' => 'admin@sekolah.test'], ['name' => 'Administrator', 'phone' => '081200000001', 'role' => 'admin', 'password' => 'admin123', 'is_active' => true]);

        foreach (Setting::DEFAULTS as $k => $v) {
            if ($v !== null) {
                Setting::put($k, $v);
            }
        }

        // Tahun ajaran berjalan (Juli–Juni)
        $start = now()->month >= 7 ? now()->year : now()->year - 1;
        AcademicYear::updateOrCreate(['name' => "{$start}/".($start + 1)], ['start_date' => "{$start}-07-14", 'end_date' => ($start + 1).'-06-27', 'is_active' => true, 'notes' => 'Tahun ajaran berjalan']);

        foreach ([
            ['MIPA', 'Matematika dan Ilmu Pengetahuan Alam', 'Fokus pada matematika, fisika, kimia, dan biologi untuk persiapan sains, teknologi, dan kesehatan.', 'emerald', 'cpu'],
            ['IPS', 'Ilmu Pengetahuan Sosial', 'Mendalami ekonomi, sosiologi, geografi, dan sejarah untuk bidang sosial, bisnis, dan hukum.', 'amber', 'scale'],
            ['BAHASA', 'Bahasa dan Budaya', 'Mengasah kemampuan bahasa, sastra, dan budaya untuk komunikasi, media, dan diplomasi.', 'rose', 'book-open'],
        ] as [$code, $name, $desc, $color, $icon]) {
            Major::updateOrCreate(['code' => $code], ['name' => $name, 'description' => $desc, 'color' => $color, 'icon' => $icon, 'is_active' => true]);
        }

        foreach ([
            ['PRESTASI', 'Jalur Prestasi', 'Berdasarkan nilai rapor dan prestasi akademik/non-akademik.', "Memiliki sertifikat prestasi minimal tingkat kecamatan\nNilai rata-rata rapor minimal 80", 1],
            ['ZONASI', 'Jalur Zonasi', 'Berdasarkan jarak tempat tinggal ke sekolah (semakin dekat semakin diutamakan).', "Domisili sesuai Kartu Keluarga minimal 1 tahun\nMengisi jarak rumah ke sekolah", 2],
            ['AFIRMASI', 'Jalur Afirmasi', 'Untuk calon peserta didik dari keluarga ekonomi tidak mampu.', "Melampirkan KIP/KKS/PKH atau SKTM\nTerdaftar pada DTKS", 3],
            ['MUTASI', 'Perpindahan Tugas Orang Tua', 'Untuk anak yang orang tuanya dipindahtugaskan.', "Surat penugasan dari instansi\nBukti kepindahan domisili", 4],
            ['REGULER', 'Jalur Reguler', 'Seleksi umum berdasarkan nilai rapor dan tes seleksi.', 'Mengikuti tes seleksi akademik', 5],
        ] as [$code, $name, $desc, $req, $order]) {
            PpdbTrack::updateOrCreate(['code' => $code], ['name' => $name, 'description' => $desc, 'requirements' => $req, 'sort_order' => $order, 'is_active' => true]);
        }

        $prestasi = PpdbTrack::where('code', 'PRESTASI')->value('id');
        $zonasi = PpdbTrack::where('code', 'ZONASI')->value('id');
        $afirmasi = PpdbTrack::where('code', 'AFIRMASI')->value('id');
        foreach ([
            ['Kartu Keluarga (KK)', 'Pindai/foto berwarna, terbaca jelas', true, null, 1],
            ['Akta Kelahiran', 'Pindai/foto berwarna', true, null, 2],
            ['Ijazah / Surat Keterangan Lulus', 'Boleh SKL sementara bila ijazah belum terbit', true, null, 3],
            ['Rapor Semester 1–5', 'Gabungkan menjadi satu berkas PDF', true, null, 4],
            ['Pas Foto 3×4', 'Latar polos, berwarna', true, null, 5],
            ['Sertifikat Prestasi', 'Sertifikat/piagam juara minimal tingkat kecamatan', true, $prestasi, 6],
            ['Surat Keterangan Domisili', 'Dari kelurahan/RT-RW (untuk verifikasi jarak)', false, $zonasi, 7],
            ['Kartu KIP / KKS / SKTM', 'Bukti keluarga kurang mampu', true, $afirmasi, 8],
        ] as [$name, $desc, $req, $track, $order]) {
            DocumentType::updateOrCreate(['name' => $name], ['description' => $desc, 'is_required' => $req, 'track_id' => $track, 'sort_order' => $order, 'is_active' => true]);
        }

        foreach ([
            ['PPDB-DAFTAR', 'Biaya Pendaftaran PPDB', 'registration', 0, 'Dibuat otomatis saat pendaftar mengirim formulir (nominal mengikuti gelombang).'],
            ['PPDB-ULANG', 'Biaya Daftar Ulang', 'reregistration', 0, 'Dibuat otomatis setelah pengumuman bagi yang diterima (nominal mengikuti gelombang).'],
            ['SPP', 'SPP Bulanan', 'tuition', 250000, 'Iuran pembinaan bulanan.'],
            ['SERAGAM', 'Paket Seragam', 'other', 850000, 'Seragam sekolah satu paket.'],
            ['KEGIATAN', 'Iuran Kegiatan Siswa', 'other', 150000, 'Kegiatan OSIS, study tour, dan lainnya.'],
        ] as [$code, $name, $kind, $amount, $desc]) {
            PaymentType::updateOrCreate(['code' => $code], ['name' => $name, 'kind' => $kind, 'amount' => $amount, 'description' => $desc, 'is_active' => true]);
        }

        foreach ([['Berita', 'berita', 'emerald'], ['Prestasi', 'prestasi', 'amber'], ['Kegiatan', 'kegiatan', 'sky'], ['Akademik', 'akademik', 'indigo'], ['PPDB', 'ppdb', 'teal']] as [$n, $s, $c]) {
            PostCategory::updateOrCreate(['slug' => $s], ['name' => $n, 'color' => $c]);
        }
        foreach ([['KEP', 'Kepegawaian', 'violet'], ['KUR', 'Kurikulum', 'indigo'], ['KES', 'Kesiswaan', 'emerald'], ['KEU', 'Keuangan', 'amber'], ['UMUM', 'Umum', 'sky']] as [$code, $n, $c]) {
            ArchiveCategory::updateOrCreate(['code' => $code], ['name' => $n, 'color' => $c]);
        }
        foreach ([['000', 'Karya Umum'], ['100', 'Filsafat & Psikologi'], ['300', 'Ilmu Sosial'], ['400', 'Bahasa'], ['500', 'Sains & Matematika'], ['800', 'Sastra & Fiksi']] as [$code, $n]) {
            BookCategory::updateOrCreate(['code' => $code], ['name' => $n]);
        }

        BankAccount::firstOrCreate(['account_number' => '1234567890'], ['bank_name' => 'Bank Nusantara', 'account_holder' => 'SMA Cendekia Nusantara (Dana PPDB)', 'branch' => 'KCP Kota Cendekia', 'is_active' => true]);

        $pages = [
            ['profil-sekolah', 'Profil Sekolah', 1, "<h2>Tentang Kami</h2><p>".e(setting('school_name'))." adalah sekolah menengah atas yang berkomitmen mencetak lulusan cerdas, berkarakter, dan berdaya saing. Kami memadukan kurikulum nasional dengan penguatan literasi, numerasi, teknologi, serta pendidikan karakter.</p><h3>Keunggulan</h3><ul><li>Guru profesional dan bersertifikat pendidik</li><li>Laboratorium sains dan komputer yang lengkap</li><li>Program ekstrakurikuler beragam</li><li>Bimbingan karier dan persiapan perguruan tinggi</li></ul>"],
            ['visi-misi', 'Visi & Misi', 2, '<h2>Visi</h2><p>'.e(setting('vision'))."</p><h2>Misi</h2><ol>".collect(explode("\n", setting('mission')))->map(fn ($m) => '<li>'.e($m).'</li>')->implode('').'</ol>'],
            ['sejarah', 'Sejarah Sekolah', 3, '<h2>Perjalanan Kami</h2><p>Sekolah ini berdiri pada tahun '.e(setting('school_founded')).' atas dorongan masyarakat yang menginginkan pendidikan menengah berkualitas di wilayahnya. Dari beberapa ruang kelas sederhana, kini tumbuh menjadi sekolah dengan fasilitas modern dan ribuan alumni yang berkiprah di berbagai bidang.</p>'],
            ['struktur-organisasi', 'Struktur Organisasi', 4, '<h2>Struktur Organisasi</h2><p>Kepala sekolah dibantu oleh wakil kepala sekolah bidang kurikulum, kesiswaan, sarana prasarana, dan humas, serta koordinator tata usaha dan perpustakaan. Daftar lengkap guru dan staf dapat dilihat pada halaman Guru & Staf.</p>'],
        ];
        foreach ($pages as [$slug, $title, $order, $content]) {
            Page::updateOrCreate(['slug' => $slug], ['title' => $title, 'content' => $content, 'is_published' => true, 'show_in_menu' => true, 'sort_order' => $order,
                'seo_description' => 'Halaman '.$title.' '.setting('school_name').'.', 'seo_keywords' => strtolower($title).', sekolah, '.strtolower(setting('school_name'))]);
        }

        ActivityLog::$muted = false;
    }
}
