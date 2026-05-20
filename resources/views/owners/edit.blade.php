@extends('layouts.app')

@section('content')

    <h2>Edit Owner</h2>

    <form method="POST" action="{{ route('owners.update',$owner) }}">

        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Name</label>
            <input type="text"
                   name="name"
                   value="{{ $owner->name }}"
                   class="form-control">
        </div>

        <div class="mb-3">
            <label>Surname</label>
            <input type="text"
                   name="surname"
                   value="{{ $owner->surname }}"
                   class="form-control">
        </div>

        <button class="btn btn-primary">
            Update
        </button>

    </form>


    <hr class="my-4">

    <h3>Cars of this owner</h3>

    @if($owner->cars->count() === 0)

        <p>No cars for this owner.</p>

    @else

        <table class="table table-bordered">

            <tr>
                <th>ID</th>
                <th>Reg Number</th>
                <th>Brand</th>
                <th>Model</th>
                <th>Owner</th>
                <th>Actions</th>
            </tr>

            @foreach($owner->cars as $car)

                <tr>
                    <td>{{ $car->id }}</td>
                    <td>{{ $car->reg_number }}</td>
                    <td>{{ $car->brand }}</td>
                    <td>{{ $car->model }}</td>

                    <td>
                        {{ $car->owner->name }} {{ $car->owner->surname }}
                    </td>

                    <td>
                        <a href="{{ route('cars.edit',$car) }}" class="btn btn-warning btn-sm">
                            Edit
                        </a>
                    </td>

                </tr>

            @endforeach

        </table>

    @endif

@endsection
