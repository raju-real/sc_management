<?php

namespace App\Model;

use App\Scopes\Live;
use Illuminate\Database\Eloquent\Model;

class StaffMember extends Model
{
    protected $table = "staff_members";
    protected $guarded = [];

    protected static function boot()
    {
        parent::boot();
        static::addGlobalScope(new Live);
    }

    public function scopeActive($query){
        return $query->where('status', 1);
    }

    public function designation(){
        return $this->belongsTo(StaffDesignation::class,'designation_id','id');
    }
}
