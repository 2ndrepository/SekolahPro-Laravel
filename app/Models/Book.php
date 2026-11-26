<?php

namespace App\Models;

use App\Models\Concerns\LogsActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Book extends Model
{
    use LogsActivity;

    protected $guarded = [];

    protected string $logLabelText = 'buku';

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function logName(): string
    {
        return $this->title;
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(BookCategory::class, 'category_id');
    }

    public function loans(): HasMany
    {
        return $this->hasMany(Loan::class);
    }

    public function coverUrl(): ?string
    {
        return upload_url($this->cover);
    }
}
