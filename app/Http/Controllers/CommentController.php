<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Comment;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    private $comment ;

    public function __construct(Comment $comment)
    {
        $this->comment = $comment;
    }

    // this function will add a comment in to the table comment
    public function store(Request $request, $post_id)
    {
        $request->validate([
            'comment_body' . $post_id => 'required|max:150'
        ]);

        $this->comment->body = $request->input('comment_body' . $post_id);
        $this->comment->user_id = Auth::user()->id;
        $this->comment->post_id = $post_id;
        $this->comment->save();

        return redirect()->route('posts.show', $post_id);
    }

    public function destroy($id)
    {
        $comment = $this->comment->findOrFail($id);

        $comment->delete();

        return redirect()->back();
    }
}
