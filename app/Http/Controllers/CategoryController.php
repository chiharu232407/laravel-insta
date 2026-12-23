<?php

namespace App\Http\Controllers;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    private $category ;

    public function __construct(Category $category)
    {
        $this->category = $category;
    }

    public function show($category)
    {
        $category = $this->category->findOrFail($category);

        return view('users.categories.show')->with('category', $category);
    }

}
