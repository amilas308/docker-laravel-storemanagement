<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    //
    protected $fillable = [
        'item_id',
        'department_id',
        'quantity',
        'type',
        'description'
    ];
    public function item(){
        return $this->belongsTo(Item::class);
    }
    public function department(){
        return $this->belongsTo(Department::class);
    }
}
