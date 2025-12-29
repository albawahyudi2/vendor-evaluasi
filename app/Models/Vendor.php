<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vendor extends Model
{
    protected $fillable = ['nama_vendor', 'aktif'];

    public function projects()
    {
        return $this->hasMany(Project::class);
    }
}
