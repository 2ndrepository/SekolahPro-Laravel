<?php

namespace Database\Seeders;

use App\Models\AcademicYear;
use App\Models\Achievement;
use App\Models\ActivityLog;
use App\Models\Alumnus;
use App\Models\Applicant;
use App\Models\ApplicantDocument;
use App\Models\ApplicantHistory;
use App\Models\Archive;
use App\Models\ArchiveCategory;
use App\Models\Book;
use App\Models\BookCategory;
use App\Models\Classroom;
use App\Models\Committee;
use App\Models\Complaint;
use App\Models\Download;
use App\Models\DocumentType;
use App\Models\Event;
use App\Models\Extracurricular;
use App\Models\Facility;
use App\Models\Gallery;
use App\Models\GalleryPhoto;
use App\Models\IssuedDocument;
use App\Models\Loan;
use App\Models\Major;
use App\Models\Payment;
use App\Models\PaymentType;
use App\Models\Post;
use App\Models\PostCategory;
use App\Models\PpdbBatch;
use App\Models\PpdbQuota;
use App\Models\PpdbTrack;
use App\Models\Setting;
use App\Models\SeoRedirect;
use App\Models\Slider;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\User;
use App\Services\LibraryService;
use App\Services\PpdbService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/** Data contoh fiktif & realistis. Seluruh tanggal relatif terhadap hari ini. */
class DemoSeeder extends Seeder
{
    private const TONES = ['emerald' => ['#10b981', '#0f766e'], 'indigo' => ['#6366f1', '#3730a3'], 'amber' => ['#f59e0b', '#b45309'], 'rose' => ['#f43f5e', '#9f1239'], 'sky' => ['#0ea5e9', '#075985'], 'teal' => ['#14b8a6', '#115e59'], 'violet' => ['#8b5cf6', '#5b21b6']];

    private array $male = ['Ahmad', 'Budi', 'Dimas', 'Eko', 'Fajar', 'Gilang', 'Hendra', 'Irfan', 'Joko', 'Kevin', 'Lukman', 'Muhammad', 'Naufal', 'Oky', 'Putra', 'Rizky', 'Satria', 'Taufik', 'Wahyu', 'Yoga', 'Aldi', 'Bagas', 'Candra', 'Daffa'];

    private array $female = ['Aisyah', 'Bunga', 'Citra', 'Dewi', 'Elsa', 'Fitri', 'Gita', 'Hana', 'Indah', 'Jasmine', 'Kirana', 'Layla', 'Maya', 'Nabila', 'Olivia', 'Putri', 'Rani', 'Salsabila', 'Tiara', 'Ulfa', 'Vina', 'Wulan', 'Yasmin', 'Zahra'];

    private array $last = ['Saputra', 'Pratama', 'Wijaya', 'Kusuma', 'Hidayat', 'Ramadhan', 'Santoso', 'Lestari', 'Maharani', 'Permata', 'Nugraha', 'Firmansyah', 'Anggraini', 'Setiawan', 'Utami', 'Purnama', 'Syahputra', 'Rahmawati', 'Kurniawan', 'Aprilia'];

    private array $schools = ['SMP Negeri 1 Kota Cendekia', 'SMP Negeri 3 Kota Cendekia', 'SMP Harapan Bangsa', 'MTs Al-Hikmah', 'SMP Islam Nurul Ilmi', 'SMP Negeri 2 Mekar Jaya', 'SMP Kartika Mandiri'];

    private array $cities = ['Kota Cendekia', 'Kab. Mekar Sari', 'Kota Mandala'];

    private function name(string $g): string
    {
        $first = $g === 'L' ? $this->male : $this->female;

        return $first[array_rand($first)].' '.$this->last[array_rand($this->last)];
    }

    /** Ilustrasi SVG buatan sendiri (tanpa hak cipta): gradasi + ikon Lucide + bentuk dekoratif. */
    private function art(string $dir, string $icon, string $tone = 'emerald', int $seed = 1, int $w = 1200, int $h = 800): string
    {
        [$a, $b] = self::TONES[$tone] ?? self::TONES['emerald'];
        mt_srand($seed * 97 + strlen($icon));
        $circles = '';
        for ($i = 0; $i < 6; $i++) {
            $circles .= sprintf('<circle cx="%d" cy="%d" r="%d" fill="#fff" opacity="%.2f"/>', mt_rand(0, $w), mt_rand(0, $h), mt_rand(60, 260), mt_rand(5, 14) / 100);
        }
        $s = $h / 24 * 0.55;
        $svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 '.$w.' '.$h.'" width="'.$w.'" height="'.$h.'"><defs><linearGradient id="g" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="'.$a.'"/><stop offset="1" stop-color="'.$b.'"/></linearGradient></defs>'
            .'<rect width="100%" height="100%" fill="url(#g)"/>'.$circles
            .'<path d="M0 '.($h * 0.8).' Q '.($w * 0.25).' '.($h * 0.65).' '.($w * 0.5).' '.($h * 0.8).' T '.$w.' '.($h * 0.75).' V '.$h.' H0Z" fill="#fff" opacity=".12"/>'
            .'<g transform="translate('.(($w - 24 * $s) / 2).','.(($h - 24 * $s) / 2 - 10).') scale('.$s.')" fill="none" stroke="#fff" stroke-width="1.1" stroke-linecap="round" stroke-linejoin="round" opacity=".92">'.icon_svg($icon).'</g></svg>';
        $folder = public_path('uploads/'.$dir);
        @mkdir($folder, 0775, true);
        $name = Str::slug($icon).'-'.$tone.'-'.$seed.'.svg';
        file_put_contents($folder.'/'.$name, $svg);

        return $dir.'/'.$name;
    }

    private function privateFile(string $dir, string $name, string $content): string
    {
        $folder = storage_path('app/private/'.$dir);
        @mkdir($folder, 0775, true);
        file_put_contents($folder.'/'.$name, $content);

        return $dir.'/'.$name;
    }

    private function pdf(string $title, string $body): string
    {
        return Pdf::loadHTML('<html><body style="font-family:DejaVu Sans;font-size:12px"><h2>'.e($title).'</h2><p>'.e($body).'</p><p>Dokumen contoh fiktif.</p></body></html>')->output();
    }

