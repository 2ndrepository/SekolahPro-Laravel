<?php

namespace App\Models;

use App\Models\Concerns\LogsActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PostCategory extends Model
{
    use LogsActivity;

    protected $guarded = [];

    protected string $logLabelText = 'kategori berita';

    public function posts(): HasMany
    {
        return $this->hasMany(Post::class, 'category_id');
    }
}
