@extends('layouts.app')

@section('content')

<div class="card">

    <h2>Edit Property</h2>

    <form action="{{ route('landlords.properties.update', [$landlord, $property]) }}"
          method="POST">

        @csrf
        @method('PUT')

        <label>Property Name</label>
        <input type="text" name="property_name"
               value="{{ old('property_name', $property->property_name) }}">

        <label>Property Type</label>
        <select name="property_type">
            @foreach(['Apartment', 'Villa', 'House', 'Commercial', 'Plot'] as $type)
                <option value="{{ $type }}"
                    @selected(old('property_type', $property->property_type) == $type)>
                    {{ $type }}
                </option>
            @endforeach
        </select>

        <label>Price</label>
        <input type="number" name="price"
               value="{{ old('price', $property->price) }}">

        <label>Location</label>
        <input type="text" name="location"
               value="{{ old('location', $property->location) }}">

        <label>Bedrooms</label>
        <input type="number" name="bedrooms"
               value="{{ old('bedrooms', $property->bedrooms) }}">

        <label>Bathrooms</label>
        <input type="number" name="bathrooms"
               value="{{ old('bathrooms', $property->bathrooms) }}">

        <label>Area</label>
        <input type="number" name="area"
               value="{{ old('area', $property->area) }}">

        <label>Description</label>
        <textarea name="description">{{ old('description', $property->description) }}</textarea>

        <label>Status</label>
        <select name="status">
            @foreach(['Available', 'Rented', 'Sold'] as $status)
                <option value="{{ $status }}"
                    @selected(old('status', $property->status) == $status)>
                    {{ $status }}
                </option>
            @endforeach
        </select>

        <button type="submit">Update Property</button>

    </form>

</div>

@endsection
