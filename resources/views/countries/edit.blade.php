@extends('layouts.app')

@section('content')

<div class="container mt-4">

    <div class="card">
        <div class="card-header">
            <h3>Edit Country</h3>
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

            <form action="{{ route('countries.update', $country->id) }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Country Name</label>

                    <input type="text"
                           name="country_name"
                           class="form-control"
                           value="{{ $country->country_name }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Country Code</label>

                    <input type="text"
                           name="country_code"
                           class="form-control"
                           value="{{ $country->country_code }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Old Flag</label>
                    <br>

                    @if($country->flag)
                        <img src="{{ asset('flags/'.$country->flag) }}"
                             width="100"
                             class="mb-2">
                    @endif
                </div>

                <div class="mb-3">
                    <label class="form-label">New Flag</label>

                    <input type="file"
                           name="flag"
                           class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label">Status</label>

                    <select name="status" class="form-control">

                        <option value="1"
                            {{ $country->status == 1 ? 'selected' : '' }}>
                            Active
                        </option>

                        <option value="0"
                            {{ $country->status == 0 ? 'selected' : '' }}>
                            Inactive
                        </option>

                    </select>
                </div>

                <button type="submit" class="btn btn-primary">
                    Update Country
                </button>

                <a href="{{ route('countries.index') }}"
                   class="btn btn-secondary">
                    Back
                </a>

            </form>

        </div>
    </div>

</div>

@endsection