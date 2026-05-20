@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 m-0">Cars</h1>
        <a href="{{ route('cars.create') }}" class="btn btn-primary">+ Add Car</a>
    </div>

    <div class="card">
        <div class="card-body">
            @if($cars->count() === 0)
                <p class="mb-0">No cars yet.</p>
            @else
                <div class="table-responsive">
                    <table class="table table-striped align-middle">
                        <thead>
                        <tr>
                            <th style="width: 70px;">ID</th>
                            <th>Reg #</th>
                            <th>Brand</th>
                            <th>Model</th>
                            <th>Owner</th>
                            <th style="width: 180px;">Actions</th>
                        </tr>
                        </thead>

                        <tbody>
                        @foreach($cars as $car)
                            <tr>
                                <td>{{ $car->id }}</td>
                                <td>{{ $car->reg_number }}</td>
                                <td>{{ $car->brand }}</td>
                                <td>{{ $car->model }}</td>

                                <td>
                                    @if($car->owner)
                                        {{ $car->owner->name }} {{ $car->owner->surname }}
                                    @else
                                        <span>Owner not found</span>
                                    @endif
                                </td>

                                <td class="d-flex gap-2">
                                    <a class="btn btn-sm btn-outline-secondary" href="{{ route('cars.edit', $car) }}">
                                        Edit
                                    </a>

                                    <form method="POST"
                                          action="{{ route('cars.destroy', $car) }}"
                                          onsubmit="return confirm('Delete this car?');">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger" type="submit">
                                            Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>

                    </table>
                </div>

                {{ $cars->links() }}
            @endif
        </div>
    </div>
@endsection
