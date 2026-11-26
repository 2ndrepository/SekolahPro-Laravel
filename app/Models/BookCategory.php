<?php

namespace App\Models;

use App\Models\Concerns\LogsActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BookCategory extends Model
{
    use LogsActivity;

    protected $guarded = [];

    protected string $logLabelText = 'kategori buku';

    public function books(): HasMany
    {
        return $this->hasMany(Book::class, 'category_id');
    }
}
