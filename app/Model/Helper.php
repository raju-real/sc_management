<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Helper extends Model
{
    public static function religions(): array
    {
        return [
          ['id'=>1,'name'=>'Islam'],
          ['id'=>2,'name'=>'Hinduism'],
          ['id'=>3,'name'=>'Buddhism'],
          ['id'=>4,'name'=>'Christianity']
        ];
    }
}
