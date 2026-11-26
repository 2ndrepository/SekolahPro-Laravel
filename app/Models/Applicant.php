<?php

namespace App\Models;

use App\Models\Concerns\LogsActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Applicant extends Model
{
    use LogsActivity;

    public const STATUSES = [
        'draft' => ['Draft', 'slate'],
        'submitted' => ['Menunggu Verifikasi', 'sky'],
        'revision' => ['Perlu Perbaikan', 'amber'],
        'verified' => ['Terverifikasi', 'indigo'],
        'rejected' => ['Ditolak', 'rose'],
        'accepted' => ['Diterima', 'emerald'],
        'waitlist' => ['Cadangan', 'orange'],
        'declined' => ['Tidak Diterima', 'rose'],
        'enrolled' => ['Sudah Daftar Ulang', 'teal'],
        'withdrawn' => ['Mengundurkan Diri', 'slate'],
    ];

    /** Status yang memakan kursi kuota. */
    public const SEAT_STATUSES = ['accepted', 'enrolled'];

    public const LEVELS = [
        'none' => ['Tidak ada', 0],
        'sekolah' => ['Sekolah', 2],
        'kecamatan' => ['Kecamatan', 3],
        'kabupaten' => ['Kabupaten/Kota', 5],
        'provinsi' => ['Provinsi', 8],
        'nasional' => ['Nasional', 10],
        'internasional' => ['Internasional', 12],
    ];

    public const INCOMES = ['< Rp 1 juta', 'Rp 1 - 3 juta', 'Rp 3 - 5 juta', 'Rp 5 - 10 juta', '> Rp 10 juta'];

    protected $guarded = [];

    protected string $logLabelText = 'pendaftar PPDB';

    protected function casts(): array
    {
        return [
            'birth_date' => 'date',
            'avg_score' => 'decimal:2', 'test_score' => 'decimal:2', 'final_score' => 'decimal:2', 'distance_km' => 'decimal:2',
            'submitted_at' => 'datetime', 'verified_at' => 'datetime', 'decided_at' => 'datetime', 'enrolled_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function year(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class, 'academic_year_id');
    }

    public function batch(): BelongsTo
    {
        return $this->belongsTo(PpdbBatch::class, 'batch_id');
    }

    public function track(): BelongsTo
    {
        return $this->belongsTo(PpdbTrack::class, 'track_id');
    }

    public function major(): BelongsTo
    {
        return $this->belongsTo(Major::class);
    }

    public function major2(): BelongsTo
    {
        return $this->belongsTo(Major::class, 'major2_id');
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function documents(): HasMany
    {
        return $this->hasMany(ApplicantDocument::class);
    }

    public function histories(): HasMany
    {
        return $this->hasMany(ApplicantHistory::class)->latest('id');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status][0] ?? $this->status;
    }

    public function statusTone(): string
    {
        return self::STATUSES[$this->status][1] ?? 'slate';
    }

    /** Status yang tampak oleh pendaftar: hasil seleksi disembunyikan sampai diumumkan. */
    public function publicStatus(): string
    {
        if (in_array($this->status, ['accepted', 'waitlist', 'declined'], true) && ! $this->batch?->is_announced) {
            return 'verified';
        }

        return $this->status;
    }

    public function isEditable(): bool
    {
        return in_array($this->status, ['draft', 'revision'], true);
    }

    public function photoUrl(): ?string
    {
        return upload_url($this->photo);
    }

    public function levelLabel(): string
    {
        return self::LEVELS[$this->achievement_level][0] ?? '-';
    }

    public function initials(): string
    {
        $parts = preg_split('/\s+/', trim($this->full_name));

        return mb_strtoupper(mb_substr($parts[0] ?? '?', 0, 1).mb_substr($parts[1] ?? '', 0, 1));
    }

    /** Kelengkapan formulir (persen) untuk progress di portal. */
    public function completeness(): int
    {
        $fields = ['full_name', 'nisn', 'nik', 'gender', 'birth_place', 'birth_date', 'religion', 'address', 'village', 'district', 'city', 'phone',
            'school_origin', 'school_grad_year', 'avg_score', 'father_name', 'mother_name', 'parent_phone', 'track_id', 'major_id'];
        $filled = collect($fields)->filter(fn ($f) => filled($this->{$f}))->count();

        return (int) round($filled / count($fields) * 100);
    }

    /** Nilai akhir seleksi = bobot rapor & tes + bonus prestasi. */
    public function computeScore(): float
    {
        $wr = (float) setting('ppdb_weight_rapor', 60);
        $wt = (float) setting('ppdb_weight_test', 40);
        $rapor = (float) $this->avg_score;
        if ($this->test_score === null) {
            $base = $rapor;
        } else {
            $total = max(1, $wr + $wt);
            $base = ($rapor * $wr + (float) $this->test_score * $wt) / $total;
        }

        return round($base + (self::LEVELS[$this->achievement_level][1] ?? 0), 2);
    }
}
