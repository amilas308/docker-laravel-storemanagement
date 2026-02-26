<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    //
    protected $fillable = [
        'name', 
        'code', 
        'quantity',
        'department_id',
        'description'
    ];
    public function transactions(){
        return $this->hasMany(Transaction::class);

    }
}
