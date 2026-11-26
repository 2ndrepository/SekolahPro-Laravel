<?php

namespace App\Models;

use App\Models\Concerns\LogsActivity;
use Illuminate\Database\Eloquent\Model;

class Slider extends Model
{
    use LogsActivity;

    protected $guarded = [];

    protected string $logLabelText = 'slider';

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function imageUrl(): ?string
    {
        return upload_url($this->image);
    }
}
