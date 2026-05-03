<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\Category;

class BlogController extends Controller
{
    public function index(Request $request){
       
         $categories = Category::all();

         // ২. পোস্ট কুয়েরি শুরু করা (Eager loading 'cat' relation)
        $query = Post::with('cat')->where('status', 1)->latest();

        // ৩. সার্চ ফিল্টার (Title অথবা Content এ খুঁজবে)
        if ($request->has('search') && $request->search != '') {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('title', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('content', 'LIKE', "%{$searchTerm}%");
            });
        }

        // ৪. ক্যাটাগরি ফিল্টার
        if ($request->has('category') && $request->category != '') {
            $query->where('category', $request->category); // আপনার কলামের নাম 'category' (ID)
        }

        // ৫. ডাটা পেজিনেট করা (সার্চ প্যারামিটার বজায় রেখে)
        $posts = $query->paginate(6)->withQueryString();
           return view('pages.blogs',compact('posts','categories'));
    }

    public function  show($slug){
      // ১. স্লাগ দিয়ে পোস্টটি ডাটাবেস থেকে খুঁজে বের করা
    // যদি পোস্ট না পাওয়া যায় তবে এটি ৪০৪ এরর দিবে
    $post = Post::with('cat')->where('slug', $slug)->where('status', 1)->firstOrFail();

    // ২. সাইডবারের জন্য সাম্প্রতিক কিছু পোস্ট (ঐচ্ছিক)
    $recentPosts = Post::where('id', '!=', $post->id)
                       ->where('status', 1)
                       ->latest()
                       ->take(5)
                       ->get();

    return view('pages.blogs_show', compact('post', 'recentPosts'));
         
    }
}
