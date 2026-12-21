@extends('layouts.app')

@section('content')

<div class="card">

    <h2>Add Property</h2>

    <p>Landlord: {{ $landlord->name }}</p>

    <form action="{{ route('landlords.properties.store', $landlord) }}"
          method="POST">

        @csrf

        <label>Property Name</label>
        <input type="text" name="property_name"
               value="{{ old('property_name') }}">
        @error('property_name') <p class="error">{{ $message }}</p> @enderror

        <label>Property Type</label>
        <select name="property_type">
            <option value="">Select Type</option>
            <option value="Apartment">Apartment</option>
            <option value="Villa">Villa</option>
            <option value="House">House</option>
            <option value="Commercial">Commercial</option>
            <option value="Plot">Plot</option>
        </select>
        @error('property_type') <p class="error">{{ $message }}</p> @enderror

        <label>Price</label>
        <input type="number" name="price" value="{{ old('price') }}">
        @error('price') <p class="error">{{ $message }}</p> @enderror

        <label>Location</label>
        <input type="text" name="location" value="{{ old('location') }}">
        @error('location') <p class="error">{{ $message }}</p> @enderror

        <label>Bedrooms</label>
        <input type="number" name="bedrooms" value="{{ old('bedrooms', 0) }}">
        @error('bedrooms') <p class="error">{{ $message }}</p> @enderror

        <label>Bathrooms</label>
        <input type="number" name="bathrooms" value="{{ old('bathrooms', 0) }}">
        @error('bathrooms') <p class="error">{{ $message }}</p> @enderror

        <label>Area (sq. ft.)</label>
        <input type="number" name="area" value="{{ old('area') }}">
        @error('area') <p class="error">{{ $message }}</p> @enderror

        <label>Description</label>
        <textarea name="description">{{ old('description') }}</textarea>

        <label>Status</label>
        <select name="status">
            <option value="Available">Available</option>
            <option value="Rented">Rented</option>
            <option value="Sold">Sold</option>
        </select>

        <button type="submit">Save Property</button>

    </form>

</div>

@endsection
