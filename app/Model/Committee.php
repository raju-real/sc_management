<?php

namespace App\Model;

use App\Scopes\Live;
use Illuminate\Database\Eloquent\Model;

class Committee extends Model
{
    protected $table = "committees";
    protected $guarded = [];

    protected static function boot()
    {
        parent::boot();
        static::addGlobalScope(new Live());
    }

    public function scopeActive($query){
        return $query->where('status', 1);
    }

    public function members()
    {
        return $this->hasMany(CommitteeMember::class,'committee_id','id');
    }
}
