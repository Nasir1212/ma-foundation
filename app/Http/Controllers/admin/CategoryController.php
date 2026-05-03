<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use Illuminate\Support\Str;
class CategoryController extends Controller
{
    /**
     * সব ক্যাটাগরির তালিকা দেখানো।
     */
    public function index()
    {
        $categories = Category::latest()->get();
        return view('pages.admin.categories.index', compact('categories'));
    }

    /**
     * নতুন ক্যাটাগরি তৈরির ফর্ম দেখানো।
     */
    public function create()
    {
        return view('pages.admin.categories.create');
    }

    /**
     * নতুন ক্যাটাগরি ডাটাবেসে সেভ করা।
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name',
        ]);

        Category::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name), // SEO এর জন্য স্লাগ রাখা ভালো
        ]);

        return redirect()->route('admin.categories.index')->with('success', 'Category added successfully!');
    }

    /**
     * এডিট ফর্ম দেখানো (ID দিয়ে)।
     */
    public function edit($id)
    {
        $category = Category::findOrFail($id);
        return view('pages.admin.categories.edit', compact('category'));
    }

    /**
     * বিদ্যমান ক্যাটাগরি আপডেট করা।
     */
    public function update(Request $request, $id)
    {
        $category = Category::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name,' . $category->id,
        ]);

        $category->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
        ]);

        return redirect()->route('admin.categories.index')->with('success', 'Category updated successfully!');
    }

    /**
     * ক্যাটাগরি ডিলিট করা।
     */
    public function destroy($id)
    {
        $category = Category::findOrFail($id);
        
        // ডিলিট করার আগে চেক করা যে এই ক্যাটাগরিতে কোনো পোস্ট আছে কি না
        // যদি Post মডেলের সাথে সম্পর্ক থাকে:
        // if($category->posts()->count() > 0) {
        //     return back()->with('error', 'Cannot delete! This category has posts.');
        // }

        $category->delete();

        return redirect()->route('admin.categories.index')->with('success', 'Category deleted successfully!');
    }
}
