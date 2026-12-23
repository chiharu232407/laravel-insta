<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CategoryPost extends Model
{
    protected $table = 'category_post';
    // テーブルは複数形にしないといけないけど単数系でも大丈夫だよということ

    protected $fillable = ['category_id', 'post_id'];
    // 投稿にカテゴリーを付けるときに、category_id と post_id をまとめて入れるために書きます。

    public $timestamps = false;
    // タイムスタンプのエラーを避けるためにある

    // this relationship will go the name of the category
    // 1 to many inverse relationship
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function post()
    {
        return $this->belongsTo(Post::class);
    }
}
