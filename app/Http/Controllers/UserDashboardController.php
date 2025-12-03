<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Project;
use App\Models\Blog; 
use App\Models\Checklist;

class UserDashboardController extends Controller
{
    
    // Dashboard for logged-in user
    public function index(Request $request)
    {
        $user = Auth::user();

        $projects = $user->projects; // all projects of user
        $blogs = $user->blogs;       // all blogs of user
        $checklists = $user->checklists;


        return view('dashboard', compact('user', 'projects', 'blogs', 'checklists'));

        

    

    
    }

    // Public profile view
    public function viewPublicProfile($userId)
    {
        $user = User::findOrFail($userId);

        
        $projects = Project::where('user_id', $userId)->get();

        
        $blogs = Blog::where('user_id', $userId)->get();

        
        return view('profile.public', compact('user', 'projects', 'blogs'));
    }

    public function search(Request $request)
    {
        $query = $request->input('query');

        // Search projects for all users
        $projects = Project::where('title', 'like', "%{$query}%")
                ->orWhere('description', 'like', "%{$query}%")
                ->orWhere('technology_tags', 'like', "%{$query}%")
                ->with('user') 
                ->get();

        // Search blogs for all users
        $blogs = Blog::where('title', 'like', "%{$query}%")
                ->orWhere('content', 'like', "%{$query}%")
                ->orWhere('category', 'like', "%{$query}%")
                ->with('user') 
                ->get();
        $users = User::where('name', 'like', "%{$query}%")
                ->orWhere('email', 'like', "%{$query}%")
                ->get();
        return view('search_results', compact('projects', 'blogs', 'users', 'query'));
    }
    public function updateChecklist(Request $request, $id)
    {
        $checklist = Checklist::findOrFail($id);
        $checklist->update(['completed' => $request->completed]);
        return response()->json(['success' => true]);
    }
    public function storeChecklist(Request $request)
    {
        $request->validate([
            'item' => 'required|string|max:255',  
            'completed' => 'required|boolean', 
        ]);

        // Store new checklist item
        $checklist = new Checklist();
        $checklist->user_id = auth()->id();  
        $checklist->item = $request->item;
        $checklist->completed = $request->completed;
        $checklist->save();

        return redirect()->route('dashboard');
    }



}