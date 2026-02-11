<?php

namespace App\Http\Controllers;

use App\Models\AdminRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class AdminRequestController extends Controller
{
    public function create(): View
    {
        // Check if user already has a pending request
        $existingRequest = AdminRequest::where('user_id', auth()->id())
            ->where('status', 'pending')
            ->first();

        if ($existingRequest) {
            return back()->with('error', 'You already have a pending admin request.');
        }

        return view('admin.requests.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'reason' => 'required|string|max:1000',
        ]);

        AdminRequest::create([
            'user_id' => auth()->id(),
            'reason' => $validated['reason'],
            'status' => 'pending',
        ]);

        return redirect()->route('dashboard')
            ->with('success', 'Admin request submitted successfully.');
    }

    public function index(): View
    {
        if (!session('admin_authenticated') || session('user_role') !== 'admin') {
            return redirect()->route('login')->with('error', 'Admin access required.');
        }

        $requests = AdminRequest::with(['user', 'approvedBy'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('admin.requests.index', compact('requests'));
    }

    public function approve(Request $request, AdminRequest $adminRequest): RedirectResponse
    {
        if (!session('admin_authenticated') || session('user_role') !== 'admin') {
            return redirect()->route('login')->with('error', 'Admin access required.');
        }

        if (!$adminRequest->isPending()) {
            return back()->with('error', 'This request has already been processed.');
        }

        $validated = $request->validate([
            'admin_notes' => 'nullable|string|max:500',
        ]);

        $admin = User::find(session('user_id'));
        $adminRequest->approve($admin, $validated['admin_notes'] ?? null);

        // Update user role to admin
        $adminRequest->user->update(['role' => 'admin']);

        return back()->with('success', 'Admin request approved successfully.');
    }

    public function reject(Request $request, AdminRequest $adminRequest): RedirectResponse
    {
        if (!session('admin_authenticated') || session('user_role') !== 'admin') {
            return redirect()->route('login')->with('error', 'Admin access required.');
        }

        if (!$adminRequest->isPending()) {
            return back()->with('error', 'This request has already been processed.');
        }

        $validated = $request->validate([
            'admin_notes' => 'required|string|max:500',
        ]);

        $admin = User::find(session('user_id'));
        $adminRequest->reject($admin, $validated['admin_notes']);

        return back()->with('success', 'Admin request rejected successfully.');
    }

    public function destroy(AdminRequest $adminRequest): RedirectResponse
    {
        if (!session('admin_authenticated') || session('user_role') !== 'admin') {
            return redirect()->route('login')->with('error', 'Admin access required.');
        }

        $adminRequest->delete();

        return back()->with('success', 'Admin request deleted successfully.');
    }
}
