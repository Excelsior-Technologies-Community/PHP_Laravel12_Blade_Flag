@extends('layouts.app')

@section('title', 'Country List')

@section('content')
<div class="glass p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0" style="color: #38bdf8;">🌍 Country List</h2>
        <a href="{{ route('countries.create') }}" class="btn btn-primary" style="background: #6366f1; border: none; border-radius: 12px; padding: 10px 24px;">
            + Add Country
        </a>
    </div>

    <div class="glass-card mb-4">
        <div class="row g-3 align-items-center">
            <div class="col-md-6">
                <input type="text" id="liveSearch" class="search-input" placeholder="🔍 Live search countries..." value="{{ request('search') }}">
            </div>
            <div class="col-md-6 text-end">
                <span id="resultCount" class="text-muted">Total: {{ $countries->total() }}</span>
            </div>
        </div>
    </div>

    <div id="tableContainer">
        @include('countries.partials.table', ['countries' => $countries])
    </div>
</div>

@push('scripts')
<script>
    let searchTimeout;

    $('#liveSearch').on('input', function() {
        let value = $(this).val();
        clearTimeout(searchTimeout);

        searchTimeout = setTimeout(() => {
            $.ajax({
                url: '{{ route("countries.index") }}',
                type: 'GET',
                data: { search: value, ajax: 1 },
                success: function(response) {
                    $('#tableContainer').html(response.html);
                    $('#resultCount').text('Total: ' + response.total);
                    $('html, body').animate({ scrollTop: 0 }, 300);
                },
                error: function() {
                    showToast('❌ Error loading results', 'error');
                }
            });
        }, 300);
    });

    $(document).on('click', '.pagination a', function(e) {
        e.preventDefault();
        let url = $(this).attr('href');
        let search = $('#liveSearch').val();

        $.ajax({
            url: url,
            type: 'GET',
            data: { search: search, ajax: 1 },
            success: function(response) {
                $('#tableContainer').html(response.html);
                $('#resultCount').text('Total: ' + response.total);
                $('html, body').animate({ scrollTop: 0 }, 300);
            }
        });
    });

    function deleteCountry(id, name) {
        if (!confirm('Delete country: ' + name + '?')) return;

        $.ajax({
            url: '/countries/' + id,
            type: 'DELETE',
            data: {
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                if (response.success) {
                    showToast(response.message, 'success');
                    $('#liveSearch').trigger('input');
                }
            },
            error: function() {
                showToast('❌ Error deleting country', 'error');
            }
        });
    }
</script>
@endpush
@endsection