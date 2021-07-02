<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\ExchangeRate;

class Currency extends Model
{
    //
    

    protected $fillable = ['name', 'country', 'code', 'order', 'user_id'];
    protected $table='currency';


    public function exchangeRates()
    {
        return $this->hasMany('App\Models\ExchangeRate', 'currency_id', 'id');
    }

    public function getBuyingAttribute($value)
    {
    	$exchangeRate=ExchangeRate::where('currency_id','=',$this->id)->orderBy('created_at','desc')->first();
        if(isset($exchangeRate)){ return $exchangeRate->buying;}
        else{ return 0;}
    }

    public function getSellingAttribute($value)
    {
        $exchangeRate=ExchangeRate::where('currency_id','=',$this->id)->orderBy('created_at','desc')->first();
        if(isset($exchangeRate)){ return $exchangeRate->selling;}
        else{ return 0;}
       
    }

    public function getMeanAttribute($value)
    {
        $exchangeRate=ExchangeRate::where('currency_id','=',$this->id)->orderBy('created_at','desc')->first();
        if(isset($exchangeRate)){ $mean=($exchangeRate->buying + $exchangeRate->selling)/2;
        return $mean;}
        else{ return 0;}

        
    }

}
