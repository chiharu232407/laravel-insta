<?php

namespace App\Http\Controllers;

use App\Models\Story;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StoryController extends Controller
{
    private $story;

    public function __construct(Story $story)
    {
        $this->story = $story;
    }

    public function store(Request $request)
    {
        $request->validate([
            'body' => 'nullable|required_without:image|max:255',
            'image' => 'required_without:body|mimes:jpeg,png,jpg,gif|max:1048'
        ]);

        $this->story->user_id = Auth::user()->id;
        $this->story->body = $request->body;
        if($request->image)
        {
            $this->story->image = 'data:image/' . $request->image->extension() . ';base64,' . base64_encode(file_get_contents($request->image));
        }

        $this->story->save();
        return redirect()->route('index');
     }
}
