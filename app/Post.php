<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    protected $fillable=['title','post','image','user_photo','user_name','user_id','status','thumbs','love','surprise','laough'];
}
