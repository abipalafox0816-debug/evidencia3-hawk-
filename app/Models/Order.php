<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $table = 'orders';

    protected $fillable = [
        'user_id',
        'producto_nombre',
        'precio_unitario',
        'cantidad',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function historyb()
    {
        return $this->hasMany(Historyb::class);
    }
}