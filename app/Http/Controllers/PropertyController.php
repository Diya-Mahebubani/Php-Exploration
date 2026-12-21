<?php

namespace App\Http\Controllers;

use App\Models\Landlord;
use App\Models\Property;
use Illuminate\Http\Request;

class PropertyController extends Controller
{
    // READ: Display landlord properties
    public function index(Landlord $landlord)
    {
        $properties = $landlord->properties()->latest()->paginate(10);

        return view('properties.index', compact(
            'landlord',
            'properties'
        ));
    }

    // CREATE: Display property form
    public function create(Landlord $landlord)
    {
        return view('properties.create', compact('landlord'));
    }

    // CREATE: Save property
    public function store(Request $request, Landlord $landlord)
    {
        $validated = $request->validate([
            'property_name' => 'required|string|max:255',
            'property_type' => 'required|string',
            'price' => 'required|numeric|min:0',
            'location' => 'required|string|max:255',
            'bedrooms' => 'required|integer|min:0',
            'bathrooms' => 'required|integer|min:0',
            'area' => 'required|integer|min:1',
            'description' => 'nullable|string',
            'status' => 'required|in:Available,Rented,Sold'
        ]);

        $landlord->properties()->create($validated);

        return redirect()
            ->route('landlords.properties.index', [
    'landlord' => $landlord->id
])
            ->with('success', 'Property added successfully!');
    }

    // READ: View individual property
    public function show(Landlord $landlord, Property $property)
    {
        abort_unless(
            $property->landlord_id === $landlord->id,
            404
        );

        return view('properties.show', compact(
            'landlord',
            'property'
        ));
    }

    // UPDATE: Display edit form
    public function edit(Landlord $landlord, Property $property)
    {
        abort_unless(
            $property->landlord_id === $landlord->id,
            404
        );

        return view('properties.edit', compact(
            'landlord',
            'property'
        ));
    }

    // UPDATE: Save changes
    public function update(
        Request $request,
        Landlord $landlord,
        Property $property
    ) {
        abort_unless(
            $property->landlord_id === $landlord->id,
            404
        );

        $validated = $request->validate([
            'property_name' => 'required|string|max:255',
            'property_type' => 'required|string',
            'price' => 'required|numeric|min:0',
            'location' => 'required|string|max:255',
            'bedrooms' => 'required|integer|min:0',
            'bathrooms' => 'required|integer|min:0',
            'area' => 'required|integer|min:1',
            'description' => 'nullable|string',
            'status' => 'required|in:Available,Rented,Sold'
        ]);

        $property->update($validated);

        return redirect()
            ->route('landlords.properties.index', $landlord)
            ->with('success', 'Property updated successfully!');
    }

    // DELETE: Remove property
    public function destroy(
        Landlord $landlord,
        Property $property
    ) {
        abort_unless(
            $property->landlord_id === $landlord->id,
            404
        );

        $property->delete();

        return redirect()
            ->route('landlords.properties.index', $landlord)
            ->with('success', 'Property deleted successfully!');
    }
}
