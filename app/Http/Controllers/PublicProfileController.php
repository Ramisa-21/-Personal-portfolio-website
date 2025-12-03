<?php
namespace App\Http\Controllers;

use App\Models\User;

class PublicProfileController extends Controller
{
    // Show the public profile page
    public function viewPublicProfile(User $user)
    {
        $user->load([
            'projects' => fn($q) => $q->latest('created_at'),
            'blogs'    => fn($q) => $q->latest('created_at'),
        ]);

        
        return view('profile.public', [
            'user'     => $user,
            'projects' => $user->projects,
            'blogs'    => $user->blogs,
        ]);
    }
} 