    public function run(): void
    {
        ActivityLog::$muted = true;
        mt_srand(20261111);
        srand(20261111);

        $admin = User::where('email', 'admin@sekolah.test')->first();
        $logo = $this->art('branding', 'graduation-cap', 'emerald', 7, 512, 512);
        Setting::put('logo', $logo);
        Setting::put('seo_og_image', $this->art('branding', 'school', 'teal', 3));

        // ------------------------------------------------------------ akun staf
        $staff = [
            ['kepsek@sekolah.test', 'Dra. Siti Rahmawati, M.Pd.', 'kepsek'], ['ketua@sekolah.test', 'Drs. Bambang Hartono', 'ketua_ppdb'], ['panitia@sekolah.test', 'Rina Marlina, S.Pd.', 'panitia'],
            ['bendahara@sekolah.test', 'Yuni Astuti, S.E.', 'bendahara'], ['operator@sekolah.test', 'Agus Setiyadi', 'operator'], ['humas@sekolah.test', 'Dinda Pramesti, S.I.Kom.', 'humas'],
            ['pustakawan@sekolah.test', 'Hendri Gunawan, S.Pd.', 'pustakawan'],
        ];
        foreach ($staff as $i => [$email, $name, $role]) {
            User::updateOrCreate(['email' => $email], ['name' => $name, 'role' => $role, 'phone' => '0812000010'.$i, 'password' => 'demo1234', 'is_active' => true]);
        }
        $u = fn ($e) => User::where('email', $e)->first();

        // ------------------------------------------------------------ tahun ajaran, guru, kelas, siswa
        $cur = AcademicYear::where('is_active', true)->first();
        $sy = (int) substr($cur->name, 0, 4);
        $prev = AcademicYear::updateOrCreate(['name' => ($sy - 1).'/'.$sy], ['start_date' => ($sy - 1).'-07-14', 'end_date' => $sy.'-06-27', 'is_active' => false, 'notes' => 'Tahun ajaran sebelumnya']);
        $next = AcademicYear::updateOrCreate(['name' => ($sy + 1).'/'.($sy + 2)], ['start_date' => ($sy + 1).'-07-14', 'end_date' => ($sy + 2).'-06-27', 'is_active' => false, 'notes' => 'Tahun ajaran PPDB']);

        $majors = Major::all()->keyBy('code');
        $teacherData = [
            ['Dra. Siti Rahmawati, M.Pd.', 'P', 'Kepala Sekolah', 'Bahasa Indonesia', 'PNS', 'S2'], ['Drs. Bambang Hartono', 'L', 'Wakil Kepala Sekolah', 'Matematika', 'PNS', 'S1'], ['Rina Marlina, S.Pd.', 'P', 'Wakil Kepala Sekolah', 'Biologi', 'PNS', 'S1'],
            ['Agus Setiyadi, S.Kom.', 'L', 'Staf Tata Usaha', 'Administrasi', 'GTY', 'S1'], ['Yuni Astuti, S.E.', 'P', 'Bendahara', 'Keuangan', 'GTY', 'S1'], ['Hendri Gunawan, S.Pd.', 'L', 'Pustakawan', 'Perpustakaan', 'GTY', 'S1'],
            ['Dewi Anggraini, S.Pd.', 'P', 'Wali Kelas', 'Fisika', 'PPPK', 'S1'], ['Fajar Nugroho, M.Pd.', 'L', 'Wali Kelas', 'Kimia', 'PNS', 'S2'], ['Laila Fitriani, S.S.', 'P', 'Wali Kelas', 'Bahasa Inggris', 'GTY', 'S1'],
            ['Taufik Hidayat, S.Pd.', 'L', 'Wali Kelas', 'Sejarah', 'GTY', 'S1'], ['Maya Kusuma, S.Pd.', 'P', 'Wali Kelas', 'Ekonomi', 'GTT', 'S1'], ['Rizal Pratama, S.Pd.', 'L', 'Wali Kelas', 'Geografi', 'GTT', 'S1'],
            ['Nur Aini, S.Psi.', 'P', 'Guru BK', 'Bimbingan Konseling', 'GTY', 'S1'], ['Surya Wijaya, S.Pd.', 'L', 'Wali Kelas', 'Penjas', 'PPPK', 'S1'], ['Winda Lestari, S.Sn.', 'P', 'Wali Kelas', 'Seni Budaya', 'GTT', 'S1'], ['Doni Firmansyah, S.Kom.', 'L', 'Wali Kelas', 'Informatika', 'GTY', 'S1'],
        ];
        $teachers = collect();
        foreach ($teacherData as $i => [$n, $g, $pos, $subj, $st, $edu]) {
            $teachers->push(Teacher::create(['nip' => $st === 'PNS' || $st === 'PPPK' ? '19'.mt_rand(70, 92).'0'.mt_rand(1, 9).'1520'.mt_rand(10, 19).'0'.mt_rand(1, 2).'100'.($i % 10) : null, 'name' => $n, 'gender' => $g,
                'birth_place' => 'Kota Cendekia', 'birth_date' => now()->subYears(mt_rand(28, 55))->subDays(mt_rand(1, 300)), 'religion' => 'Islam', 'position' => $pos, 'subject' => $subj, 'employment_status' => $st, 'education' => $edu,
                'phone' => '08131'.mt_rand(1000000, 9999999), 'email' => Str::slug(explode(',', $n)[0], '.').'@sman-cendekia.sch.id', 'join_date' => now()->subYears(mt_rand(2, 20)), 'bio' => 'Pendidik berdedikasi bidang '.$subj.'.', 'show_on_site' => true, 'is_active' => true]));
        }

        $classes = collect();
        $wali = $teachers->slice(6)->values();
        $w = 0;
        foreach ([10, 11, 12] as $grade) {
            foreach (['MIPA' => 2, 'IPS' => 1, 'BAHASA' => 1] as $code => $count) {
                if ($grade === 12 && $code === 'BAHASA') {
                    $count = 1;
                }
                for ($k = 1; $k <= $count; $k++) {
                    $classes->push(Classroom::create(['academic_year_id' => $cur->id, 'major_id' => $majors[$code]->id, 'name' => [10 => 'X', 11 => 'XI', 12 => 'XII'][$grade].' '.$code.' '.$k, 'grade' => $grade,
                        'homeroom_teacher_id' => $wali[$w++ % $wali->count()]->id, 'capacity' => 36, 'room' => 'R-'.$grade.$w, 'is_active' => true]));
                }
            }
        }
        $ppdb = app(PpdbService::class);
        foreach ($classes as $c) {
            $n = mt_rand(14, 20);
            for ($i = 0; $i < $n; $i++) {
                $g = mt_rand(0, 1) ? 'L' : 'P';
                $entry = $sy - ($c->grade - 10);
                Student::create(['nis' => $ppdb->nextNis($entry), 'nisn' => '00'.mt_rand(10000000, 99999999), 'name' => $this->name($g), 'gender' => $g, 'birth_place' => $this->cities[array_rand($this->cities)],
                    'birth_date' => now()->subYears(13 + $c->grade - 9)->subDays(mt_rand(1, 360)), 'religion' => 'Islam', 'address' => 'Jl. Melati No. '.mt_rand(1, 99).', Kota Cendekia', 'phone' => '0857'.mt_rand(10000000, 99999999),
                    'father_name' => $this->male[array_rand($this->male)].' '.$this->last[array_rand($this->last)], 'mother_name' => $this->female[array_rand($this->female)].' '.$this->last[array_rand($this->last)],
                    'parent_phone' => '0812'.mt_rand(10000000, 99999999), 'parent_job' => ['Wiraswasta', 'PNS', 'Karyawan Swasta', 'Petani', 'Guru'][mt_rand(0, 4)],
                    'major_id' => $c->major_id, 'classroom_id' => $c->id, 'entry_year' => $entry, 'status' => 'active']);
            }
        }
        $firstStudents = Student::where('status', 'active')->orderBy('id')->limit(40)->get();

        // alumni
        for ($i = 0; $i < 30; $i++) {
            $g = mt_rand(0, 1) ? 'L' : 'P';
            $act = ['kuliah', 'kuliah', 'bekerja', 'wirausaha'][mt_rand(0, 3)];
            Alumnus::create(['name' => $this->name($g), 'gender' => $g, 'graduation_year' => $sy - mt_rand(1, 6), 'major_id' => $majors->random()->id, 'activity_type' => $act,
                'institution' => $act === 'kuliah' ? ['Universitas Nusantara', 'Institut Teknologi Cendekia', 'Universitas Mandala', 'Politeknik Negeri Mekar'][mt_rand(0, 3)] : ($act === 'bekerja' ? ['PT Maju Bersama', 'Bank Nusantara', 'RS Sehat Sentosa'][mt_rand(0, 2)] : 'Usaha Mandiri'),
                'position' => $act === 'kuliah' ? ['Teknik Informatika', 'Kedokteran', 'Manajemen', 'Sastra Inggris', 'Hukum'][mt_rand(0, 4)] : ['Staf Administrasi', 'Analis', 'Pemilik Usaha'][mt_rand(0, 2)],
                'phone' => '0821'.mt_rand(10000000, 99999999), 'testimonial' => $i < 8 ? ['Guru-guru membimbing dengan sabar. Bekal disiplin dan literasi dari sekolah sangat membantu saya di bangku kuliah.', 'Ekstrakurikuler membentuk kepercayaan diri saya. Terima kasih sekolah tercinta!', 'Lingkungan belajar yang suportif membuat saya berani bermimpi lebih tinggi.'][$i % 3] : null, 'is_published' => $i < 8]);
        }

        // ------------------------------------------------------------ PPDB: gelombang, kuota
        $dini = PpdbBatch::create(['academic_year_id' => $next->id, 'name' => 'Gelombang Prestasi Dini', 'start_date' => today()->subDays(60), 'end_date' => today()->subDays(36), 'announcement_date' => today()->subDays(26),
            'reregistration_start' => today()->subDays(25), 'reregistration_end' => today()->addDays(20), 'registration_fee' => 150000, 'reregistration_fee' => 1500000, 'is_active' => true, 'notes' => 'Khusus jalur prestasi.']);
        $g1 = PpdbBatch::create(['academic_year_id' => $next->id, 'name' => 'Gelombang 1', 'start_date' => today()->subDays(21), 'end_date' => today()->addDays(14), 'announcement_date' => today()->addDays(21),
            'reregistration_start' => today()->addDays(22), 'reregistration_end' => today()->addDays(42), 'registration_fee' => 150000, 'reregistration_fee' => 1500000, 'is_active' => true]);
        PpdbBatch::create(['academic_year_id' => $next->id, 'name' => 'Gelombang 2', 'start_date' => today()->addDays(30), 'end_date' => today()->addDays(60), 'announcement_date' => today()->addDays(70),
            'reregistration_start' => today()->addDays(71), 'reregistration_end' => today()->addDays(90), 'registration_fee' => 200000, 'reregistration_fee' => 1750000, 'is_active' => true]);

        $tracks = PpdbTrack::all()->keyBy('code');
        $quotaMap = ['MIPA' => ['PRESTASI' => 5, 'ZONASI' => 8, 'AFIRMASI' => 3, 'MUTASI' => 2, 'REGULER' => 8], 'IPS' => ['PRESTASI' => 3, 'ZONASI' => 6, 'AFIRMASI' => 2, 'MUTASI' => 1, 'REGULER' => 6], 'BAHASA' => ['PRESTASI' => 2, 'ZONASI' => 4, 'AFIRMASI' => 2, 'MUTASI' => 1, 'REGULER' => 4]];
        foreach ($quotaMap as $mc => $row) {
            foreach ($row as $tc => $q) {
                PpdbQuota::create(['academic_year_id' => $next->id, 'major_id' => $majors[$mc]->id, 'track_id' => $tracks[$tc]->id, 'quota' => $q]);
            }
        }

        // ------------------------------------------------------------ pendaftar
        $levels = array_keys(Applicant::LEVELS);
        $docTypes = DocumentType::all();
        $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg==');
        $pay = PaymentType::where('kind', 'registration')->first();
        $mk = function (PpdbBatch $batch, string $status, string $trackCode, ?string $email = null, ?string $fixedName = null) use ($majors, $tracks, $levels, $docTypes, $png, $pay, $next, $u) {
            $g = mt_rand(0, 1) ? 'L' : 'P';
            $name = $fixedName ?: $this->name($g);
            $user = User::create(['name' => $name, 'email' => $email ?: 'pendaftar'.mt_rand(1000, 9999).Str::random(3).'@contoh.test', 'phone' => '0838'.mt_rand(10000000, 99999999), 'role' => 'pendaftar', 'password' => 'demo1234', 'is_active' => true]);
            $major = $majors->random();
            $a = Applicant::create(['user_id' => $user->id, 'academic_year_id' => $next->id, 'batch_id' => $batch->id, 'status' => 'draft', 'track_id' => $tracks[$trackCode]->id, 'major_id' => $major->id,
                'major2_id' => mt_rand(0, 2) ? $majors->except($major->id)->random()->id : null, 'full_name' => $name, 'nisn' => '00'.mt_rand(10000000, 99999999), 'nik' => '3273'.mt_rand(100000000000, 999999999999), 'gender' => $g,
                'birth_place' => $this->cities[array_rand($this->cities)], 'birth_date' => now()->subYears(15)->subDays(mt_rand(1, 360)), 'religion' => 'Islam', 'address' => 'Jl. Kenanga No. '.mt_rand(1, 80).' RT 0'.mt_rand(1, 9).'/0'.mt_rand(1, 9),
                'village' => 'Mekar Jaya', 'district' => 'Cendekia Utara', 'city' => $this->cities[array_rand($this->cities)], 'postal_code' => '40123', 'distance_km' => round(mt_rand(3, 120) / 10, 2),
                'phone' => $user->phone, 'email' => $user->email, 'school_origin' => $this->schools[array_rand($this->schools)], 'school_npsn' => '2019'.mt_rand(1000, 9999), 'school_grad_year' => (int) $next->start_date->format('Y'),
                'avg_score' => round(mt_rand(7200, 9650) / 100, 2), 'achievement_level' => $trackCode === 'PRESTASI' ? $levels[mt_rand(2, 6)] : (mt_rand(0, 4) === 0 ? 'sekolah' : 'none'),
                'father_name' => $this->male[array_rand($this->male)].' '.$this->last[array_rand($this->last)], 'father_job' => 'Wiraswasta', 'mother_name' => $this->female[array_rand($this->female)].' '.$this->last[array_rand($this->last)], 'mother_job' => 'Ibu Rumah Tangga',
                'parent_phone' => '0812'.mt_rand(10000000, 99999999), 'parent_income' => Applicant::INCOMES[mt_rand(0, 4)]]);
            if ($a->achievement_level !== 'none') {
                $a->achievement_title = ['Juara Olimpiade Sains', 'Juara Lomba Pidato', 'Juara Futsal Antar Pelajar', 'Juara Cerdas Cermat', 'Finalis Lomba Robotik'][mt_rand(0, 4)];
            }
            $a->final_score = $a->computeScore();
            if ($status === 'draft') {
                $a->save();

                return $a;
            }
            $yr = $next->start_date->format('Y');
            $a->registration_no = sprintf('PPDB-%s-%04d', $yr, next_seq("ppdb-{$yr}"));
            $a->submitted_at = $batch->start_date->copy()->addDays(mt_rand(0, max(1, (int) $batch->start_date->diffInDays(min(today(), $batch->end_date)) - 1)))->setTime(mt_rand(7, 20), mt_rand(0, 59));
            $a->status = $status;
            if ($status === 'verified' || in_array($status, ['accepted', 'waitlist', 'declined', 'enrolled'])) {
                $a->status = 'verified';
                $a->verified_by = $u('panitia@sekolah.test')->id;
                $a->verified_at = $a->submitted_at->copy()->addDays(2);
                if ($trackCode === 'REGULER') {
                    $a->test_score = round(mt_rand(5500, 9500) / 100, 2);
                    $a->final_score = $a->computeScore();
                }
            }
            if ($status === 'revision') {
                $a->verification_note = 'Foto Kartu Keluarga buram dan tidak terbaca. Mohon unggah ulang dengan pencahayaan yang baik.';
                $a->verified_by = $u('panitia@sekolah.test')->id;
                $a->verified_at = now()->subDays(1);
            }
            if ($status === 'rejected') {
                $a->verification_note = 'Dokumen ijazah tidak sesuai dengan data pada formulir.';
                $a->verified_by = $u('panitia@sekolah.test')->id;
                $a->verified_at = now()->subDays(2);
            }
            $a->save();

            foreach ($docTypes->filter(fn ($d) => $d->is_active && (! $d->track_id || $d->track_id == $a->track_id)) as $d) {
                if ($d->is_required || mt_rand(0, 1)) {
                    $bad = $status === 'revision' && str_contains($d->name, 'Keluarga');
                    ApplicantDocument::create(['applicant_id' => $a->id, 'document_type_id' => $d->id, 'file' => $this->privateFile('applicants/'.$a->id, Str::random(12).'.png', $png), 'original_name' => Str::slug($d->name).'.png',
                        'status' => $bad ? 'invalid' : (in_array($a->status, ['submitted']) ? 'pending' : 'valid'), 'note' => $bad ? 'Foto buram' : null]);
                }
            }
            ApplicantHistory::create(['applicant_id' => $a->id, 'user_id' => $user->id, 'status' => 'submitted', 'title' => 'Pendaftaran dikirim', 'created_at' => $a->submitted_at, 'updated_at' => $a->submitted_at]);
            if ($a->verified_at) {
                ApplicantHistory::create(['applicant_id' => $a->id, 'user_id' => $a->verified_by, 'status' => $a->status, 'title' => $a->status === 'verified' ? 'Berkas terverifikasi' : ($status === 'revision' ? 'Perlu perbaikan berkas' : 'Pendaftaran ditolak'), 'note' => $a->verification_note, 'created_at' => $a->verified_at, 'updated_at' => $a->verified_at]);
            }
            $paid = in_array($a->status, ['verified']) || $status === 'rejected' ? true : ($status === 'revision' ? true : mt_rand(0, 2) > 0);
            $pending = ! $paid && mt_rand(0, 1);
            Payment::create(['invoice_no' => doc_number('INV', 'Ym'), 'payment_type_id' => $pay->id, 'applicant_id' => $a->id, 'description' => 'Biaya pendaftaran PPDB '.$batch->name, 'amount' => $batch->registration_fee,
                'status' => $paid ? 'paid' : ($pending ? 'pending' : 'unpaid'), 'method' => $paid || $pending ? 'transfer' : null, 'bank_account_id' => $paid || $pending ? 1 : null, 'sender_name' => $paid || $pending ? $name : null,
                'proof' => $paid || $pending ? $this->privateFile('payments', Str::random(12).'.png', $png) : null, 'paid_at' => $paid || $pending ? $a->submitted_at->copy()->addHours(5) : null,
                'receipt_no' => $paid ? doc_number('KWT', 'Ym') : null, 'verified_by' => $paid ? $u('bendahara@sekolah.test')->id : null, 'verified_at' => $paid ? $a->submitted_at->copy()->addDay() : null, 'due_date' => $batch->end_date]);

            return $a;
        };

        $codes = ['ZONASI', 'ZONASI', 'REGULER', 'REGULER', 'PRESTASI', 'AFIRMASI', 'MUTASI'];
        for ($i = 0; $i < 22; $i++) {
            $mk($dini, 'verified', $i % 3 === 0 ? 'PRESTASI' : $codes[mt_rand(0, 6)]);
        }
        for ($i = 0; $i < 22; $i++) {
            $mk($g1, 'verified', $codes[mt_rand(0, 6)]);
        }
        foreach (['submitted' => 12, 'revision' => 3, 'rejected' => 2, 'draft' => 5] as $st => $n) {
            for ($i = 0; $i < $n; $i++) {
                $mk($g1, $st, $codes[mt_rand(0, 6)]);
            }
        }
        $demoDraft = $mk($g1, 'draft', 'ZONASI', 'pendaftar@sekolah.test', 'Calon Siswa Contoh');
        $demoDraft->update(['school_origin' => null, 'avg_score' => null, 'father_name' => null, 'mother_name' => null, 'parent_phone' => null, 'school_grad_year' => null, 'nisn' => null, 'nik' => null]);
        $demoOk = $mk($dini, 'verified', 'PRESTASI', 'diterima@sekolah.test', 'Aulia Rahma Putri');

        // seleksi otomatis, umumkan gelombang dini, lalu sisakan beberapa untuk didemokan
        $ppdb->runSelection($next, $admin);
        foreach ($next->applicants()->whereIn('status', ['accepted'])->get() as $a) {
            // tetap
        }
        $ppdb->announce($dini, true, $admin);
        $demoOk->refresh();
        if ($demoOk->status !== 'accepted') {
            // naikkan kuota secukupnya (sah) lalu tetapkan lewat layanan agar kuota tetap konsisten
            PpdbQuota::where(['academic_year_id' => $next->id, 'major_id' => $demoOk->major_id, 'track_id' => $demoOk->track_id])->increment('quota');
            $ppdb->decide($demoOk, 'accepted', 'Diterima (contoh)', $admin);
            $ppdb->announce($dini, false, $admin);
            $ppdb->announce($dini, true, $admin);
        }
        // satu pendaftar diterima sudah membayar daftar ulang & didaftar-ulang
        $enrollCand = Applicant::where('batch_id', $dini->id)->where('status', 'accepted')->where('id', '!=', $demoOk->id)->first();
        if ($enrollCand) {
            Payment::where('applicant_id', $enrollCand->id)->whereHas('type', fn ($q) => $q->where('kind', 'reregistration'))->update(['status' => 'paid', 'method' => 'tunai', 'paid_at' => now()->subDays(3), 'receipt_no' => doc_number('KWT', 'Ym'), 'verified_by' => $u('bendahara@sekolah.test')->id, 'verified_at' => now()->subDays(3)]);
            $ppdb->enroll($enrollCand, $classes->firstWhere('grade', 10)->id, $admin);
        }
        // sisakan 6 pendaftar gelombang 1 agar seleksi bisa didemokan
        Applicant::where('batch_id', $g1->id)->whereIn('status', ['accepted', 'waitlist', 'declined'])->orderByDesc('id')->limit(6)->update(['status' => 'verified', 'rank' => null, 'decided_at' => null]);

        // ------------------------------------------------------------ panitia
        $com = Committee::create(['academic_year_id' => $next->id, 'name' => 'Panitia PPDB '.$next->name, 'sk_number' => '421.2/045/SK/'.date('Y'), 'sk_date' => today()->subDays(75), 'description' => 'Panitia penyelenggara PPDB tahun ajaran '.$next->name.'.', 'is_active' => true]);
        foreach ([['ketua@sekolah.test', 'Ketua', 'Memimpin dan mengoordinasikan seluruh kegiatan PPDB.'], [null, 'Wakil Ketua', 'Mewakili ketua dan mengawasi seleksi.', 'Dra. Siti Rahmawati, M.Pd.'], [null, 'Sekretaris', 'Administrasi dan dokumentasi PPDB.', 'Agus Setiyadi, S.Kom.'],
            ['bendahara@sekolah.test', 'Bendahara', 'Mengelola dan memverifikasi pembayaran.'], ['panitia@sekolah.test', 'Koordinator Verifikasi', 'Memeriksa kelengkapan dan keabsahan berkas.'], [null, 'Seksi Humas', 'Sosialisasi dan layanan informasi.', 'Dinda Pramesti, S.I.Kom.'], [null, 'Seksi Teknis', 'Dukungan sistem dan perangkat.', 'Doni Firmansyah, S.Kom.']] as $i => $m) {
            $usr = $m[0] ? $u($m[0]) : null;
            $com->members()->create(['user_id' => $usr?->id, 'name' => $usr?->name ?? $m[3], 'position' => $m[1], 'duties' => $m[2], 'phone' => '08121000'.$i, 'sort_order' => $i]);
        }

        // ------------------------------------------------------------ tagihan SPP siswa
        $spp = PaymentType::where('code', 'SPP')->first();
        foreach ($firstStudents as $i => $s) {
            foreach ([1, 0] as $m) {
                $paid = ! ($m === 0 && $i % 3 === 0);
                $dt = now()->subMonths($m)->startOfMonth()->addDays(9);
                Payment::create(['invoice_no' => doc_number('INV', 'Ym'), 'payment_type_id' => $spp->id, 'student_id' => $s->id, 'description' => 'SPP '.tgl($dt, 'F Y'), 'amount' => 250000, 'status' => $paid ? 'paid' : 'unpaid',
                    'method' => $paid ? 'tunai' : null, 'paid_at' => $paid ? $dt : null, 'receipt_no' => $paid ? doc_number('KWT', 'Ym') : null, 'verified_by' => $paid ? $u('bendahara@sekolah.test')->id : null, 'verified_at' => $paid ? $dt : null, 'due_date' => $dt->copy()->addDays(10)]);
            }
        }

        // ------------------------------------------------------------ konten website
        foreach ([['Selamat Datang di '.setting('school_name'), 'Cerdas, berkarakter, berprestasi — bersama membangun masa depan.', 'Lihat PPDB', '/ppdb', 'graduation-cap', 'emerald'], ['PPDB Online Telah Dibuka', 'Daftar dari rumah, pantau status kapan saja, tanpa antre.', 'Daftar Sekarang', '/ppdb/daftar', 'sparkles', 'indigo'], ['Prestasi Tanpa Batas', 'Ratusan penghargaan akademik dan non-akademik diraih siswa kami.', 'Lihat Prestasi', '/prestasi', 'trophy', 'amber']] as $i => [$t, $s, $bl, $bu, $ic, $tn]) {
            Slider::create(['title' => $t, 'subtitle' => $s, 'button_label' => $bl, 'button_url' => $bu, 'image' => $this->art('sliders', $ic, $tn, $i + 1, 1000, 800), 'sort_order' => $i, 'is_active' => true]);
        }
        $cat = PostCategory::pluck('id', 'slug');
        $posts = [
            ['PPDB Online '.$next->name.' Resmi Dibuka', 'pengumuman', 'ppdb', 'Pendaftaran peserta didik baru dibuka secara online. Simak jadwal, jalur, dan cara mendaftar.', 'sparkles', 'teal'],
            ['Tim Olimpiade Sains Raih Medali Emas Tingkat Provinsi', 'berita', 'prestasi', 'Tiga siswa kami membawa pulang medali emas pada Olimpiade Sains tingkat provinsi.', 'trophy', 'amber'],
            ['Peringatan Hari Pendidikan Nasional Berlangsung Meriah', 'berita', 'kegiatan', 'Upacara, lomba, dan pentas seni memeriahkan peringatan di lapangan sekolah.', 'flag', 'rose'],
            ['Jadwal Penilaian Akhir Semester Ganjil', 'pengumuman', 'akademik', 'Penilaian akhir semester dilaksanakan sesuai jadwal terlampir. Siswa wajib hadir 15 menit lebih awal.', 'clipboard-check', 'indigo'],
            ['Kunjungan Edukasi ke Museum Sains dan Teknologi', 'berita', 'kegiatan', 'Siswa kelas XI belajar langsung konsep fisika dan teknologi melalui kunjungan edukasi.', 'microscope', 'sky'],
            ['Tips Belajar Efektif Menjelang Ujian', 'artikel', 'akademik', 'Atur jadwal, tidur cukup, dan latihan soal secara rutin agar siap menghadapi ujian.', 'book-open', 'emerald'],
            ['Pelatihan Guru: Pembelajaran Berbasis Proyek', 'berita', 'akademik', 'Seluruh guru mengikuti pelatihan untuk menerapkan pembelajaran berbasis proyek di kelas.', 'users', 'violet'],
            ['Pengumuman Libur Semester dan Kegiatan Remedial', 'pengumuman', 'akademik', 'Libur semester dimulai setelah pembagian rapor. Remedial bagi siswa yang membutuhkan.', 'calendar-days', 'amber'],
            ['Festival Seni dan Budaya Sekolah', 'berita', 'kegiatan', 'Pentas tari, musik, dan teater dari ekstrakurikuler tampil memukau pada festival tahunan.', 'music', 'rose'],
            ['Perpustakaan Tambah 300 Koleksi Buku Baru', 'berita', 'berita', 'Koleksi fiksi, sains, dan referensi bertambah. Ayo kunjungi dan pinjam!', 'library', 'teal'],
        ];
        $body = '<p>Kegiatan ini diikuti dengan antusias oleh seluruh warga sekolah. Panitia berharap acara serupa dapat terus dilaksanakan untuk menumbuhkan semangat belajar, kebersamaan, dan prestasi.</p><h2>Rincian Kegiatan</h2><ul><li>Pembukaan dan sambutan kepala sekolah</li><li>Rangkaian kegiatan inti bersama siswa dan guru</li><li>Dokumentasi dan evaluasi</li></ul><p>Informasi lanjutan dapat dilihat pada halaman agenda dan pengumuman resmi sekolah. Terima kasih atas dukungan seluruh pihak.</p>';
        foreach ($posts as $i => [$t, $type, $c, $ex, $ic, $tn]) {
            Post::create(['category_id' => $cat[$c], 'type' => $type, 'title' => $t, 'slug' => Str::slug($t), 'excerpt' => $ex, 'content' => '<p>'.e($ex).'</p>'.$body, 'cover' => $this->art('posts', $ic, $tn, $i + 10), 'status' => 'published',
                'published_at' => now()->subDays($i * 3 + 1), 'author_id' => $u('humas@sekolah.test')->id, 'views' => mt_rand(40, 900), 'is_featured' => $i === 1,
                'seo_title' => Str::limit($t, 58, ''), 'seo_description' => Str::limit($ex.' '.setting('school_name').'.', 155, ''), 'seo_keywords' => 'sekolah, '.$c.', '.strtolower(setting('school_name'))]);
        }
        Post::create(['category_id' => $cat['berita'], 'type' => 'berita', 'title' => 'Draft: Rencana Study Tour Semester Genap', 'slug' => 'draft-study-tour', 'excerpt' => 'Rencana kegiatan.', 'content' => '<p>Masih dalam penyusunan.</p>', 'status' => 'draft', 'author_id' => $u('humas@sekolah.test')->id]);

        foreach ([['Laboratorium Sains', 'Laboratorium fisika, kimia, dan biologi dengan peralatan lengkap.', 'flask-conical', 'emerald'], ['Perpustakaan Digital', 'Ribuan koleksi cetak dan ruang baca nyaman ber-AC.', 'library', 'indigo'], ['Laboratorium Komputer', 'Komputer terbaru dan akses internet cepat.', 'monitor', 'sky'],
            ['Lapangan Olahraga', 'Lapangan basket, futsal, dan voli.', 'dumbbell', 'amber'], ['Masjid Sekolah', 'Tempat ibadah yang luas dan bersih.', 'church', 'teal'], ['Kantin Sehat', 'Menyediakan makanan bergizi dan higienis.', 'utensils', 'rose']] as $i => [$n, $d, $ic, $tn]) {
            Facility::create(['name' => $n, 'description' => $d, 'icon' => $ic, 'image' => $this->art('facilities', $ic, $tn, $i + 20), 'sort_order' => $i, 'is_active' => true]);
        }
        foreach ([['Pramuka', 'Kepemimpinan', 'Jumat 15.30–17.00', 'tent-tree'], ['Paskibra', 'Kepemimpinan', 'Rabu 15.30–17.00', 'flag'], ['Basket', 'Olahraga', 'Selasa & Kamis 15.30', 'dumbbell'], ['Futsal', 'Olahraga', 'Senin 15.30', 'trophy'], ['Paduan Suara', 'Seni & Budaya', 'Rabu 15.30', 'music'],
            ['Karya Ilmiah Remaja', 'Akademik', 'Kamis 15.30', 'microscope'], ['Robotik', 'Teknologi', 'Sabtu 08.00', 'cpu'], ['Teater', 'Seni & Budaya', 'Jumat 15.30', 'palette']] as $i => [$n, $c, $s, $ic]) {
            Extracurricular::create(['name' => $n, 'category' => $c, 'schedule' => $s, 'coach' => $teachers[mt_rand(6, 15)]->name, 'description' => 'Kegiatan '.$n.' untuk mengembangkan minat, bakat, dan karakter siswa.', 'image' => $this->art('extracurriculars', $ic, ['emerald', 'indigo', 'amber', 'rose', 'sky', 'violet', 'teal', 'amber'][$i], $i + 30), 'sort_order' => $i, 'is_active' => true]);
        }
        foreach ([['Juara 1 Olimpiade Sains Nasional Bidang Fisika', 'nasional', 'Tim Olimpiade Fisika'], ['Medali Emas Olimpiade Matematika Provinsi', 'provinsi', 'Rizky Pratama'], ['Juara 2 Lomba Debat Bahasa Inggris', 'provinsi', 'Tim Debat'], ['Juara 1 Futsal Antar SMA', 'kabupaten', 'Tim Futsal Putra'], ['Juara Harapan Lomba Robotik', 'nasional', 'Tim Robotik'], ['Juara 1 Paduan Suara Tingkat Kota', 'kabupaten', 'Paduan Suara Sekolah'],
            ['Juara 3 Lomba Karya Tulis Ilmiah', 'provinsi', 'Salsabila Putri'], ['Juara 1 Pidato Bahasa Indonesia', 'kecamatan', 'Dimas Saputra']] as $i => [$t, $l, $p]) {
            Achievement::create(['title' => $t, 'level' => $l, 'year' => $sy - ($i % 3 === 0 ? 1 : 0), 'person' => $p, 'description' => 'Prestasi membanggakan yang mengharumkan nama sekolah.', 'image' => $this->art('achievements', 'medal', 'amber', $i + 40), 'is_published' => true]);
        }
        foreach ([['Upacara Hari Kemerdekaan', 'flag', 'rose'], ['Pentas Seni Tahunan', 'music', 'violet'], ['Kunjungan Museum', 'microscope', 'sky'], ['Pekan Olahraga Sekolah', 'dumbbell', 'amber']] as $i => [$t, $ic, $tn]) {
            $g = Gallery::create(['title' => $t, 'description' => 'Dokumentasi kegiatan '.strtolower($t).'.', 'event_date' => today()->subDays($i * 20 + 5), 'is_published' => true]);
            for ($k = 1; $k <= 6; $k++) {
                GalleryPhoto::create(['gallery_id' => $g->id, 'image' => $this->art('galleries', $ic, array_keys(self::TONES)[($i + $k) % 7], $i * 10 + $k + 50), 'caption' => 'Momen '.$k.' — '.$t, 'sort_order' => $k]);
            }
        }

        // ------------------------------------------------------------ agenda
        foreach ([['Penilaian Akhir Semester', 'ujian', 7, 12], ['Rapat Orang Tua / Wali Murid', 'rapat', 3, null], ['Peringatan Hari Guru Nasional', 'kegiatan', 14, null], ['Libur Semester Ganjil', 'libur', 35, 49], ['Pembagian Rapor', 'akademik', 30, null], ['Class Meeting', 'kegiatan', 20, 22], ['Sosialisasi PPDB ke SMP', 'ppdb', 10, null], ['Workshop Guru', 'akademik', -4, null], ['Upacara Bendera', 'kegiatan', 1, null], ['Tryout Persiapan Kuliah Kelas XII', 'ujian', 17, null]] as [$t, $c, $off, $end]) {
            Event::create(['title' => $t, 'category' => $c, 'start_date' => today()->addDays($off), 'end_date' => $end ? today()->addDays($end) : null, 'start_time' => $end ? null : '08:00', 'end_time' => $end ? null : '12:00', 'location' => 'Sekolah', 'description' => 'Agenda resmi sekolah.', 'is_public' => $c !== 'rapat']);
        }

        // ------------------------------------------------------------ unduhan & arsip
        foreach ([['Formulir Pendaftaran PPDB', 'Formulir', 'Formulir pendaftaran cadangan (offline).'], ['Panduan PPDB Online', 'Panduan', 'Langkah-langkah mendaftar PPDB online.'], ['Kalender Akademik', 'Kalender & Jadwal', 'Kalender kegiatan satu tahun ajaran.'], ['Tata Tertib Siswa', 'Pengumuman Resmi', 'Aturan dan tata tertib peserta didik.'], ['Brosur Sekolah', 'Umum', 'Informasi ringkas sekolah.'], ['Formulir Surat Izin', 'Formulir', 'Surat izin tidak masuk sekolah.']] as $i => [$t, $c, $d]) {
            $out = $this->pdf($t, $d);
            @mkdir(public_path('uploads/downloads'), 0775, true);
            $name = 'downloads/'.Str::slug($t).'.pdf';
            file_put_contents(public_path('uploads/'.$name), $out);
            Download::create(['title' => $t, 'category' => $c, 'description' => $d, 'file' => $name, 'file_ext' => 'pdf', 'file_size' => strlen($out), 'downloads_count' => mt_rand(5, 400), 'is_public' => true]);
        }
        $ac = ArchiveCategory::pluck('id', 'code');
        foreach ([['Surat Edaran Libur Nasional', 'surat_masuk', 'UMUM', 'Dinas Pendidikan'], ['SK Pembagian Tugas Guru', 'sk', 'KEP', null], ['Undangan Rapat Koordinasi KKKS', 'surat_masuk', 'UMUM', 'KKKS Kota'], ['Laporan Keuangan Semester Ganjil', 'laporan', 'KEU', null], ['Surat Keterangan Siswa Aktif', 'surat_keluar', 'KES', 'Orang Tua Siswa'],
            ['Kalender Pendidikan', 'dokumen', 'KUR', null], ['SK Panitia PPDB', 'sk', 'KEP', null], ['Daftar Hadir Rapat Guru', 'dokumen', 'KUR', null], ['Berita Acara Ujian', 'laporan', 'KUR', null], ['Permohonan Beasiswa Siswa', 'surat_keluar', 'KES', 'Yayasan Pendidikan']] as $i => [$t, $k, $c, $p]) {
            $out = $this->pdf($t, 'Arsip contoh fiktif nomor '.($i + 1));
            $f = $this->privateFile('archives', Str::random(16).'.pdf', $out);
            Archive::create(['category_id' => $ac[$c], 'kind' => $k, 'number' => sprintf('421.%d/%03d/SCN/%s/%d', mt_rand(1, 9), $i + 1, 'XI', $sy), 'title' => $t, 'date' => today()->subDays($i * 6), 'party' => $p, 'description' => 'Arsip digital contoh.', 'file' => $f, 'file_ext' => 'pdf', 'file_size' => strlen($out),
                'tags' => 'arsip, '.strtolower($c), 'is_confidential' => $k === 'sk' && $i === 1, 'created_by' => $u('operator@sekolah.test')->id]);
        }

        // ------------------------------------------------------------ perpustakaan
        $bc = BookCategory::pluck('id', 'code');
        $titles = [['Laskar Pelangi', 'Andrea Hirata', '800'], ['Bumi Manusia', 'Pramoedya Ananta Toer', '800'], ['Matematika Dasar SMA', 'Tim Penulis', '500'], ['Fisika untuk SMA Kelas XI', 'Tim Penulis', '500'], ['Kimia Organik Ringkas', 'Siti Aminah', '500'], ['Biologi Sel dan Genetika', 'Budi Santoso', '500'],
            ['Sosiologi Masyarakat', 'Rina Hartati', '300'], ['Ekonomi Mikro', 'Hadi Wibowo', '300'], ['Kamus Besar Bahasa Indonesia', 'Tim Redaksi', '400'], ['English Grammar in Use', 'Raymond Murphy', '400'], ['Atomic Habits', 'James Clear', '100'], ['Psikologi Remaja', 'Dewi Sartika', '100'],
            ['Ensiklopedia Sains', 'Tim Penulis', '000'], ['Sejarah Indonesia Modern', 'M.C. Ricklefs', '300'], ['Sang Pemimpi', 'Andrea Hirata', '800'], ['Pemrograman Dasar', 'Doni Firmansyah', '000'], ['Cerita Rakyat Nusantara', 'Tim Penulis', '800'], ['Geografi Dunia', 'Rizal Pratama', '300']];
        $books = collect();
        foreach ($titles as $i => [$t, $a, $c]) {
            $stock = mt_rand(2, 6);
            $books->push(Book::create(['isbn' => '97860'.mt_rand(10000000, 99999999), 'title' => $t, 'author' => $a, 'publisher' => ['Gramedia', 'Erlangga', 'Mizan', 'Yudhistira'][mt_rand(0, 3)], 'year' => mt_rand(2005, 2024), 'category_id' => $bc[$c], 'shelf' => chr(65 + $i % 6).'-0'.mt_rand(1, 9),
                'stock' => $stock, 'available' => $stock, 'description' => 'Koleksi perpustakaan sekolah.', 'is_active' => true]));
        }
        $lib = app(LibraryService::class);
        auth()->setUser($u('pustakawan@sekolah.test'));
        foreach ($firstStudents->take(12) as $i => $s) {
            $loan = $lib->borrow($books[$i % $books->count()]->id, 'student', $s->id, today()->subDays($i < 4 ? 14 + $i : mt_rand(1, 6))->toDateString());
            if ($i >= 8) {
                $lib->return($loan);
            }
        }
        auth()->logout();

        // ------------------------------------------------------------ pengaduan
        foreach ([['Kebersihan toilet perlu ditingkatkan', 'Sarana & Prasarana', 'new'], ['Pertanyaan jadwal pembayaran SPP', 'Keuangan', 'processing'], ['Saran penambahan kegiatan ekstrakurikuler', 'Saran & Aspirasi', 'resolved'], ['Kesulitan mengunggah dokumen PPDB', 'PPDB', 'resolved'], ['Laporan kehilangan barang di kelas', 'Layanan', 'new'],
            ['Permohonan surat keterangan', 'Akademik', 'processing'], ['Apresiasi untuk guru piket', 'Saran & Aspirasi', 'resolved'], ['Kantin kurang variasi menu sehat', 'Layanan', 'new']] as $i => [$s, $c, $st]) {
            $cp = Complaint::create(['ticket_no' => doc_number('ADU', 'ym'), 'name' => $this->name('L'), 'email' => 'pelapor'.$i.'@contoh.test', 'phone' => '0819'.mt_rand(1000000, 9999999), 'category' => $c, 'subject' => $s, 'message' => 'Dengan hormat, saya ingin menyampaikan hal berikut: '.$s.'. Mohon ditindaklanjuti. Terima kasih atas perhatiannya.',
                'status' => $st, 'priority' => $i === 4 ? 'high' : 'normal', 'assigned_to' => $st === 'new' ? null : $u('humas@sekolah.test')->id, 'resolved_at' => $st === 'resolved' ? now()->subDays(2) : null, 'created_at' => now()->subDays(8 - $i)]);
            if ($st !== 'new') {
                $cp->replies()->create(['user_id' => $u('humas@sekolah.test')->id, 'message' => 'Terima kasih atas laporan Anda. Pengaduan sedang/telah kami tindaklanjuti.', 'is_internal' => false]);
            }
        }

        // ------------------------------------------------------------ dokumen terbit, redirect, notifikasi
        $abbr = 'SCN';
        foreach ($firstStudents->take(3) as $i => $s) {
            IssuedDocument::create(['number' => sprintf('421.3/%03d/KET/%s/XI/%d', $i + 1, $abbr, $sy), 'type' => 'active', 'title' => 'Surat Keterangan Siswa Aktif', 'student_id' => $s->id, 'issued_at' => today()->subDays($i * 5), 'issued_by' => $u('operator@sekolah.test')->id]);
        }
        SeoRedirect::create(['from_path' => '/ppdb-online', 'to_url' => '/ppdb', 'status_code' => 301]);
        SeoRedirect::create(['from_path' => '/info-sekolah', 'to_url' => '/profil/profil-sekolah', 'status_code' => 301]);

        foreach (['panitia', 'ketua', 'bendahara'] as $r) {
            notify($u($r.'@sekolah.test'), 'Pendaftar baru menunggu verifikasi', 'Ada pendaftar PPDB yang perlu diperiksa.', route('applicants.index'), 'users', 'sky');
        }
        notify($u('bendahara@sekolah.test'), 'Bukti bayar baru', 'Beberapa bukti transfer menunggu verifikasi.', route('payments.index'), 'wallet', 'amber');
        notify($u('humas@sekolah.test'), 'Pengaduan baru masuk', 'Ada pengaduan baru dari website.', route('complaints.index'), 'message-square-warning', 'rose');
        notify($admin, 'Selamat datang di '.config('app.name'), 'Data contoh telah dimuat. Silakan jelajahi seluruh fitur.', route('dashboard'), 'sparkles', 'emerald');

        // ------------------------------------------------------------ log aktivitas contoh
        ActivityLog::$muted = false;
        $acts = [['login', 'Login ke aplikasi', 'admin@sekolah.test'], ['create', 'Menambah berita: PPDB Online Resmi Dibuka', 'humas@sekolah.test'], ['ppdb', 'Berkas terverifikasi: pendaftar PPDB', 'panitia@sekolah.test'], ['payment', 'Memverifikasi pembayaran INV', 'bendahara@sekolah.test'],
            ['update', 'Mengubah kuota penerimaan', 'ketua@sekolah.test'], ['create', 'Menambah siswa baru', 'operator@sekolah.test'], ['login', 'Login ke aplikasi', 'pustakawan@sekolah.test'], ['export', 'Mengekspor Rekap Pembayaran (pdf)', 'bendahara@sekolah.test']];
        foreach ($acts as $i => [$a, $d, $e]) {
            ActivityLog::create(['user_id' => $u($e)->id, 'action' => $a, 'description' => $d, 'ip_address' => '127.0.0.1', 'created_at' => now()->subHours($i * 5 + 1), 'updated_at' => now()->subHours($i * 5 + 1)]);
        }
    }
}
