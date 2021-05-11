<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    protected $fillable=['user_id','post_id','comment','user_name','thumps','laough','love','surprice'];
}
