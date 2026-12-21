@extends('layouts.app')

@section('content')

<div class="card">

    <h2>Properties of {{ $landlord->name }}</h2>

    <a href="{{ route('landlords.properties.create', $landlord) }}"
       class="btn">
        + Add Property
    </a>

    <br><br>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Property</th>
                <th>Type</th>
                <th>Price</th>
                <th>Location</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            @forelse($properties as $property)

                <tr>
                    <td>{{ $property->id }}</td>
                    <td>{{ $property->property_name }}</td>
                    <td>{{ $property->property_type }}</td>
                    <td>₹{{ number_format($property->price) }}</td>
                    <td>{{ $property->location }}</td>
                    <td>{{ $property->status }}</td>

                    <td>
                        <a href="{{ route('landlords.properties.show', [$landlord, $property]) }}">
                            View
                        </a>

                        <a href="{{ route('landlords.properties.edit', [$landlord, $property]) }}">
                            Edit
                        </a>

                        <form action="{{ route('landlords.properties.destroy', [$landlord, $property]) }}"
                              method="POST"
                              onsubmit="return confirm('Delete this property?')">

                            @csrf
                            @method('DELETE')

                            <button type="submit" class="danger">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>

            @empty
                <tr>
                    <td colspan="7">No properties found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $properties->links() }}

</div>

@endsection
