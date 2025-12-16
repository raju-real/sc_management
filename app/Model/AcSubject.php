<?php

namespace App\Model;

use App\Scopes\Live;
use Illuminate\Database\Eloquent\Model;

class AcSubject extends Model
{
    protected $table = 'ac_subjects';
    protected $guarded = [];
    protected $appends = ['type_name','info_type_name','religion_name'];

    protected static function boot()
    {
        parent::boot();
        static::addGlobalScope(new Live());
    }
    public function scopeActive($query){
        return $query->where('status', 1);
    }

    public function class(){
        return $this->belongsTo(AcClass::class,'class_id','id');
    }
    public function department(){
        return $this->belongsTo(AcDepartment::class,'department_id','id');
    }

    public function getTypeNameAttribute(){
        $typeName = "";
        if($this->type == 1){
            $typeName = "Theory";
        }elseif($this->type == 2){
            $typeName = "Practical";
        }elseif($this->type == 3){
            $typeName = "Ict";
        }elseif($this->type == 4){
            $typeName = "Viva";
        }elseif($this->type == 5){
            $typeName = "Term Paper";
        }
        return $typeName;
    }

    public function getInfoTypeNameAttribute(){
        $infoTypeName = "";
        if($this->info_type == 1){
            $infoTypeName = "Compulsory";
        }elseif($this->info_type == 2){
            $infoTypeName = "Optional";
        }elseif($this->info_type == 3){
            $infoTypeName = "Elective";
        }

        return $infoTypeName;
    }

    public function getReligionNameAttribute(){
        $religionName = "";
        if($this->religion_id == 0){
            $religionName = "All";
        }elseif($this->religion_id == 1){
            $religionName = "Islam";
        }elseif($this->religion_id == 2){
            $religionName = "Hinduism";
        }elseif($this->religion_id == 3){
            $religionName = "Buddhism";
        }elseif($this->religion_id == 4){
            $religionName = "Christianity";
        }
        return $religionName;
    }
}
