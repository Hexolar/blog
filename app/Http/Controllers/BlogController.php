<?php

namespace App\Http\Controllers;
use App\Models\Blog;
use App\Models\Category;
use App\Models\Comment;
use Illuminate\Http\Request;

class BlogController extends Controller
{

    public function index()
    {
        $blogs = Blog::all();
        return view("blogs.index", compact("blogs"));
    }

    public function show(Blog $blog)
    {
        $blog->load('category', 'comments');
        return view('blogs.show', compact('blog'));
    }

    public function create()
    {
        $categories = Category::all();
        return view("blogs.create", compact("categories"));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            "title" => ["required", "max:100"],
            'body' => ["required", "max:355"],
            'category_id' => ["required", "exists:categories,id"],
        ]);

        Blog::create($validated);

        return redirect("/blogs");
    }

    public function edit(Blog $blog)
    {
        $categories = Category::all();
        return view("blogs.edit", compact("blog", "categories"));
    }

    public function update(Request $request, Blog $blog){
        $validated = $request->validate([
            "title" => ["required", "max:100"],
            'body' => ["required", "max:355"],
            'category_id' => ["required", "exists:categories,id"],
        ]);

        $blog->title = $validated["title"];
        $blog->body = $validated["body"];
        $blog->category_id = $validated["category_id"];

        $blog->save();

        return redirect("/blogs");
    }

    public function destroy(Blog $blog) {
        $blog->delete();
        return redirect("/blogs");
    }
}
