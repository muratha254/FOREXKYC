<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExchangeRate extends Model
{
    //
    protected $fillable = ['currency_id', 'buying', 'selling', 'mean', 'user_id'];
    protected $table='exchange_rate';

    public function currency()
    {
        return $this->hasOne('App\Models\Currency', 'id', 'currency_id');
    }
    public function user()
    {
        return $this->hasOne('App\User', 'id', 'user_id');
    }
    
}
