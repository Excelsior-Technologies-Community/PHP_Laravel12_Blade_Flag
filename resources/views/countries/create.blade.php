@extends('layouts.app')

@section('content')

<div class="container mt-4">

    <div class="card">
        <div class="card-header">
            <h3>Add Country</h3>
        </div>

        <div class="card-body">

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('countries.store') }}" method="POST" enctype="multipart/form-data">

                @csrf

                <div class="mb-3">
                    <label class="form-label">Country Name</label>

                    <input type="text"
                           name="country_name"
                           class="form-control"
                           value="{{ old('country_name') }}"
                           placeholder="Enter Country Name">
                </div>

                <div class="mb-3">
                    <label class="form-label">Country Code</label>

                    <input type="text"
                           name="country_code"
                           class="form-control"
                           value="{{ old('country_code') }}"
                           placeholder="Enter Country Code">
                </div>

                <div class="mb-3">
                    <label class="form-label">Flag Image</label>

                    <input type="file"
                           name="flag"
                           class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label">Status</label>

                    <select name="status" class="form-control">
                        <option value="1">Active</option>
                        <option value="0">Inactive</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-success">
                    Save Country
                </button>

                <a href="{{ route('countries.index') }}" class="btn btn-secondary">
                    Back
                </a>

            </form>

        </div>
    </div>

</div>

@endsection