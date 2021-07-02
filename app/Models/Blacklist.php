<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Blacklist extends Model
{
    //
    protected $fillable=['Blacklist_ID', 'Name1', 'Name2', 'ID_NUM', 'Phone1', 'ALIAS1', 'ALIAS2', 'ALIAS3', 'DOB', 'Country', 'List', 'Memo','local'];
    protected $table='blacklists';
    
}
