<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Suspicious extends Model
{
    
    use SoftDeletes;
    protected $fillable=['transfer_id', 'forex_id', 'reason', 'user_id', 'resolution', 'removed_by', 'remove_date','local'];
    protected $table='suspicious';
    public function transfer(){
        return $this->hasOne('App\Models\Transfer', 'id', 'transfer_id');
    }
    public function forex(){
        return $this->hasOne('App\Models\Forex', 'id', 'forex_id');
    }
    public function user(){
        return $this->hasOne('App\User', 'id', 'user_id');
    }
    public function removedBy(){
        return $this->hasOne('App\User', 'id', 'removed_by');
    }
    
}
