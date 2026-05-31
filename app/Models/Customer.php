<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $fillable = ['name', 'phone', 'address', 'balance'];

    protected $casts = [
        'balance' => 'decimal:2',
        'created_at' => 'datetime',  // <-- cast timestamps to Carbon
        'updated_at' => 'datetime',
    ];

    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}