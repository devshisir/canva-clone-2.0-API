<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Design extends Model
{
    use HasFactory, HasUuids;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'json_data',
        'lowerthird_id',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'json_data' => 'array',
        ];
    }

    /**
     * Get the lowerthird that owns the design.
     */
    public function lowerthird(): BelongsTo
    {
        return $this->belongsTo(Lowerthird::class);
    }

    /**
     * Get the user that owns this design through its lowerthird.
     */
    public function user()
    {
        return $this->lowerthird->user();
    }
}