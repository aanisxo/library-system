<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Borrowing extends Model
{
    ///So forms can save data
    protected $guarded = [];
    
    public function book() { return $this->belongsTo(Book::class); }
    public function member() { return $this->belongsTo(Member::class); }

}
