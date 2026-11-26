<?php

namespace App\Models;

use App\Models\Concerns\LogsActivity;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Post extends Model
{
    use LogsActivity;

    public const TYPES = ['berita' => 'Berita', 'pengumuman' => 'Pengumuman', 'artikel' => 'Artikel'];

    public const STATUSES = ['draft' => ['Draft', 'slate'], 'published' => ['Terbit', 'emerald']];

    protected $guarded = [];

    protected string $logLabelText = 'tulisan';

    protected function casts(): array
    {
        return ['published_at' => 'datetime', 'is_featured' => 'boolean'];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(PostCategory::class, 'category_id');
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    /** Hanya yang berstatus terbit dan tanggal terbitnya sudah tiba. */
    public function scopePublished(Builder $q): Builder
    {
        return $q->where('status', 'published')->where(fn ($w) => $w->whereNull('published_at')->orWhere('published_at', '<=', now()));
    }

    public function coverUrl(): ?string
    {
        return upload_url($this->cover);
    }

    public function url(): string
    {
        return route('news.show', $this->slug);
    }

    public function readMinutes(): int
    {
        return max(1, (int) ceil(str_word_count(strip_tags((string) $this->content)) / 200));
    }
}
