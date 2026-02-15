<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ItemVariant extends Model
{
    use HasFactory;

    protected $table = 'item_variants';
    public $timestamps = true;

    protected $fillable = [
        'item_id', 'name', 'price', 'stock',
    ];

    public function item()
    {
        return $this->belongsTo(Item::class, 'item_id');
    }
}
