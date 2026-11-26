<?php

namespace App\Models;

use App\Models\Concerns\LogsActivity;
use Illuminate\Database\Eloquent\Model;

class SeoRedirect extends Model
{
    use LogsActivity;

    protected $guarded = [];

    protected string $logLabelText = 'pengalihan URL';

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function logName(): string
    {
        return $this->from_path;
    }
}
