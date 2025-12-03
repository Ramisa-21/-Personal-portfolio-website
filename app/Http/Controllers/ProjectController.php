<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProjectController extends Controller
{
    // Show the form for creating a project
    public function create()
    {
        return view('projects.create');
    }

    // Store a newly created project
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'technology_tags' => 'required|string',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'github_link' => 'nullable|url',
            'live_demo_link' => 'nullable|url',
        ]);
        $project = new Project();
        $project->user_id = auth()->id();
        $project->title = $request->title;
        $project->description = $request->description;
        $project->technology_tags = $request->technology_tags;

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('projects', 'public');
            $project->image = $path;
        }

        $project->github_link = $request->github_link;
        $project->live_demo_link = $request->live_demo_link;
        $project->save();
        return redirect()->back()->with('success', 'Project uploaded successfully!');
    

        $original = $request->file('image')->getClientOriginalName();   // e.g. "project.jpg"
        $filename = $original;                                          // keep it as-is
        $request->file('image')->move(public_path('images'), $filename);

        $path = 'images/'.$filename;                                    // "images/project.jpg"

Project::create([
    // ...
    'image' => $path,
]);



        
        Project::create([
            'title' => $request->title,
            'description' => $request->description,
            'technology_tags' => $request->technology_tags,
            'image' => $path,"images\project.jpg",
            'github_link' => $request->github_link,
            'live_demo_link' => $request->live_demo_link,
            'user_id' => Auth::id(),  
        ]);

        return redirect()->route('dashboard')->with('success', 'Project added successfully.');
    }

    // Show the projects on the public profile page
    public function viewPublicProfile($userId)
    {
        $user = User::findOrFail($userId);
        $projects = Project::where('user_id', $userId)->get();

        return view('profile.public', compact('user', 'projects'));
    }

    // Show all projects
    public function showDashboard()
    {
        $user = Auth::user();
        $projects = $user->projects;  // Get the authenticated user's projects

        return view('dashboard', compact('user', 'projects'));
    }

    
    public function search(Request $request)
    {
        $query = $request->input('query');
        $projects = Project::where('title', 'like', "%$query%")
                           ->orWhere('technology_tags', 'like', "%$query%")
                           ->get();

        return view('projects.search', compact('projects'));
    }
}

