<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;

class UserSearchController extends Controller
{
    // Show search page
    public function index()
    {
        return view('admin.users.search');
    }

    // Handle search
    public function search(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $name = $request->input('name');

        
        $user = User::where('name', 'like', "%{$name}%")->firstOrFail();

        
        return redirect()->route('profile.public', ['user' => $user->id]);

    }
}
