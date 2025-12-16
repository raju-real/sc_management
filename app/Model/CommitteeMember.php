<?php

namespace App\Model;

use App\Scopes\Live;
use Illuminate\Database\Eloquent\Model;

class CommitteeMember extends Model
{
    protected $table = 'committee_members';
    protected $guarded = [];

    protected static function boot()
    {
        parent::boot();
        static::addGlobalScope(new Live());
    }

    public function scopeActive($query){
        return $query->where('status', 1);
    }

    public function committee(){
        return $this->belongsTo(Committee::class,'committee_id','id');
    }

    public function designation(){
        return $this->belongsTo(CommitteeDesignation::class,'designation_id','id');
    }
}
