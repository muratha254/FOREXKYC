<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Customer extends Model
{
    //
    use SoftDeletes;
    protected $fillable=['first_name', 'middle_name', 'last_name', 'email', 'phone', 'occupation', 'address', 'comment','user_id','picture','local','last_kyc','kyc_user','kyc_status'];
    protected $table='customers';
    public function forexes(){
        return $this->hasMany('App\Models\Forex', 'customer_id', 'id');
    }
    public function transfers(){
        return $this->hasMany('App\Models\Transfer', 'customer_id', 'id');
    }
    public function idDocuments(){
        return $this->hasMany('App\Models\IDDocument', 'customer_id', 'id');
    }
    public function user(){
        return $this->hasOne('App\User', 'id', 'user_id')->withDefault(['name'=>'']);
    }
    public function kycUser(){
        return $this->hasOne('App\User', 'id', 'kyc_user')->withDefault(['name'=>'']);
    }

    public function getNameAttribute($value)
    {
        return $this->first_name.' '.$this->middle_name.' '.$this->last_name;
    }

    public function getHasIdAttribute($value)
    {
        return $this->idDocuments()->first()??false;
    }
    
}
