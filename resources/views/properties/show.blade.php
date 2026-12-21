@extends('layouts.app')

@section('content')

<div class="card">

    <h2>{{ $property->property_name }}</h2>

    <p><strong>Landlord:</strong> {{ $landlord->name }}</p>

    <p><strong>Type:</strong> {{ $property->property_type }}</p>

    <p><strong>Price:</strong> ₹{{ number_format($property->price) }}</p>

    <p><strong>Location:</strong> {{ $property->location }}</p>

    <p><strong>Bedrooms:</strong> {{ $property->bedrooms }}</p>

    <p><strong>Bathrooms:</strong> {{ $property->bathrooms }}</p>

    <p><strong>Area:</strong> {{ $property->area }} sq. ft.</p>

    <p><strong>Status:</strong> {{ $property->status }}</p>

    <p><strong>Description:</strong> {{ $property->description }}</p>

    <a href="{{ route('landlords.properties.index', $landlord) }}">
        Back to Properties
    </a>

</div>

@endsection
