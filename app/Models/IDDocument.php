<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class IDDocument extends Model
{
    
    use SoftDeletes;
    protected $fillable=['customer_id', 'type', 'number', 'scan','user_id','local'];
    protected $table='id_documents';
    public function customer(){
        return $this->hasOne('App\Models\Customer', 'id', 'customer_id');
    }
    public function user(){
        return $this->hasOne('App\User', 'id', 'user_id');
    }
}
    