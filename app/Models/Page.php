<?php

namespace App\Models;

use App\Models\Concerns\LogsActivity;
use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    use LogsActivity;

    protected $guarded = [];

    protected string $logLabelText = 'halaman';

    protected function casts(): array
    {
        return ['is_published' => 'boolean', 'show_in_menu' => 'boolean'];
    }

    public function imageUrl(): ?string
    {
        return upload_url($this->image);
    }

    public function url(): string
    {
        return route('page.show', $this->slug);
    }
}
