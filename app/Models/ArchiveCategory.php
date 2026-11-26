<?php

namespace App\Models;

use App\Models\Concerns\LogsActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ArchiveCategory extends Model
{
    use LogsActivity;

    protected $guarded = [];

    protected string $logLabelText = 'kategori arsip';

    public function archives(): HasMany
    {
        return $this->hasMany(Archive::class, 'category_id');
    }
}
