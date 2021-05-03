<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Vipuser extends Model
{
    protected $fillable=['full_name','image','phone','email','plan','date','bkash_number','trans_id','password','ratings'];
}
