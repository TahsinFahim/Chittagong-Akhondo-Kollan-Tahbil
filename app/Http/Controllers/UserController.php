<?php

namespace App\Http\Controllers;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use App\Models\User; 
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserController extends Controller
{
    public function create()
    {
        return view('Admin.addUser.add-user');
    }



public function store(Request $request)
{
    // Validate incoming data
    $request->validate([
        'UserName' => ['required', 'string', 'max:255'],
        'Name' => ['required', 'string', 'max:255'],
        'Role' => ['required', 'string', 'max:255'],
        'password' => ['required', 'confirmed'],
        'Image' => ['required', 'image', 'mimes:jpeg,png,jpg,gif,svg', 'max:2048'],
        'Signature' => ['required', 'image', 'mimes:jpeg,png,jpg,gif,svg', 'max:2048'],
    ]);

    // Slugify the name to make it filesystem-friendly
    $nameSlug = Str::slug($request->Name);

    // Handle image upload
    $imagePath = null;
    if ($request->hasFile('Image')) {
        $imageExtension = $request->file('Image')->getClientOriginalExtension();
        $imageName = $nameSlug . '.' . $imageExtension;
        $imagePath = 'images/' . $imageName;
        $request->file('Image')->storeAs('public/images', $imageName);
    }

    // Handle signature upload
    $signaturePath = null;
    if ($request->hasFile('Signature')) {
        $signatureExtension = $request->file('Signature')->getClientOriginalExtension();
        $signatureName = $nameSlug . '.' . $signatureExtension;
        $signaturePath = 'signatures/' . $signatureName;
        $request->file('Signature')->storeAs('public/signatures', $signatureName);
    }

    // Create user with hashed password
    $user = User::create([
        'UserName' => $request->UserName,
        'Name' => $request->Name,
        'Role' => $request->Role,
        'password' => Hash::make($request->password),
        'Image' => $imagePath,
        'Signature' => $signaturePath,
    ]);

    return redirect()->route('users.create')->with('success', 'User added successfully.');
}


    public function setRoleCreate() 
    {
        $users= User::all();
   
            return view('Admin.update-role.update-role', ['users' => $users]);
    }
    public function updateRole(Request $request)
    {
        // Validate incoming data
        $request->validate([
            'UserName' => 'required|string|max:255',  // Ensure the username exists in the users table
            'FullName' => 'required|string|max:255',
            'CurrentPosition' => 'required|string|max:255',
            'Role' => 'required|string|in:admin,user,moderator',
        ]);
    
        // Find the user by the given username
        $user = User::where('UserName', $request->UserName)->firstOrFail();
    
        // Check if the current role matches the user's role
        if ($user->Role !== $request->CurrentPosition) {
            return back()->with('error', 'The role does not match the current role of the user!');
        }
    
        // Update the user's data
        $user->update([
           
            'Role' => $request->Role,
        ]);
    
        // Return success message
        return redirect()->back()->with('success', 'User role updated successfully!');
    }

    // Controller Method to show the reset password form
public function resetPasswordCreate()
{
    $users = User::all(); 
    return view('Admin.reset-password.reset-password', compact('users')); // Pass the users data to the view
}


public function resetPassword(Request $request)
{ 
 $request->validate([
        'user_id' => 'required'
    ]);

    $user = User::find($request->user_id);
    $user->password = Hash::make('12345678');
    $user->save();
    // Return success message
    return redirect()->back()->with('success', 'Password reset successfully!');
}



    
}