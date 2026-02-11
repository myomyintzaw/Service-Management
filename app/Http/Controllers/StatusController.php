<?php

namespace App\Http\Controllers;

use App\Models\Status;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class StatusController extends Controller
{
    public function index(): View
    {
        $statuses = Status::orderBy('name')->paginate(10);
        return view('statuses.index', compact('statuses'));
    }

    public function create(): View
    {
        return view('statuses.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:statuses',
            'description' => 'nullable|string|max:500',
            'color' => 'nullable|string|max:7|regex:/^#[0-9A-Fa-f]{6}$/',
        ]);

        Status::create($validated);

        return redirect()->route('statuses.index')
            ->with('success', 'Status created successfully.');
    }

    public function show(Status $status): View
    {
        $status->load('services');
        return view('statuses.show', compact('status'));
    }

    public function edit(Status $status): View
    {
        return view('statuses.edit', compact('status'));
    }

    public function update(Request $request, Status $status): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:statuses,name,'.$status->id,
            'description' => 'nullable|string|max:500',
            'color' => 'nullable|string|max:7|regex:/^#[0-9A-Fa-f]{6}$/',
        ]);

        $status->update($validated);

        return redirect()->route('statuses.index')
            ->with('success', 'Status updated successfully.');
    }

    public function destroy(Status $status): RedirectResponse
    {
        try {
            // Check if status is being used by services
            $servicesCount = $status->services()->count();
            
            if ($servicesCount > 0) {
                // Get details of services using this status
                $services = $status->services()->get(['id', 'customer_name', 'customer_email']);
                $serviceList = $services->map(function($service) {
                    return "• {$service->customer_name} ({$service->customer_email})";
                })->implode("\n");
                
                return back()
                    ->with('error', "Cannot delete status '{$status->name}' because it is being used by {$servicesCount} service(s):\n{$serviceList}\n\nPlease reassign these services to a different status before deleting.")
                    ->withInput();
            }
            
            // Additional check: Prevent deletion if this is the default status
            if ($status->name === 'New' || $status->name === 'Pending' || $status->name === 'In Progress' || $status->name === 'Completed') {
                return back()
                    ->with('error', "Cannot delete status '{$status->name}' as it is a core system status. Core statuses cannot be deleted.")
                    ->withInput();
            }
            
            // Proceed with deletion
            $statusName = $status->name;
            $status->delete();
            
            return redirect()->route('statuses.index')
                ->with('success', "Status '{$statusName}' deleted successfully.");
                
        } catch (\Illuminate\Database\QueryException $e) {
            // Handle database constraint violations
            if (str_contains($e->getMessage(), 'foreign key constraint')) {
                return back()
                    ->with('error', "Cannot delete status '{$status->name}' because it is referenced by other records in the system. Please update or delete the related records first.")
                    ->withInput();
            }
            
            // Handle other database errors
            return back()
                ->with('error', 'An error occurred while trying to delete the status. Please try again.')
                ->withInput();
                
        } catch (\Exception $e) {
            // Handle any other unexpected errors
            \Log::error('Error deleting status: ' . $e->getMessage());
            
            return back()
                ->with('error', 'An unexpected error occurred. Please contact the administrator.')
                ->withInput();
        }
    }
}
