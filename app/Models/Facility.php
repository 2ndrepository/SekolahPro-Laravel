<?php

namespace App\Models;

use App\Models\Concerns\LogsActivity;
use Illuminate\Database\Eloquent\Model;

class Facility extends Model
{
    use LogsActivity;

    protected $guarded = [];

    protected string $logLabelText = 'fasilitas';

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function imageUrl(): ?string
    {
        return upload_url($this->image);
    }
}
