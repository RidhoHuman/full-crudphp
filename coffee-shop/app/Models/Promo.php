<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Promo extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'image',
        'discount_percentage',
        'valid_until',
        'is_active',
    ];

    protected $casts = [
        'valid_until' => 'date',
        'is_active' => 'boolean',
    ];

    public function isValid()
    {
        return $this->is_active && $this->valid_until >= Carbon::today();
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)
                     ->where('valid_until', '>=', Carbon::today());
    }
}
