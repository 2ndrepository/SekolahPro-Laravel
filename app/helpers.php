<?php

use App\Models\ActivityLog;
use App\Models\AppNotification;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

if (! function_exists('setting')) {
    function setting(string $key, mixed $default = null): mixed
    {
        return Setting::get($key, $default);
    }
}

if (! function_exists('rupiah')) {
    function rupiah(float|int|string|null $value, int $decimals = 0): string
    {
        $currency = setting('currency', 'Rp');
        $value = (float) $value;
        $prefix = $value < 0 ? '-' : '';

        return $prefix.$currency.' '.number_format(abs($value), $decimals, ',', '.');
    }
}

if (! function_exists('qty')) {
    /** Format angka: 12 -> "12", 12.5 -> "12,5" */
    function qty(float|int|string|null $value): string
    {
        $value = (float) $value;
        $str = rtrim(rtrim(number_format($value, 2, ',', '.'), '0'), ',');

        return $str === '' || $str === '-' ? '0' : $str;
    }
}

if (! function_exists('tgl')) {
    function tgl(mixed $date, string $format = 'd M Y'): string
    {
        if (! $date) {
            return '-';
        }

        return \Illuminate\Support\Carbon::parse($date)->locale('id')->translatedFormat($format);
    }
}

if (! function_exists('labels')) {
    /** Ubah peta [kunci => [label, warna]] menjadi [kunci => label] untuk pilihan dropdown. */
    function labels(array $map): array
    {
        return array_map(fn ($v) => is_array($v) ? $v[0] : $v, $map);
    }
}

if (! function_exists('activity')) {
    function activity(string $action, string $description, ?Model $subject = null): void
    {
        ActivityLog::record($action, $description, $subject);
    }
}

if (! function_exists('upload_image')) {
    /** Simpan gambar langsung ke public/uploads/{dir} (tanpa perlu storage:link). */
    function upload_image(UploadedFile $file, string $dir): string
    {
        $folder = public_path('uploads/'.$dir);
        if (! is_dir($folder)) {
            mkdir($folder, 0775, true);
        }
        $name = Str::random(20).'.'.($file->guessExtension() ?: 'jpg');
        $file->move($folder, $name);

        return $dir.'/'.$name;
    }
}

if (! function_exists('upload_file')) {
    /** Simpan berkas umum (publik) ke public/uploads/{dir}. Mengembalikan [path, nama asli, ukuran, ekstensi]. */
    function upload_file(UploadedFile $file, string $dir): array
    {
        $folder = public_path('uploads/'.$dir);
        if (! is_dir($folder)) {
            mkdir($folder, 0775, true);
        }
        $original = $file->getClientOriginalName();
        $size = $file->getSize();
        $ext = strtolower($file->guessExtension() ?: $file->getClientOriginalExtension() ?: 'bin');
        $name = Str::random(20).'.'.$ext;
        $file->move($folder, $name);

        return [$dir.'/'.$name, $original, (int) $size, $ext];
    }
}

if (! function_exists('store_private')) {
    /** Simpan berkas privat di storage/app/private/{dir} (tidak bisa diakses langsung lewat URL). */
    function store_private(UploadedFile $file, string $dir): array
    {
        $folder = storage_path('app/private/'.$dir);
        if (! is_dir($folder)) {
            mkdir($folder, 0775, true);
        }
        $original = $file->getClientOriginalName();
        $size = $file->getSize();
        $ext = strtolower($file->guessExtension() ?: $file->getClientOriginalExtension() ?: 'bin');
        $name = Str::random(24).'.'.$ext;
        $file->move($folder, $name);

        return [$dir.'/'.$name, $original, (int) $size, $ext];
    }
}

if (! function_exists('private_path')) {
    function private_path(?string $path): ?string
    {
        if (! $path || str_contains($path, '..')) {
            return null;
        }
        $full = storage_path('app/private/'.$path);

        return is_file($full) ? $full : null;
    }
}

