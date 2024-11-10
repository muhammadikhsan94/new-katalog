<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    public function Order() {
        return $this->hasMany(Order::class);
    }
    public function Cart() {
        return $this->hasMany(Cart::class);
    }
    public function variants() {
        return $this->hasMany(ItemVariant::class);
    }
    public function ItemOrder() {
        return $this->hasMany(ItemOrder::class, 'item_id');
    }
    public function category() {
        return $this->belongsTo(Categories::class, 'category_id');
    }
    use HasFactory;

    protected $table = 'items';
    public $timestamps = true;

    protected $fillable = [
        'photo', 'name', 'description', 'category_id', 'soft_delete', 'creator_id','stock','price','reviewer','rating','sold'
    ];
}
