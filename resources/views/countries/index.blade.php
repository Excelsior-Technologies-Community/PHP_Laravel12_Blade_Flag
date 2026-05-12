@extends('layouts.app')

@section('content')

<div class="container mt-4">
<!-- add country -->
    <div class="d-flex justify-content-between mb-3">
        <h2>Country List</h2>

        <a href="{{ route('countries.create') }}" class="btn btn-primary">
            Add Country
        </a>
    </div>

    <form method="GET" class="mb-3">
        <input type="text" name="search" class="form-control" placeholder="Search Country">
    </form>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Flag</th>
                <th>Country</th>
                <th>Code</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>
            @forelse($countries as $country)
            <tr>
                <td>{{ $country->id }}</td>

                <td>
                    @if($country->flag)
                        <img src="{{ asset('flags/'.$country->flag) }}" width="70">
                    @endif
                </td>

                <td>{{ $country->country_name }}</td>
                <td>{{ $country->country_code }}</td>

                <td>
                    @if($country->status == 1)
                        Active
                    @else
                        Inactive
                    @endif
                </td>

                <td>
                    <a href="{{ route('countries.edit', $country->id) }}" class="btn btn-warning btn-sm">
                        Edit
                    </a>

                    <form action="{{ route('countries.destroy', $country->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')

                        <button type="submit" class="btn btn-danger btn-sm">
                            Delete
                        </button>
                    </form>
                </td>
            </tr>

            @empty
            <tr>
                <td colspan="6" class="text-center">
                    No Countries Found
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    {{ $countries->links() }}

</div>

@endsection