if (! function_exists('delete_private')) {
    function delete_private(?string $path): void
    {
        if ($full = private_path($path)) {
            @unlink($full);
        }
    }
}

if (! function_exists('delete_upload')) {
    function delete_upload(?string $path): void
    {
        if ($path && ! str_contains($path, '..') && is_file(public_path('uploads/'.$path))) {
            @unlink(public_path('uploads/'.$path));
        }
    }
}

if (! function_exists('upload_url')) {
    function upload_url(?string $path): ?string
    {
        return $path ? asset('uploads/'.$path) : null;
    }
}

if (! function_exists('file_size_label')) {
    function file_size_label(int $bytes): string
    {
        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 1, ',', '.').' MB';
        }

        return number_format(max(1, $bytes) / 1024, 0, ',', '.').' KB';
    }
}

if (! function_exists('icon_svg')) {
    /** Isi (inner) SVG ikon Lucide dari resources/icons. */
    function icon_svg(string $name): string
    {
        static $cache = [];
        if (! isset($cache[$name])) {
            $file = resource_path("icons/{$name}.svg");
            $svg = is_file($file) ? file_get_contents($file) : '';
            $cache[$name] = preg_match('/<svg[^>]*>(.*)<\/svg>/s', $svg, $m) ? trim($m[1]) : '<circle cx="12" cy="12" r="9"/>';
        }

        return $cache[$name];
    }
}

if (! function_exists('report_cell')) {
    function report_cell(string $type, mixed $v): string
    {
        return match ($type) {
            'num' => $v === '' || $v === null ? '' : qty($v),
            'money' => $v === '' || $v === null ? '' : rupiah($v),
            'pct' => $v === '' || $v === null ? '' : number_format((float) $v, 1, ',', '.').'%',
            'date' => $v ? tgl($v) : '',
            default => (string) $v,
        };
    }
}

if (! function_exists('next_seq')) {
    /** Nomor urut atomik (aman dari tabrakan) untuk penomoran dokumen otomatis. */
    function next_seq(string $key): int
    {
        return DB::transaction(function () use ($key) {
            DB::table('counters')->insertOrIgnore(['key' => $key, 'value' => 0]);
            $row = DB::table('counters')->where('key', $key)->lockForUpdate()->first();
            $next = ((int) $row->value) + 1;
            DB::table('counters')->where('key', $key)->update(['value' => $next]);

            return $next;
        });
    }
}

if (! function_exists('doc_number')) {
    /** Contoh: doc_number('INV', 'Y') => INV-2026-0007 ; doc_number('LOAN', 'ym') => LOAN-2611-0003 */
    function doc_number(string $prefix, string $period = 'Y', int $pad = 4): string
    {
        $p = now()->format($period);

        return sprintf('%s-%s-%0'.$pad.'d', $prefix, $p, next_seq("{$prefix}-{$p}"));
    }
}

if (! function_exists('notify')) {
    /** Kirim notifikasi dalam aplikasi ke satu atau banyak pengguna. */
    function notify(User|iterable|int|null $users, string $title, ?string $body = null, ?string $url = null, string $icon = 'bell', string $tone = 'emerald'): void
    {
        if ($users === null) {
            return;
        }
        $ids = [];
        foreach (is_iterable($users) ? $users : [$users] as $u) {
            $ids[] = $u instanceof User ? $u->id : (int) $u;
        }
        $now = now();
        foreach (array_unique(array_filter($ids)) as $id) {
            AppNotification::create(['user_id' => $id, 'title' => $title, 'body' => $body, 'url' => $url, 'icon' => $icon, 'tone' => $tone]);
        }
    }
}

if (! function_exists('notify_roles')) {
    function notify_roles(array|string $roles, string $title, ?string $body = null, ?string $url = null, string $icon = 'bell', string $tone = 'emerald'): void
    {
        $roles = (array) $roles;
        $ids = User::query()->where('is_active', true)->whereIn('role', array_unique([...$roles, 'admin']))->pluck('id');
        notify($ids, $title, $body, $url, $icon, $tone);
    }
}

