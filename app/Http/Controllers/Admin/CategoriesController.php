<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Post;

class CategoriesController extends Controller
{
    private $category;
    private $post;

    public function __construct(Category $category, Post $post)
    {
        $this->category = $category;
        $this->post = $post;
    }

    public function index()
    {
        $all_categories = $this->category->all();
        $all_posts = $this->post->all();
        $uncategorized_count = 0;

        foreach($all_posts as $post)
        {
            if($post->categoryPost->count() === 0)
            {
                $uncategorized_count ++;
            }
        }

        return view('admin.categories.index')->with('all_categories', $all_categories)->with('uncategorized_count', $uncategorized_count);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|min:1'
        ]);

        $this->category->name = $request->name;

        $this->category->save();

        return redirect()->back();
    }

    public function update(Request $request,$id)
    {
        $request->validate([
            'update_category' => 'required|min:1|max:50'
        ]);

        $category = $this->category->findOrFail($id);
        $category->name = $request->update_category;
        $category->save();

        return redirect()->route('admin.categories');
    }

    public function destroy($id)
    {
        $category = $this->category->findOrFail($id);
        $category->delete();

        return redirect()->route('admin.categories');
    }

    
}
