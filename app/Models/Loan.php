<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Loan extends Model
{
    protected $fillable = [
        'user_id',
        'book_id',
        'borrow_date',
        'due_date',
        'return_date',
        'status',
    ];

    protected $casts = [
        'borrow_date' => 'datetime',
        'due_date' => 'datetime',
        'return_date' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }

    public function book()
    {
        return $this->belongsTo(\App\Models\Book::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Accessor: Cek Apakah Terlambat
    |--------------------------------------------------------------------------
    */
    public function getIsLateAttribute()
    {
        return is_null($this->return_date)
            && now()->greaterThan($this->due_date);
    }
}
