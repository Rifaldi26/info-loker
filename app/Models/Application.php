<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Application extends Model
{
    public const STATUSES = ['Dikirim', 'Diproses', 'Wawancara', 'Diterima', 'Ditolak'];

    protected $fillable = ['vacancy_id', 'user_id', 'cover_letter', 'cv_path', 'status', 'note'];

    public function vacancy(): BelongsTo
    {
        return $this->belongsTo(Vacancy::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** Warna badge Bootstrap per status. */
    public function getBadgeAttribute(): string
    {
        return match ($this->status) {
            'Diproses' => 'info',
            'Wawancara' => 'warning',
            'Diterima' => 'success',
            'Ditolak' => 'danger',
            default => 'secondary',
        };
    }
}
