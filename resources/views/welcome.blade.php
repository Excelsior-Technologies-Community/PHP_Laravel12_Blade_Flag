@extends('layouts.app')

@section('title', 'Country Flags')

@section('content')
<div class="glass p-4">
    <h1 class="text-center mb-4" style="color: #38bdf8;">🌍 Country Flags</h1>

    <div class="glass-card mb-4">
        <input type="text" id="searchCountry" class="search-input" placeholder="🔍 Search country...">
        <div id="searchResults" class="mt-3" style="display: none;"></div>
    </div>

    <div class="row g-3" id="countryGrid">
        @forelse($countries as $country)
            <div class="col-6 col-md-3 col-lg-2 country-item" data-name="{{ strtolower($country->country_name) }}">
                <div class="glass-card text-center p-3 h-100" style="transition: all 0.3s; cursor: pointer;">
                    <div class="position-relative">
                        <img src="{{ asset('flags/' . $country->flag) }}" alt="{{ $country->country_name }}"
                             class="img-fluid rounded-circle" style="width: 80px; height: 80px; object-fit: cover; border: 2px solid rgba(255,255,255,0.1);">
                        <span class="favorite position-absolute top-0 end-0" style="cursor: pointer; font-size: 22px; text-shadow: 0 2px 8px rgba(0,0,0,0.5);">☆</span>
                    </div>
                    <p class="mt-2 mb-0 small fw-bold">{{ $country->country_name }}</p>
                    <small class="text-muted">{{ $country->country_code }}</small>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <p class="text-muted">No countries found</p>
            </div>
        @endforelse
    </div>
</div>

@push('scripts')
<script>
    const searchInput = document.getElementById('searchCountry');
    const countryGrid = document.getElementById('countryGrid');
    const searchResults = document.getElementById('searchResults');
    let searchTimeout;

    searchInput.addEventListener('input', function() {
        let value = this.value.trim().toLowerCase();
        clearTimeout(searchTimeout);

        if (value.length < 1) {
            document.querySelectorAll('.country-item').forEach(item => item.style.display = '');
            searchResults.style.display = 'none';
            return;
        }

        searchTimeout = setTimeout(() => {
            fetch('{{ route("countries.search") }}?query=' + encodeURIComponent(value))
                .then(response => response.json())
                .then(data => {
                    if (data.length === 0) {
                        searchResults.innerHTML = '<div class="text-center text-muted py-3">No countries found</div>';
                        searchResults.style.display = 'block';
                        return;
                    }

                    let html = '<div class="row g-2">';
                    data.forEach(country => {
                        html += `
                            <div class="col-6 col-md-4 col-lg-3">
                                <div class="glass-card text-center p-2">
                                    <img src="{{ asset('flags/') }}/${country.flag}" alt="${country.country_name}"
                                         class="img-fluid rounded-circle" style="width: 60px; height: 60px; object-fit: cover;">
                                    <p class="mt-1 mb-0 small">${country.country_name}</p>
                                    <small class="text-muted">${country.country_code}</small>
                                </div>
                            </div>
                        `;
                    });
                    html += '</div>';
                    searchResults.innerHTML = html;
                    searchResults.style.display = 'block';
                })
                .catch(() => {});
        }, 300);
    });

    document.querySelectorAll('.favorite').forEach((star, index) => {
        let favorites = JSON.parse(localStorage.getItem('country_favorites') || '[]');
        if (favorites.includes(index)) {
            star.innerHTML = '★';
            star.style.color = 'gold';
        }

        star.onclick = function() {
            this.classList.toggle('active');
            if (this.innerHTML === '★') {
                this.innerHTML = '☆';
                this.style.color = '';
                favorites = favorites.filter(x => x != index);
            } else {
                this.innerHTML = '★';
                this.style.color = 'gold';
                favorites.push(index);
            }
            localStorage.setItem('country_favorites', JSON.stringify(favorites));
        };
    });
</script>
@endpush
@endsection