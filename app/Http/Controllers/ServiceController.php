<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\ServiceType;
use App\Models\Status;
use App\Models\ServiceTeam;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class ServiceController extends Controller
{
    public function index(Request $request): View
    {
        $services = Service::with(['serviceType', 'status', 'serviceTeam'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        
        $serviceTypes = ServiceType::orderBy('name')->get();
        $statuses = Status::orderBy('name')->get();
        $serviceTeams = ServiceTeam::where('is_active', true)->orderBy('name')->get();
        
        return view('services.index', compact('services', 'serviceTypes', 'statuses', 'serviceTeams'));
    }

    public function create(): View
    {
        $serviceTypes = ServiceType::orderBy('name')->get();
        $statuses = Status::orderBy('name')->get();
        $serviceTeams = ServiceTeam::where('is_active', true)->orderBy('name')->get();
        
        return view('services.create', compact('serviceTypes', 'statuses', 'serviceTeams'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'required|string|max:20',
            'customer_email' => 'nullable|email|max:255',
            'service_type_id' => 'required|exists:service_types,id',
            'status_id' => 'nullable|exists:statuses,id',
            'service_team_id' => 'nullable|exists:service_teams,id',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'address' => 'nullable|string|max:500',
            'description' => 'nullable|string|max:1000',
            'scheduled_at' => 'nullable|date|after_or_equal:today',
        ]);

        // Set default status if not provided
        if (empty($validated['status_id'])) {
            $newStatus = Status::where('name', 'New')->first();
            $validated['status_id'] = $newStatus ? $newStatus->id : null;
        }

        Service::create($validated);

        return redirect()->route('services.index')
            ->with('success', 'Service created successfully.');
    }

    public function show(Service $service): View
    {
        $service->load(['serviceType', 'status', 'serviceTeam']);
        $statuses = Status::orderBy('name')->get();
        $serviceTeams = ServiceTeam::where('is_active', true)->orderBy('name')->get();
        
        return view('services.show', compact('service', 'statuses', 'serviceTeams'));
    }

    public function edit(Service $service): View
    {
        $serviceTypes = ServiceType::orderBy('name')->get();
        $statuses = Status::orderBy('name')->get();
        $serviceTeams = ServiceTeam::where('is_active', true)->orderBy('name')->get();
        
        return view('services.edit', compact('service', 'serviceTypes', 'statuses', 'serviceTeams'));
    }

    public function update(Request $request, Service $service): RedirectResponse
    {
        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'required|string|max:20',
            'customer_email' => 'nullable|email|max:255',
            'service_type_id' => 'required|exists:service_types,id',
            'status_id' => 'required|exists:statuses,id',
            'service_team_id' => 'nullable|exists:service_teams,id',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'address' => 'nullable|string|max:500',
            'description' => 'nullable|string|max:1000',
            'scheduled_at' => 'nullable|date|after_or_equal:today',
        ]);

        $service->update($validated);

        return redirect()->route('services.index')
            ->with('success', 'Service updated successfully.');
    }

    public function updateStatus(Request $request, Service $service): RedirectResponse
    {
        $validated = $request->validate([
            'status_id' => 'required|exists:statuses,id',
        ]);

        $service->update($validated);

        return redirect()->route('services.show', $service)
            ->with('success', 'Service status updated successfully.');
    }

    public function assignTeam(Request $request, Service $service): RedirectResponse
    {
        $validated = $request->validate([
            'service_team_id' => 'required|exists:service_teams,id',
        ]);

        $service->update($validated);

        return redirect()->route('services.show', $service)
            ->with('success', 'Service team assigned successfully.');
    }

    public function destroy(Service $service): RedirectResponse
    {
        $service->delete();

        return redirect()->route('services.index')
            ->with('success', 'Service deleted successfully.');
    }
}
