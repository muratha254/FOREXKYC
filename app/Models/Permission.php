<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Permission extends Model
{
    //
    use SoftDeletes;
    protected $fillable=['create_customer', 'edit_customer', 'delete_customer', 'create_transaction', 'edit_transaction', 'delete_transaction', 'generate_excel_reports', 'mark_as_suspicious', 'branch_permissions', 'user_permissions', 'branches','user_id','local'];
    protected $table='permissions';
    
    
    public function user(){
        return $this->hasOne('App\User', 'id', 'user_id');
    }


}
