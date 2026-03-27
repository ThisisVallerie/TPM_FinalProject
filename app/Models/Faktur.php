<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Faktur extends Model
{
    protected $fillable = [
        'invoice_number',
        'user_id',
        'category_name',
        'item_name',
        'total_bill',
        'address',
        'kode_pos'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
