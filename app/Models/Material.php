<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Material extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'category_id',
        'name',
        'opening_balance',
        'internal_material_id'
    ];
    
    protected $appends = ['current_balance'];

    // RELATIONSHIPS
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function transactions()
    {
        return $this->hasMany(MaterialTransaction::class); // Updated
    }

    // === ACCESSOR: Current Balance ===
    public function getCurrentBalanceAttribute()
    {
        $inward = $this->transactions()
            ->where('quantity', '>', 0)
            ->sum('quantity');

        $outward = $this->transactions()
            ->where('quantity', '<', 0)
            ->sum('quantity');

        return $this->opening_balance + $inward + $outward;
    }
}