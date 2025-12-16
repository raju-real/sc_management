<?php

namespace App\Model;

use App\Scopes\Live;
use Illuminate\Database\Eloquent\Model;

class AcSection extends Model
{
    protected $table = 'ac_sections';
    protected $guarded = [];
    protected static function boot()
    {
        parent::boot();
        static::addGlobalScope(new Live());
    }
    public function scopeActive($query){
        return $query->where('status', 1);
    }
}