if (! function_exists('clean_html')) {
    /** Bersihkan HTML dari editor teks kaya: hanya tag aman, atribut dibatasi. */
    function clean_html(?string $html): string
    {
        if ($html === null || trim($html) === '') {
            return '';
        }
        $allowed = '<p><br><strong><b><em><i><u><s><ul><ol><li><h2><h3><h4><blockquote><a><img><table><thead><tbody><tr><th><td><hr><span><div><figure><figcaption>';
        $html = preg_replace('#<(script|style|iframe|object|embed)\b.*?</\1>#is', '', $html);
        $html = strip_tags($html, $allowed);

        return preg_replace_callback('/<(\/?)([a-z0-9]+)([^>]*)>/i', function ($m) {
            [$all, $slash, $tag, $attrs] = $m;
            if ($slash) {
                return "</{$tag}>";
            }
            $keep = '';
            if (strtolower($tag) === 'a' && preg_match('/href\s*=\s*"([^"]*)"/i', $attrs, $h) && preg_match('#^(https?://|mailto:|tel:|/|\#)#i', trim($h[1]))) {
                $keep = ' href="'.e($h[1]).'" rel="noopener"';
                if (preg_match('#^https?://#i', $h[1])) {
                    $keep .= ' target="_blank"';
                }
            }
            if (strtolower($tag) === 'img' && preg_match('/src\s*=\s*"([^"]*)"/i', $attrs, $s) && preg_match('#^(https?://|/)#i', trim($s[1]))) {
                $keep = ' src="'.e($s[1]).'"'.(preg_match('/alt\s*=\s*"([^"]*)"/i', $attrs, $a) ? ' alt="'.e($a[1]).'"' : ' alt=""');
            }

            return "<{$tag}{$keep}>";
        }, $html);
    }
}

if (! function_exists('terbilang')) {
    function terbilang(int|float $n): string
    {
        $n = (int) abs(floor($n));
        $w = ['', 'satu', 'dua', 'tiga', 'empat', 'lima', 'enam', 'tujuh', 'delapan', 'sembilan', 'sepuluh', 'sebelas'];
        if ($n < 12) {
            return $w[$n];
        }
        if ($n < 20) {
            return terbilang($n - 10).' belas';
        }
        if ($n < 100) {
            return trim(terbilang(intdiv($n, 10)).' puluh '.terbilang($n % 10));
        }
        if ($n < 200) {
            return trim('seratus '.terbilang($n - 100));
        }
        if ($n < 1000) {
            return trim(terbilang(intdiv($n, 100)).' ratus '.terbilang($n % 100));
        }
        if ($n < 2000) {
            return trim('seribu '.terbilang($n - 1000));
        }
        if ($n < 1000000) {
            return trim(terbilang(intdiv($n, 1000)).' ribu '.terbilang($n % 1000));
        }
        if ($n < 1000000000) {
            return trim(terbilang(intdiv($n, 1000000)).' juta '.terbilang($n % 1000000));
        }

        return trim(terbilang(intdiv($n, 1000000000)).' miliar '.terbilang($n % 1000000000));
    }
}

if (! function_exists('wa_link')) {
    function wa_link(?string $phone, string $text = ''): string
    {
        $p = preg_replace('/\D+/', '', (string) $phone);
        if (str_starts_with($p, '0')) {
            $p = '62'.substr($p, 1);
        }

        return 'https://wa.me/'.$p.($text !== '' ? '?text='.rawurlencode($text) : '');
    }
}

if (! function_exists('gender_label')) {
    function gender_label(?string $g): string
    {
        return $g === 'P' ? 'Perempuan' : ($g === 'L' ? 'Laki-laki' : '-');
    }
}

if (! function_exists('excerpt')) {
    function excerpt(?string $html, int $limit = 160): string
    {
        return Str::limit(trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags((string) $html)))), $limit);
    }
}
