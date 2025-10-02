<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Forex extends Model
{
    
    use SoftDeletes;

    protected $fillable=['branch_id', 'customer_id', 'date', 'time', 'type', 'from_currency', 'from_amount', 'to_currency', 'to_amount', 'comments', 'user_id','local'];
    protected $table='forexes';

    public function customer(){
        return $this->hasOne('App\Models\Customer', 'id', 'customer_id')->withDefault(['name'=>'Deleted content']);
    }
    public function branch(){
        return $this->hasOne('App\Models\Branch', 'id', 'branch_id');
    }
    public function fromCurrency(){
        return $this->hasOne('App\Models\Currency', 'id', 'from_currency')->withDefault(['code' => 'N/A', 'name' => 'Unknown Currency']);
    }
    public function toCurrency(){
        return $this->hasOne('App\Models\Currency', 'id', 'to_currency')->withDefault(['code' => 'N/A', 'name' => 'Unknown Currency']);
    }
    public function user(){
        return $this->hasOne('App\User', 'id', 'user_id')->withDefault(['name'=>'']);
    }
    public function suspicious(){
        return $this->hasOne('App\Models\Suspicious', 'forex_id', 'id');
    }

}
