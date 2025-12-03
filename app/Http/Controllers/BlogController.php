<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BlogController extends Controller
{
    // Show all blogs for dashboard (user's blogs)
    public function index()
    {
        $user = Auth::user();
        $blogs = $user->blogs()->latest()->get(); // latest first

        return view('blogs.index', compact('blogs'));
    }

    // Show create blog form
    public function create()
    {
        return view('blogs.create');
    }

    // Store new blog
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'category' => 'nullable|string|max:100',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'external_link' => 'nullable|url',
        ]);

        $blog = new Blog();
        
        $blog->user_id = Auth::id();
        $blog->title = $request->title;
        $blog->content = $request->content;
        $blog->category = $request->category;
        $blog->external_link = $request->external_link;

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('blogs', 'public');
            $blog->image = $path;
        }

        $blog->save();

        return redirect()->back()->with('success', 'Blog posted successfully!');
    }

    
    public function viewPublicProfile($userId)
    {
        $blogs = Blog::where('user_id', $userId)->latest()->get();
        return view('profile.public', compact('blogs'));
    }
}
