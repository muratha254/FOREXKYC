<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransferProvider extends Model
{
    //
    protected $fillable=['name','description','phone','email'];
    protected $table='transfer_providers';
}
