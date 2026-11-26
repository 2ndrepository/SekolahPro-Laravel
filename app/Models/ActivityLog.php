<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ActivityLog extends Model
{
    /** Dibungkam sementara saat seeding agar log tidak dibanjiri. */
    public static bool $muted = false;

    protected $guarded = [];

    public const ACTIONS = [
        'login' => ['Login', 'sky'],
        'logout' => ['Logout', 'slate'],
        'create' => ['Tambah', 'emerald'],
        'update' => ['Ubah', 'amber'],
        'delete' => ['Hapus', 'rose'],
        'approve' => ['Setuju', 'emerald'],
        'reject' => ['Tolak', 'rose'],
        'import' => ['Import', 'violet'],
        'export' => ['Ekspor', 'sky'],
        'payment' => ['Pembayaran', 'teal'],
        'ppdb' => ['PPDB', 'indigo'],
        'other' => ['Lainnya', 'slate'],
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public static function record(string $action, string $description, ?Model $subject = null): void
    {
        if (static::$muted) {
            return;
        }
        try {
            static::create([
                'user_id' => auth()->id(),
                'action' => $action,
                'subject_type' => $subject ? class_basename($subject) : null,
                'subject_id' => $subject?->getKey(),
                'description' => mb_substr($description, 0, 250),
                'ip_address' => request()?->ip(),
            ]);
        } catch (\Throwable) {
            // pencatatan log tidak boleh mengganggu proses utama
        }
    }

    public function actionLabel(): string
    {
        return self::ACTIONS[$this->action][0] ?? ucfirst($this->action);
    }

    public function actionColor(): string
    {
        return self::ACTIONS[$this->action][1] ?? 'slate';
    }
}
