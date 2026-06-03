<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
class CategoryController extends Controller
{
    public function category(){  
        return $this->belongsTo(Category::class);
    }

    public function index()
    {
        $categories = Category::all();
        return view("categories.index", compact("categories"));
    }

    public function show(Category $category)
    {
        return view("categories.show", compact("category"));
    }

    public function create()
    {
        return view("categories.create");
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            "title" => ["required", "max:100"]
        ]);

        Category::create($validated);

        return redirect("/categories");
    }

    public function edit(Category $category)
    {
        return view("categories.edit", compact("category"));
    }

    public function update(Request $request, Category $category){
        $validated = $request->validate([
            "title" => ["required", "max:100"]
        ]);

        $category->title = $validated["title"];

        $category->save();

        return redirect("/categories");
    }

    public function destroy(Category $category) {
        $category->delete();
        return redirect("/categories");
    }
}
