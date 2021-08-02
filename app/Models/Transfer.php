<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Transfer extends Model
{
    
    use SoftDeletes;
    protected $fillable=['branch_id', 'customer_id', 'transfer_provider', 'number', 'type', 'amount', 'date', 'time', 'sending_to_address', 'sending_to_phone', 'sending_to_email', 'receiving_from_address', 'receiving_from_phone', 'receiving_from_email', 'source_of_funds', 'purpose_of_transfer', 'relationship', 'supporting_evidence', 'comments','sending_to_name','receiving_from_name', 'user_id','local','country','operator'];
    protected $table='transfers';

    public function customer(){
        return $this->hasOne('App\Models\Customer', 'id', 'customer_id')->withDefault(['name'=>'Deleted content']);
    }
    public function branch(){
        return $this->hasOne('App\Models\Branch', 'id', 'branch_id');
    }
    public function user(){
        return $this->hasOne('App\User', 'id', 'user_id')->withDefault(['name'=>'']);
    }
    public function suspicious(){
        return $this->hasOne('App\Models\Suspicious', 'transfer_id','id');
    }

}

   