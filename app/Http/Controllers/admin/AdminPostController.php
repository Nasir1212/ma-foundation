<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;

use App\Models\Post;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;


class AdminPostController extends Controller
{
   public function index()
    {
        $posts = Post::latest()->with('cat')->paginate(10);
      
        return view('pages.admin.posts.index', compact('posts'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('pages.admin.posts.create',compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required',
            'content' => 'required',
            'image' => 'nullable|image|max:2048',
        ]);

        $data['slug'] = Str::slug($request->title);
        $data['excerpt'] = Str::limit(strip_tags($request->content), 150);
        $data['published_at'] = now();

        /** IMAGE WITHOUT DISK */
        if ($request->hasFile('image')) {
            $imageName = time().'.'.$request->image->extension();
            $request->image->move(public_path('uploads/posts'), $imageName);
            $data['image'] = 'uploads/posts/'.$imageName;
        }

        Post::create($data);

        return redirect()->route('admin.posts.index')->with('success','Post Created');
    }

    public function edit(Post $post)
    {
         $categories = Category::all();
        return view('pages.admin.posts.edit', compact('post','categories'));
    }

    public function update(Request $request, Post $post)
    {
        $data = $request->validate([
            'title' => 'required',
            'category' => 'required',
            'content' => 'required',
            'image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            if ($post->image && file_exists(public_path($post->image))) {
                unlink(public_path($post->image));
            }

            $imageName = time().'.'.$request->image->extension();
            $request->image->move(public_path('uploads/posts'), $imageName);
            $data['image'] = 'uploads/posts/'.$imageName;
        }

        $post->update($data);

        return redirect()->route('admin.posts.index')->with('success','Post Updated');
    }

    public function destroy(Post $post)
    {
        if ($post->image && file_exists(public_path($post->image))) {
            unlink(public_path($post->image));
        }

        $post->delete();
        return back()->with('success','Post Deleted');
    }
}
