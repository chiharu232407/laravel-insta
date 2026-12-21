<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;

class PostController extends Controller
{
    private $post;
    private $category;

    public function __construct(Post $post, Category $category)
    {
        $this->post =$post;
        $this->category = $category;
    }

    // this function will open the view to create new post
    public function create()
    {
        $all_categories = $this->category->all();//get()の場合は順番を決めないといけない。今回はとりあえず全てのカテゴリーが欲しいのでall()を使った。
        return view('users.posts.create')->with('all_categories', $all_categories);
    }

    // this function will store the new post in the database
    public function store(Request $request)
    {
        # 1. validate the request
        $request->validate([
            'category' => 'required|array|between:1,3',
            'description' => 'required|min:1|max:1000',
            'image' => 'required|mimes:jpeg,png,jpg,gif|max:1048'
        ]);

        # 2. 
        $this->post->user_id = Auth::user()->id;
        $this->post->image = 'data:image/' . $request->image->extension(). ';base64,' . base64_encode(file_get_contents($request->image));
        $this->post->description = $request->description;
        $this->post->save();

        # 3. save the categories to the category_post table
        // category = [1,2,3] categoryはarrayになっている
        foreach($request->category as $category_id)
        {
            $category_post[] = ['category_id' => $category_id];
            // $category_post = [
            //      ['category_id' => 1],
            //      ['category_id' => 2],
            //      ['category_id' => 3],
            //  ] になる。
        }

        $this->post->categoryPost()->createMany($category_post);
        //         $category_post = [
            //      ['category_id' => 1, 'post_id' = 1],
            //      ['category_id' => 2, 'post_id' = 1],
            //      ['category_id' => 3, 'post_id' = 1],
            //  ] になる。

        # 4. go back to homepage
        return redirect()->route('index');
    }

    // this function will open the show page
    public function show($id)
    {
        $post = $this->post->findOrFail($id);

        return view('users.posts.show')->with('post', $post);
    }

    // this function will open the post edit page
    public function edit($id)
    {
        $post = $this->post->findOrFail($id);

        # if the auth user is not the owner of the post, redirect to homepage
        if(Auth::user()->id != $post->user->id)
        {
            return redirect()->route('index');
        }

        $all_categories = $this->category->all();

        // get all the category ids of this post, save in a array
        $selected_categories = [];
        // $selected_categories = [1, 2, 3]
        foreach($post->categoryPost as $category_post)
        {
            $selected_categories[] = $category_post->category_id;
        }

        return view('users.posts.edit')->with('post', $post)->with('all_categories', $all_categories)->with('selected_categories', $selected_categories);
    }

    // this function will update the post
    public function update(Request $request, $id)
    {
        # 1. validate the data from the form
        $request->validate([
            'category' => 'required|array|between:1,3', 
            'description' => 'required|min:1|max:1048', 
            'image' => 'mimes:jpeg,png,jpg,gif|max:1048'
        ]);

        # update the post
        $post = $this->post->findOrFail($id);
        $post->description = $request->description;

        // if there is a new image
        if($request->image)
        {
            $post->image = 'data:image/' . $request->image->extension(). ';base64,' . base64_encode(file_get_contents($request->image));
        }

        $post->save();

        # 3 delete all records from category post related to this post
        $post->categoryPost()->delete();

        #4 save the new categories to the category_post table
        foreach($request->category as $category_id)
        {
            $category_post[] = ['category_id' => $category_id];
        }

        $post->categoryPost()->createMany($category_post);

        return redirect()->route('posts.show', $id);
    }

    public function destroy($id)
    {
        $post = $this->post->findOrFail($id);

        $post->delete();

        return redirect()->route('index');
    }

    
}