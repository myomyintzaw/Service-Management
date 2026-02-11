<?php

namespace App\Http\Controllers;

use App\Models\ServiceTeam;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class ServiceTeamController extends Controller
{
    public function index(): View
    {
        $serviceTeams = ServiceTeam::orderBy('name')->paginate(10);
        return view('service-teams.index', compact('serviceTeams'));
    }

    public function create(): View
    {
        return view('service-teams.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'man_power' => 'required|integer|min:1|max:50',
            'max_job_counts' => 'required|integer|min:1|max:100',
            'contact_person' => 'nullable|string|max:255',
            'contact_phone' => 'nullable|string|max:20',
            'is_active' => 'boolean',
        ]);

        ServiceTeam::create($validated);

        return redirect()->route('service-teams.index')
            ->with('success', 'Service team created successfully.');
    }

    public function show(ServiceTeam $serviceTeam): View
    {
        $serviceTeam->load('services');
        return view('service-teams.show', compact('serviceTeam'));
    }

    public function edit(ServiceTeam $serviceTeam): View
    {
        return view('service-teams.edit', compact('serviceTeam'));
    }

    public function update(Request $request, ServiceTeam $serviceTeam): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'man_power' => 'required|integer|min:1|max:50',
            'max_job_counts' => 'required|integer|min:1|max:100',
            'contact_person' => 'nullable|string|max:255',
            'contact_phone' => 'nullable|string|max:20',
            'is_active' => 'boolean',
        ]);

        $serviceTeam->update($validated);

        return redirect()->route('service-teams.index')
            ->with('success', 'Service team updated successfully.');
    }

    public function destroy(ServiceTeam $serviceTeam): RedirectResponse
    {
        $serviceTeam->delete();

        return redirect()->route('service-teams.index')
            ->with('success', 'Service team deleted successfully.');
    }
}
