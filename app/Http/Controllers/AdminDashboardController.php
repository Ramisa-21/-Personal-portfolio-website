<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth; 
use Illuminate\Http\Request;
use App\Models\Project;
use App\Models\Blog;
class AdminDashboardController extends Controller
{
    public function index()
    {
        // Get the logged-in admin's details
        $admin = Auth::guard('admin')->user();

        

        
        $totalUsers = User::count();
        $latestUsers = User::latest()->take(5)->get(); 
        $totalProjects = Project::count();
        $totalBlogs = Blog::count();

        return view('admin.dashboard', compact('totalUsers', 'latestUsers', 'admin', 'totalProjects',
        'totalBlogs'));
    }
    
    public function blogs() {
        $blogs = Blog::latest()->paginate(10);
        return view('admin.blogs.index', compact('blogs'));
    }

    public function createBlog() {
        return view('admin.blogs.form');
    }

    public function storeBlog(Request $request) {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        Blog::create([
            'user_id' => null, 
            'title' => $request->title,
            'content' => $request->content,
        ]);


        return redirect()->route('admin.blogs')->with('success', 'Blog created successfully!');
    }

    public function editBlog($id) {
        $blog = Blog::findOrFail($id);
        return view('admin.blogs.form', compact('blog'));
    }

    public function updateBlog(Request $request, $id) {
        $blog = Blog::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        $blog->update([
            'title' => $request->title,
            'content' => $request->content,
        ]);

        return redirect()->route('admin.blogs')->with('success', 'Blog updated successfully!');
    }

    public function deleteBlog($id) {
        $blog = Blog::findOrFail($id);
        $blog->delete();

        return redirect()->route('admin.blogs')->with('success', 'Blog deleted successfully!');
    }

    
    public function projects() {
        $projects = Project::latest()->paginate(10);
        return view('admin.projects.index', compact('projects'));
    }

    public function deleteProject($id) {
        $project = Project::findOrFail($id);
        $project->delete();

        return redirect()->route('admin.projects')->with('success', 'Project deleted successfully!');
    }


}
