<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Lowerthird extends Model
{
    use HasFactory, HasUuids;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'description',
        'parent_id',
        'parent_type',
    ];

    /**
     * Get the parent model (brand or folder).
     */
    public function parent(): MorphTo
    {
        return $this->morphTo();
    }

    /**
     * Get the designs for the lowerthird.
     */
    public function designs(): HasMany
    {
        return $this->hasMany(Design::class);
    }

    /**
     * Get the user that owns this lowerthird through its parent.
     */
    public function user()
    {
        return $this->parent->user();
    }
}