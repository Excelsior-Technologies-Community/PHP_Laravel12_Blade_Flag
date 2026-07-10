<div class="table-responsive">
    <table class="table table-hover" style="background: rgba(255,255,255,0.05); border-radius: 16px; overflow: hidden;">
        <thead>
            <tr style="border-bottom: 2px solid rgba(99,102,241,0.2);">
                <th>ID</th>
                <th>Flag</th>
                <th>Country</th>
                <th>Code</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($countries as $country)
            <tr>
                <td>{{ $country->id }}</td>
                <td>
                    @if($country->flag)
                        <img src="{{ asset('flags/' . $country->flag) }}" alt="{{ $country->country_name }}"
                             style="width: 50px; height: 50px; border-radius: 50%; object-fit: cover; border: 2px solid rgba(255,255,255,0.1);">
                    @endif
                </td>
                <td class="fw-bold">{{ $country->country_name }}</td>
                <td><span class="badge bg-secondary">{{ $country->country_code }}</span></td>
                <td>
                    <span class="badge {{ $country->status ? 'bg-success' : 'bg-danger' }}">
                        {{ $country->status ? 'Active' : 'Inactive' }}
                    </span>
                </td>
                <td>
                    <div class="d-flex gap-2">
                        <a href="{{ route('countries.edit', $country->id) }}" class="btn btn-warning btn-sm" style="border-radius: 10px;">
                            ✏️
                        </a>
                        <button onclick="deleteCountry({{ $country->id }}, '{{ $country->country_name }}')" class="btn btn-danger btn-sm" style="border-radius: 10px;">
                            🗑️
                        </button>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center py-4">
                    <div class="text-muted">📭 No countries found</div>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-3">
    {{ $countries->appends(['search' => request('search')])->links() }}
</div>