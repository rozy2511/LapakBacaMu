<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $fillable = [
        'title',
        'author',
        'description',
        'stock',
        'available_stock',
    ];

    public function loans()
    {
        return $this->hasMany(\App\Models\Loan::class);
    }
}
