<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Service;
use App\Models\ServiceTeam;
use App\Models\Status;
use App\Models\ServiceType;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class AdminController extends Controller
{
    public function dashboard(): View
    {
        if (!session('admin_authenticated') || session('user_role') !== 'admin') {
            return redirect()->route('login')->with('error', 'Admin access required.');
        }

        // System Statistics
        $stats = [
            'total_users' => User::count(),
            'total_services' => Service::count(),
            'total_teams' => ServiceTeam::count(),
            'total_statuses' => Status::count(),
            'total_service_types' => ServiceType::count(),
            'active_services' => Service::whereHas('status', function($query) {
                $query->where('name', '!=', 'Completed');
            })->count(),
            'completed_services' => Service::whereHas('status', function($query) {
                $query->where('name', 'Completed');
            })->count(),
        ];

        // Recent Activities
        $recentServices = Service::with(['status', 'serviceType', 'serviceTeam'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        $recentUsers = User::orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentServices', 'recentUsers'));
    }

    public function users(): View
    {
        if (!session('admin_authenticated') || session('user_role') !== 'admin') {
            return redirect()->route('login')->with('error', 'Admin access required.');
        }

        $users = User::orderBy('created_at', 'desc')->paginate(10);
        return view('admin.users', compact('users'));
    }

    public function createUser(): View
    {
        if (!session('admin_authenticated') || session('user_role') !== 'admin') {
            return redirect()->route('login')->with('error', 'Admin access required.');
        }

        return view('admin.create-user');
    }

    public function storeUser(Request $request): RedirectResponse
    {
        if (!session('admin_authenticated') || session('user_role') !== 'admin') {
            return redirect()->route('login')->with('error', 'Admin access required.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'role' => 'required|in:admin,user',
        ]);

        $validated['password'] = bcrypt($validated['password']);
        User::create($validated);

        return redirect()->route('admin.users')->with('success', 'User created successfully.');
    }

    public function editUser(User $user): View
    {
        if (!session('admin_authenticated') || session('user_role') !== 'admin') {
            return redirect()->route('login')->with('error', 'Admin access required.');
        }

        return view('admin.edit-user', compact('user'));
    }

    public function updateUser(Request $request, User $user): RedirectResponse
    {
        if (!session('admin_authenticated') || session('user_role') !== 'admin') {
            return redirect()->route('login')->with('error', 'Admin access required.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,'.$user->id,
            'role' => 'required|in:admin,user',
        ]);

        if ($request->filled('password')) {
            $validated['password'] = bcrypt($request->password);
        }

        $user->update($validated);

        return redirect()->route('admin.users')->with('success', 'User updated successfully.');
    }

    public function deleteUser(User $user): RedirectResponse
    {
        if (!session('admin_authenticated') || session('user_role') !== 'admin') {
            return redirect()->route('login')->with('error', 'Admin access required.');
        }

        if ($user->id === session('user_id')) {
            return back()->with('error', 'You cannot delete your own account.');
        }

        $user->delete();

        return redirect()->route('admin.users')->with('success', 'User deleted successfully.');
    }

    public function settings(): View
    {
        if (!session('admin_authenticated') || session('user_role') !== 'admin') {
            return redirect()->route('login')->with('error', 'Admin access required.');
        }

        $stats = [
            'total_users' => User::count(),
            'total_services' => Service::count(),
            'total_teams' => ServiceTeam::count(),
            'total_statuses' => Status::count(),
            'total_service_types' => ServiceType::count(),
        ];

        return view('admin.settings', compact('stats'));
    }
}
