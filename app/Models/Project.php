<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = [
        'vendor_id',
        'nilai',
        'status',
        'tanggal_selesai'
    ];

    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }
}
