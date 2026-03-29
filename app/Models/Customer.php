<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use App\Models\Order;

class Customer extends Authenticatable
{
    use HasFactory;

    protected $fillable = ['name','email','phone','address','city','zip','state','country','password','photo','token','status'];

    /**
     * Get the orders for the customer.
     */
    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}