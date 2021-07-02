<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Branch extends Model
{
  
    use SoftDeletes;
    protected $fillable=['name', 'location', 'tel', 'email', 'opening_hours','local'];
    protected $table='branches';
    public function forexes(){
        return $this->hasMany('App\Models\Forex', 'branch_id', 'id');
    }
    public function transfers(){
        return $this->hasMany('App\Models\Transfer', 'branch_id', 'id');
    }
}
