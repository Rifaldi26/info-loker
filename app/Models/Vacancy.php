<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Vacancy extends Model
{
    public const TYPES = ['Full-time', 'Part-time', 'Magang', 'Kontrak', 'Freelance'];

    protected $fillable = [
        'company_id', 'title', 'location', 'type', 'salary_min', 'salary_max',
        'description', 'requirements', 'deadline', 'status',
    ];

    protected function casts(): array
    {
        return ['deadline' => 'date'];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function applications(): HasMany
    {
        return $this->hasMany(Application::class);
    }

    /** Lowongan yang tampil publik: dibuka, belum lewat deadline, perusahaan terverifikasi. */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'open')
            ->whereDate('deadline', '>=', today())
            ->whereHas('company', fn ($c) => $c->where('is_verified', true));
    }

    public function isOpen(): bool
    {
        return $this->status === 'open'
            && $this->deadline->gte(today())
            && $this->company->is_verified;
    }

    public function getDaysLeftAttribute(): int
    {
        return (int) today()->diffInDays($this->deadline, false);
    }

    public function getSalaryRangeAttribute(): string
    {
        $fmt = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.');

        return match (true) {
            $this->salary_min && $this->salary_max => $fmt($this->salary_min) . ' - ' . $fmt($this->salary_max),
            (bool) $this->salary_min => 'Mulai ' . $fmt($this->salary_min),
            (bool) $this->salary_max => 'Hingga ' . $fmt($this->salary_max),
            default => 'Dirahasiakan',
        };
    }
}
