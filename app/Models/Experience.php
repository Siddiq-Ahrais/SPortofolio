<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Experience extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'company',
        'role',
        'start_date',
        'end_date',
        'description',
        'sort_order',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date'   => 'date',
            'sort_order' => 'integer',
        ];
    }

    /**
     * Check if this is a current/ongoing position.
     */
    public function isCurrent(): bool
    {
        return is_null($this->end_date);
    }

    /**
     * Scope: ordered by sort_order ascending.
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order', 'asc');
    }

    /**
     * Scope: ordered chronologically (newest first).
     */
    public function scopeChronological($query)
    {
        return $query->orderBy('start_date', 'desc');
    }
}
