<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ItemOrder extends Model
{
    use HasFactory;

    protected $table = 'item_orders';
    public $timestamps = true;
    protected $fillable = [
        'item_id', 'order_id', 'quantity','harga','ukuran','soft_delete'
    ];

    public function item()
    {
        return $this->belongsTo(Item::class, 'item_id');
    }
}
