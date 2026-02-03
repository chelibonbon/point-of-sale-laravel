<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('role:superadmin')->only(['create', 'store', 'destroy', 'trash', 'restore', 'forceDelete']);
    }

    public function index()
    {
        // Superadmin can see all users including themselves
        if (auth()->user()->role === 'superadmin') {
            $users = User::all();
        } else {
            // Admin can see all users except themselves
            $users = User::where('id', '!=', auth()->id())->get();
        }
        
        return view('users.index', compact('users'));
    }

    public function create()
    {
        return view('users.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:superadmin,admin,leader_kasir,kasir,manajer',
            'photo' => 'sometimes|file|max:2048',
        ]);

        $userData = [
            'name' => $request->name,
            'email' => $request->email,
            'password' => md5($request->password), // MD5 hash
            'role' => $request->role,
        ];

        // Handle photo upload
        if ($request->hasFile('photo')) {
            $photo = $request->file('photo');
            
            // Check if file is valid and has correct extension
            $allowedExtensions = ['jpeg', 'jpg', 'png', 'gif', 'webp'];
            $extension = strtolower($photo->getClientOriginalExtension());
            
            if (!$photo->isValid() || !in_array($extension, $allowedExtensions)) {
                return redirect()->back()
                    ->with('error', 'Invalid file type. Please upload a valid image file (JPEG, JPG, PNG, GIF, WebP).')
                    ->withInput();
            }
            
            // Check file size (2MB = 2 * 1024 * 1024 bytes)
            if ($photo->getSize() > 2097152) {
                return redirect()->back()
                    ->with('error', 'File size too large. Maximum size is 2MB.')
                    ->withInput();
            }
            
            $photoName = time() . '_' . $photo->getClientOriginalName();
            $photo->move(public_path('uploads/users'), $photoName);
            $userData['photo'] = 'uploads/users/' . $photoName;
        }

        User::create($userData);

        return redirect()->route('users.index')
            ->with('success', 'User created successfully.');
    }

    public function edit(User $user)
    {
        // Only superadmin can edit users, including themselves
        if (auth()->user()->role !== 'superadmin') {
            return redirect()->route('users.index')
                ->with('error', 'You do not have permission to edit users.');
        }

        return view('users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        // Only superadmin can update users, including themselves
        if (auth()->user()->role !== 'superadmin') {
            return redirect()->route('users.index')
                ->with('error', 'You do not have permission to update users.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'role' => 'required|in:superadmin,admin,leader_kasir,kasir,manajer',
            'password' => 'nullable|string|min:8|confirmed',
            'photo' => 'sometimes|file|max:2048',
        ]);

        $updateData = [
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
        ];

        // Update password if provided
        if ($request->filled('password')) {
            $updateData['password'] = md5($request->password); // MD5 hash
        }

        // Handle photo upload
        if ($request->hasFile('photo')) {
            $photo = $request->file('photo');
            
            // Check if file is valid and has correct extension
            $allowedExtensions = ['jpeg', 'jpg', 'png', 'gif', 'webp'];
            $extension = strtolower($photo->getClientOriginalExtension());
            
            if (!$photo->isValid() || !in_array($extension, $allowedExtensions)) {
                return redirect()->back()
                    ->with('error', 'Invalid file type. Please upload a valid image file (JPEG, JPG, PNG, GIF, WebP).')
                    ->withInput();
            }
            
            // Check file size (2MB = 2 * 1024 * 1024 bytes)
            if ($photo->getSize() > 2097152) {
                return redirect()->back()
                    ->with('error', 'File size too large. Maximum size is 2MB.')
                    ->withInput();
            }
            
            // Delete old photo if exists
            if ($user->photo && file_exists(public_path($user->photo))) {
                unlink(public_path($user->photo));
            }
            
            $photoName = time() . '_' . $photo->getClientOriginalName();
            $photo->move(public_path('uploads/users'), $photoName);
            $updateData['photo'] = 'uploads/users/' . $photoName;
        }

        $user->update($updateData);

        return redirect()->route('users.index')
            ->with('success', 'User updated successfully.');
    }

    public function destroy(User $user)
    {
        // Prevent deleting self (even superadmin cannot delete themselves)
        if ($user->id === auth()->id()) {
            return redirect()->route('users.index')
                ->with('error', 'You cannot delete your own account.');
        }

        $user->delete();

        return redirect()->route('users.index')
            ->with('success', 'User deleted successfully.');
    }

    public function trash()
    {
        $users = User::onlyTrashed()->get();
        return view('users.trash', compact('users'));
    }

    public function restore($id)
    {
        $user = User::onlyTrashed()->findOrFail($id);
        $user->restore();

        return redirect()->route('users.trash')
            ->with('success', 'User restored successfully.');
    }

    public function forceDelete($id)
    {
        $user = User::onlyTrashed()->findOrFail($id);
        $user->forceDelete();

        return redirect()->route('users.trash')
            ->with('success', 'User permanently deleted.');
    }
}
