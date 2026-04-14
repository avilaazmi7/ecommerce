<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    protected $table = 'kategori';

    protected $primaryKey = 'ID';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = ['ID', 'nama'];

    // otomatis format nama
    public function setNamaAttribute($value)
    {
        $this->attributes['nama'] = ucfirst(strtolower($value));
    }

    public function getRouteKeyName()
    {
        return 'ID';
    }
}
