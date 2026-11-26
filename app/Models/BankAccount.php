<?php

namespace App\Models;

use App\Models\Concerns\LogsActivity;
use Illuminate\Database\Eloquent\Model;

class BankAccount extends Model
{
    use LogsActivity;

    protected $guarded = [];

    protected string $logLabelText = 'rekening';

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function logName(): string
    {
        return $this->bank_name.' '.$this->account_number;
    }

    public function label(): string
    {
        return "{$this->bank_name} {$this->account_number} a.n. {$this->account_holder}";
    }
}
