<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    # to get the info of the owner of the comment
    # 1 to many inverse
    #ユーザーは多くのコメントを持てる
    # comment -> user
    public function user()
    {
        return $this->belongsTo(User::class)->withTrashed();
    }

}
