<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Document extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'type',
        'subject',
        'grade',
        'topic',
        'time_allocation',
        'learning_model',
        'content',
    ];

    protected function casts(): array
    {
        return [
            'type' => 'string',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getTypeLabelAttribute(): string
    {
        return match ($this->type) {
            'rpp'       => 'RPP',
            'modul_ajar' => 'Modul Ajar',
            default     => strtoupper($this->type),
        };
    }
}
