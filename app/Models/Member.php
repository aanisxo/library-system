<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    //So forms can save data
    protected $guarded = [];

    public function borrowings()
    {
        return $this->hasMany(Borrowing::class);
    }
}
