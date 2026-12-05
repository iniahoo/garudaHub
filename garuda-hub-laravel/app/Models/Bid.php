<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Bid extends Model
{
    protected $fillable = [
        'project_id',
        'developer_id',
        'harga',
        'durasi',
        'proposal',
        'is_winner',
    ];

    protected function casts(): array
    {
        return [
            'harga' => 'integer',
            'durasi' => 'integer',
            'is_winner' => 'boolean',
        ];
    }

    // Relasi: penawaran dimiliki oleh satu proyek
     public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class, 'project_id');
    }

    // Relasi: penawaran dibuat oleh satu developer
    public function developer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'developer_id');
    }

    public function rating(): HasOne
    {
    return $this->hasOne(Rating::class);
    }
}
