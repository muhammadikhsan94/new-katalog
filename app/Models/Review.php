<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    use HasFactory;

    protected $table = 'reviews';
    public $timestamps = true;

    protected $fillable = [
        'order_id', 'photo_url', 'review','rating','soft_delete', 'creator_id','updater_id','item_id'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'creator_id');
    }

    public function item()
    {
        return $this->belongsTo(Item::class, 'item_id');
    }
}
