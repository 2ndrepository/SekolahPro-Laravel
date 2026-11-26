<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    public $timestamps = false;

    public $incrementing = false;

    protected $primaryKey = 'key';

    protected $keyType = 'string';

    protected $guarded = [];

    private static ?array $cache = null;

    public const DEFAULTS = [
        // Profil sekolah
        'school_name' => 'SMA Cendekia Nusantara',
        'school_tagline' => 'Cerdas, Berkarakter, Berprestasi',
        'school_npsn' => '20199001',
        'school_accreditation' => 'A',
        'school_founded' => '1998',
        'school_address' => 'Jl. Pendidikan No. 17, Kelurahan Mekar Jaya, Kota Cendekia 40123',
        'school_city' => 'Kota Cendekia',
        'school_phone' => '(022) 5550 1234',
        'school_whatsapp' => '6281234567890',
        'school_email' => 'info@sman-cendekia.sch.id',
        'logo' => null,
        'headmaster_name' => 'Dra. Siti Rahmawati, M.Pd.',
        'headmaster_nip' => '196805121994032004',
        'headmaster_greeting' => 'Selamat datang di website resmi kami. Kami berkomitmen menghadirkan pendidikan yang berkualitas, membentuk karakter, dan menumbuhkan semangat belajar sepanjang hayat bagi seluruh peserta didik.',
        'vision' => 'Menjadi sekolah unggul yang melahirkan generasi cerdas, berkarakter, dan berdaya saing global.',
        'mission' => "Menyelenggarakan pembelajaran yang aktif, kreatif, dan menyenangkan.\nMenanamkan nilai integritas, disiplin, dan kepedulian sosial.\nMengembangkan bakat dan prestasi akademik maupun non-akademik.\nMewujudkan lingkungan sekolah yang bersih, aman, dan ramah.",
        'running_text' => 'Pendaftaran Peserta Didik Baru (PPDB) online telah dibuka — daftar sekarang melalui menu PPDB.',
        'social_facebook' => 'https://facebook.com/',
        'social_instagram' => 'https://instagram.com/',
        'social_youtube' => 'https://youtube.com/',
        'map_embed' => '',

        // Sistem
        'currency' => 'Rp',
        'per_page' => '15',

        // PPDB
        'ppdb_open' => '1',
        'ppdb_weight_rapor' => '60',
        'ppdb_weight_test' => '40',
        'ppdb_waitlist_percent' => '30',
        'ppdb_require_fee_verify' => '1',
        'ppdb_info' => 'Calon peserta didik wajib membuat akun, melengkapi formulir, mengunggah dokumen persyaratan, dan menyelesaikan pembayaran biaya pendaftaran.',

        // Perpustakaan
        'library_loan_days' => '7',
        'library_max_items' => '3',
        'library_max_renew' => '2',
        'library_fine_per_day' => '1000',

        // SEO
        'seo_title' => 'SMA Cendekia Nusantara — Sekolah Unggul & PPDB Online',
        'seo_description' => 'Website resmi SMA Cendekia Nusantara: profil sekolah, berita, agenda, galeri, perpustakaan, dan pendaftaran peserta didik baru (PPDB) online.',
        'seo_keywords' => 'sma, sekolah, ppdb online, penerimaan siswa baru, sekolah unggul',
        'seo_og_image' => null,
        'google_verification' => '',
        'analytics_id' => '',
    ];

    public static function all_(): array
    {
        if (self::$cache === null) {
            try {
                self::$cache = static::query()->pluck('value', 'key')->all();
            } catch (\Throwable) {
                self::$cache = [];
            }
        }

        return self::$cache;
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        $all = self::all_();
        if (array_key_exists($key, $all) && $all[$key] !== null) {
            return $all[$key];
        }

        return self::DEFAULTS[$key] ?? $default;
    }

    public static function put(string $key, mixed $value): void
    {
        static::updateOrCreate(['key' => $key], ['value' => $value]);
        self::$cache = null;
    }

    public static function flush(): void
    {
        self::$cache = null;
    }
}
