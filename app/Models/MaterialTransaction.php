<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MaterialTransaction extends Model
{
    use HasFactory;

    protected $table = 'material_transactions'; 
    protected $fillable = [
        'internal_inward_id',
        'material_id',
        'transaction_date',
        'quantity'
    ];

    protected $dates = ['transaction_date'];

    // === AUTO-GENERATE internal_inward_id ===
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($txn) {
            if (empty($txn->internal_inward_id)) {
                $nextId = static::max('id') + 1;
                $txn->internal_inward_id = 'TXN-' . str_pad($nextId, 6, '0', STR_PAD_LEFT);
            }
        });
    }

    // RELATIONSHIP 
    public function material()
    {
        return $this->belongsTo(Material::class);
    }
}