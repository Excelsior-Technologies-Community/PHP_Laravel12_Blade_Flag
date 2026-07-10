@extends('layouts.app')

@section('title', 'Edit Country')

@section('content')
<div class="glass p-4" style="max-width: 700px; margin: auto;">
    <h2 class="mb-4" style="color: #38bdf8;">✏️ Edit Country</h2>

    <form id="countryForm" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label fw-bold">Country Name</label>
                <input type="text" name="country_name" class="form-control" style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); color: inherit; border-radius: 12px; padding: 12px;" value="{{ $country->country_name }}" required>
            </div>

            <div class="col-md-6">
                <label class="form-label fw-bold">Country Code</label>
                <input type="text" name="country_code" class="form-control" style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); color: inherit; border-radius: 12px; padding: 12px;" value="{{ $country->country_code }}" required>
            </div>

            <div class="col-12">
                <label class="form-label fw-bold">Current Flag</label>
                <div class="mb-2">
                    @if($country->flag)
                        <img src="{{ asset('flags/' . $country->flag) }}" alt="{{ $country->country_name }}"
                             style="width: 80px; height: 80px; border-radius: 12px; object-fit: cover; border: 2px solid rgba(255,255,255,0.1);">
                    @endif
                </div>
            </div>

            <div class="col-12">
                <label class="form-label fw-bold">New Flag (Optional)</label>
                <input type="file" name="flag" id="flagInput" class="form-control" style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); color: inherit; border-radius: 12px; padding: 12px;" accept="image/*">
            </div>

            <div class="col-12">
                <div id="livePreview" class="live-preview-box">
                    <p class="text-muted small">🖼️ Live Preview</p>
                    <img id="previewImage" class="preview-image" src="#" alt="Flag Preview">
                </div>
            </div>

            <div class="col-12">
                <label class="form-label fw-bold">Status</label>
                <select name="status" class="form-control" style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); color: inherit; border-radius: 12px; padding: 12px;">
                    <option value="1" {{ $country->status ? 'selected' : '' }}>Active</option>
                    <option value="0" {{ !$country->status ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>

            <div class="col-12 d-flex gap-3 mt-3">
                <button type="submit" class="btn btn-primary" style="background: #6366f1; border: none; border-radius: 12px; padding: 12px 30px; flex: 1;">
                    💾 Update Country
                </button>
                <a href="{{ route('countries.index') }}" class="btn btn-secondary" style="border-radius: 12px; padding: 12px 30px;">
                    Back
                </a>
            </div>
        </div>
    </form>
</div>

@push('scripts')
<script>
    document.getElementById('flagInput').addEventListener('change', function() {
        const file = this.files[0];
        const previewBox = document.getElementById('livePreview');
        const previewImage = document.getElementById('previewImage');

        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                previewImage.src = e.target.result;
                previewBox.classList.add('show');
            };
            reader.readAsDataURL(file);
        } else {
            previewBox.classList.remove('show');
        }
    });

    $('#countryForm').on('submit', function(e) {
        e.preventDefault();
        const formData = new FormData(this);
        const id = {{ $country->id }};

        $.ajax({
            url: '/countries/' + id,
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.success) {
                    showToast(response.message, 'success');
                    setTimeout(() => {
                        window.location.href = '{{ route("countries.index") }}';
                    }, 1500);
                }
            },
            error: function(xhr) {
                let errors = xhr.responseJSON?.errors || {};
                let msg = 'Validation errors:\n';
                Object.values(errors).forEach(err => {
                    msg += '• ' + err[0] + '\n';
                });
                showToast(msg, 'error');
            }
        });
    });
</script>
@endpush
@endsection