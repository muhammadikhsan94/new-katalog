<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    public function user() {
        return $this->belongsTo(User::class, 'user_id');
    }
    public function item() {
        return $this->belongsTo(Item::class, 'item_id');
    }
    public function reviews() {
        return $this->hasMany(Review::class);
    }
    public function items() {
        return $this->hasMany(ItemOrder::class, 'order_id');
    }
    public function updater() {
        return $this->belongsTo(User::class, 'updater_id');
    }
    use HasFactory;

    protected $table = 'orders';
    public $timestamps = true;
    protected $fillable = [
        'user_id', 'status','subtotal','discount','total','pengiriman','pembayaran','soft_delete','updater_id','invoice','payment_date','payment_photo'
    ];
}
