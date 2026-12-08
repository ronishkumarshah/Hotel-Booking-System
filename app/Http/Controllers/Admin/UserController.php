<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;


class UserController extends Controller
{
    public function index()
    {
        return view('admin.users.index');
    }

    public function data()
    {
        $users = User::with('roles')->get();
        
        return DataTables::of($users)
            ->addColumn('avatar', function ($user) {
                $avatar = $user->avatar ? asset('storage/' . $user->avatar) : 'https://ui-avatars.com/api/?name=' . urlencode($user->name) . '&background=0d47a1&color=fff';
                return '<img src="' . $avatar . '" class="w-8 h-8 rounded-full object-cover">';
            })
            ->addColumn('roles', function ($user) {
                return $user->roles->pluck('name')->map(function($role) {
                    return '<span class="px-2 py-1 text-xs bg-blue-100 text-blue-800 rounded-full">' . $role . '</span>';
                })->join(' ');
            })
            ->addColumn('status', function ($user) {
                $class = $user->email_verified_at ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800';
                $text = $user->email_verified_at ? 'Verified' : 'Unverified';
                return '<span class="px-2 py-1 text-xs rounded-full ' . $class . '">' . $text . '</span>';
            })
            ->editColumn('created_at', function ($user) {
                return $user->created_at->format('M d, Y');
            })
            ->addColumn('actions', function ($user) {
                return '<div class="flex space-x-2">
                        <button onclick="editUser(' . $user->id . ')" class="text-blue-600 hover:text-blue-900">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                            </svg>
                        </button>
                        <button onclick="deleteUser(' . $user->id . ')" class="text-red-600 hover:text-red-900">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                            </svg>
                        </button>
                    </div>';
            })
            ->rawColumns(['avatar', 'roles', 'status', 'actions'])
            ->make(true);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8',
            'roles' => 'array'
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'email_verified_at' => now()
        ]);

        if ($request->roles) {
            $user->assignRole($request->roles);
        }

        return response()->json(['success' => true, 'message' => 'User created successfully!']);
    }

    public function show(User $user)
    {
        return response()->json($user->load('roles'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|min:8',
            'roles' => 'array'
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
        ];

        if ($request->password) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);
        $user->syncRoles($request->roles ?? []);

        return response()->json(['success' => true, 'message' => 'User updated successfully!']);
    }

    public function destroy(User $user)
    {
        $user->delete();
        return response()->json(['success' => true, 'message' => 'User deleted successfully!']);
    }

    public function profile()
    {
        return view('admin.profile');
    }

    public function updateProfile(Request $request)
    {
        try {
            $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:users,email,' . auth()->id(),
                'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
            ]);

            $user = auth()->user();
            $data = [
                'name' => $request->name, 
                'email' => $request->email
            ];

            if ($request->hasFile('avatar')) {
                // Delete old avatar if exists
                if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
                    Storage::disk('public')->delete($user->avatar);
                }
                $data['avatar'] = $request->file('avatar')->store('avatars', 'public');
            }

            $user->update($data);
            return redirect()->route('admin.profile')->with('success', 'Profile updated successfully!');
        } catch (\Exception $e) {
            return redirect()->route('admin.profile')->with('error', 'Failed to update profile: ' . $e->getMessage());
        }
    }

    public function changePassword(Request $request)
    {
        try {
            $request->validate([
                'current_password' => 'required',
                'password' => 'required|min:8|confirmed'
            ]);

            if (!Hash::check($request->current_password, auth()->user()->password)) {
                return back()->withErrors(['current_password' => 'Current password is incorrect']);
            }

            auth()->user()->update(['password' => Hash::make($request->password)]);
            return redirect()->route('admin.profile')->with('success', 'Password changed successfully!');
        } catch (\Exception $e) {
            return redirect()->route('admin.profile')->with('error', 'Failed to change password: ' . $e->getMessage());
        }
    }
}