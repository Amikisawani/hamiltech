<?php

namespace App\Models;

use App\Enums\InquiryStatus;
use Illuminate\Database\Eloquent\Model;

class Commande extends Model
{
    protected $fillable = [
        'nom',
        'email',
        'telephone',
        'entreprise',
        'service',
        'budget',
        'project_type',
        'message',
        'status',
        'ip_address',
        'user_agent',
        'read_at',
    ];

    protected function casts(): array
    {
        return [
            'status' => InquiryStatus::class,
            'read_at' => 'datetime',
        ];
    }

    public function markRead(): void
    {
        if ($this->read_at === null) {
            $this->forceFill([
                'read_at' => now(),
                'status' => $this->status === InquiryStatus::New ? InquiryStatus::Read : $this->status,
            ])->save();
        }
    }
}
