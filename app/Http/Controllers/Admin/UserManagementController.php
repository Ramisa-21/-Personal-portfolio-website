<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use PDF;

class UserManagementController extends Controller
{
    // Show all users and the form to add new user
    public function index()
    {
        $users = User::all();
        return view('admin.users.manage', compact('users'));
    }

    // Store new user
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        return redirect()->back()->with('success', 'User added successfully!');
    }

    // Update user
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:6|confirmed',
        ]);

        $user->name = $request->name;
        $user->email = $request->email;
        if ($request->password) {
            $user->password = Hash::make($request->password);
        }
        $user->save();

        return redirect()->back()->with('success', 'User updated successfully!');
    }

    // Delete user
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->back()->with('success', 'User deleted successfully!');
    }
    public function showDownloadForm()
    {
        return view('admin.users.download'); // create this Blade
    }

    // Handle form submission 
    public function downloadPortfolioByName(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        
        $user = User::where('name', 'like', '%'.$request->name.'%')->first();

        if (!$user) {
            return back()->with('error', 'User not found');
        }

        // Load PDF view
        $pdf = PDF::loadView('admin.users.portfolio', ['userData' => $user]);

        return $pdf->download($user->name . '_Portfolio.pdf');
    }

}
