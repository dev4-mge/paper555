<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class COnfirmUser extends Model
{
    protected $fillable=['name','phone','password'];
}
