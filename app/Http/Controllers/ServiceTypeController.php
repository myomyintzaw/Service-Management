<?php

namespace App\Http\Controllers;

use App\Models\ServiceType;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class ServiceTypeController extends Controller
{
    public function index(): View
    {
        $serviceTypes = ServiceType::orderBy('name')->paginate(10);
        return view('service-types.index', compact('serviceTypes'));
    }

    public function create(): View
    {
        return view('service-types.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:service_types',
            'description' => 'nullable|string|max:500',
            'estimated_duration' => 'nullable|numeric|min:0.5|max:24',
        ]);

        ServiceType::create($validated);

        return redirect()->route('service-types.index')
            ->with('success', 'Service type created successfully.');
    }

    public function show(ServiceType $serviceType): View
    {
        $serviceType->load('services');
        return view('service-types.show', compact('serviceType'));
    }

    public function edit(ServiceType $serviceType): View
    {
        return view('service-types.edit', compact('serviceType'));
    }

    public function update(Request $request, ServiceType $serviceType): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:service_types,name,'.$serviceType->id,
            'description' => 'nullable|string|max:500',
            'estimated_duration' => 'nullable|numeric|min:0.5|max:24',
        ]);

        $serviceType->update($validated);

        return redirect()->route('service-types.index')
            ->with('success', 'Service type updated successfully.');
    }

    public function destroy(ServiceType $serviceType): RedirectResponse
    {
        // Prevent deletion if service type is being used by services
        if ($serviceType->services()->count() > 0) {
            return back()->with('error', 'Cannot delete service type that is being used by services.');
        }

        $serviceType->delete();

        return redirect()->route('service-types.index')
            ->with('success', 'Service type deleted successfully.');
    }
}
