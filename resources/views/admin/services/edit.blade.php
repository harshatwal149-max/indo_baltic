@extends('layouts.admin')

@section('title', 'Edit Service | Indo Baltic Trade')

@section('page-heading', 'Edit Service')

@push('styles')
<style>
    .page-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 25px;
    }

    .page-heading h1 {
        font-size: 25px;
        color: #092c59;
        margin-bottom: 8px;
    }

    .page-heading p {
        font-size: 13px;
        color: #78869a;
    }

    .back-link {
        color: #092c59;
        text-decoration: none;
        font-size: 13px;
        font-weight: 700;
    }

    .form-card {
        max-width: 950px;
        background: #fff;
        padding: 28px;
        border-radius: 11px;
        border: 1px solid #edf0f4;
        box-shadow: 0 3px 12px rgba(0,0,0,.025);
    }

    .form-group {
        margin-bottom: 22px;
    }

    label {
        display: block;
        margin-bottom: 9px;
        font-size: 13px;
        font-weight: 700;
        color: #34445a;
    }

    input[type="text"],
    input[type="number"],
    textarea,
    input[type="file"],
    select {
        width: 100%;
        padding: 12px 13px;
        border: 1px solid #dce3ec;
        border-radius: 7px;
        font-family: Arial, sans-serif;
        font-size: 13px;
        color: #243247;
        outline: none;
        background: #fff;
    }

    input:focus,
    textarea:focus,
    select:focus {
        border-color: #174778;
        box-shadow: 0 0 0 3px rgba(23,71,120,.08);
    }

    textarea {
        resize: vertical;
        min-height: 110px;
        line-height: 1.6;
    }

    .checkbox-group {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-top: 8px;
    }

    .checkbox-group input {
        width: 17px;
        height: 17px;
        accent-color: #092c59;
    }

    .checkbox-group label {
        margin: 0;
        font-weight: 500;
    }

    .current-image {
        margin-top: 12px;
    }

    .current-image img {
        width: 140px;
        height: 100px;
        object-fit: cover;
        border-radius: 7px;
        border: 1px solid #ddd;
        display: block;
        margin-top: 8px;
    }

    .gallery-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
        gap: 15px;
        margin-top: 12px;
    }

    .gallery-item {
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 10px;
        background: #f8fafc;
    }

    .gallery-item img {
        width: 100%;
        height: 105px;
        object-fit: cover;
        border-radius: 6px;
        display: block;
        margin-bottom: 10px;
    }

    .gallery-item .checkbox-group {
        align-items: flex-start;
        margin-top: 5px;
    }

    .gallery-item .checkbox-group label {
        font-size: 11px;
        line-height: 1.4;
    }

    .help-text {
        display: block;
        margin-top: 8px;
        color: #8490a0;
        font-size: 11px;
    }

    .error {
        display: block;
        color: #dc2626;
        font-size: 12px;
        margin-top: 6px;
    }

    .alert {
        padding: 13px 16px;
        border-radius: 7px;
        margin-bottom: 20px;
        background: #fee2e2;
        color: #991b1b;
        font-size: 13px;
    }

    .form-actions {
        display: flex;
        gap: 12px;
        align-items: center;
        margin-top: 10px;
        padding-top: 22px;
        border-top: 1px solid #edf0f4;
    }

    .submit-btn,
    .cancel-btn {
        display: inline-block;
        padding: 12px 20px;
        border: 0;
        border-radius: 7px;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
    }

    .submit-btn {
        background: #ffb900;
        color: #092c59;
    }

    .submit-btn:hover {
        background: #e6a600;
    }

    .submit-btn:disabled {
        opacity: .65;
        cursor: not-allowed;
    }

    .cancel-btn {
        background: #edf1f6;
        color: #34445a;
    }

    @media(max-width: 550px) {
        .form-card {
            padding: 18px;
        }

        .page-heading {
            align-items: flex-start;
            flex-direction: column;
        }

        .page-heading h1 {
            font-size: 21px;
        }

        .form-actions {
            flex-direction: column;
        }

        .form-actions .submit-btn,
        .form-actions .cancel-btn {
            width: 100%;
            text-align: center;
        }
    }
</style>
@endpush

@section('content')

    <div class="page-heading">
        <div>
            <h1>Edit Service</h1>
            <p>Update your existing website service details.</p>
        </div>

        <a href="{{ route('admin.services.index') }}" class="back-link">
            ← Back to Services
        </a>
    </div>

    <div class="form-card">

        <div
            id="service-edit-alert"
            style="display:none; padding:13px 16px; border-radius:7px; margin-bottom:20px; font-size:13px;"
            role="alert"
            aria-live="polite">
        </div>

        @if(session('success'))
            <div class="alert" style="background:#dcfce7;color:#166534;">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert">
                Please correct the errors below.
            </div>
        @endif

        <form
            id="service-edit-form"
            action="{{ route('admin.services.update', $service) }}"
            method="POST"
            enctype="multipart/form-data">

            @csrf
            @method('PUT')

            {{-- Service Title --}}
            <div class="form-group">
                <label for="title">Service Title *</label>

                <input
                    type="text"
                    id="title"
                    name="title"
                    value="{{ old('title', $service->title) }}"
                    required
                >

                @error('title')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            {{-- Service Icon --}}
            <div class="form-group">
                <label for="icon">Service Icon</label>

                <select id="icon" name="icon">
                    <option value="ship" {{ old('icon', $service->icon ?? 'ship') == 'ship' ? 'selected' : '' }}>Ship</option>
                    <option value="bed" {{ old('icon', $service->icon) == 'bed' ? 'selected' : '' }}>Hotel / Bed</option>
                    <option value="cart" {{ old('icon', $service->icon) == 'cart' ? 'selected' : '' }}>Shopping Cart</option>
                    <option value="globe" {{ old('icon', $service->icon) == 'globe' ? 'selected' : '' }}>Globe</option>
                    <option value="briefcase" {{ old('icon', $service->icon) == 'briefcase' ? 'selected' : '' }}>Business</option>
                    <option value="shield" {{ old('icon', $service->icon) == 'shield' ? 'selected' : '' }}>Security</option>
                    <option value="headphones" {{ old('icon', $service->icon) == 'headphones' ? 'selected' : '' }}>Support</option>
                    <option value="chart" {{ old('icon', $service->icon) == 'chart' ? 'selected' : '' }}>Analytics</option>
                    <option value="handshake" {{ old('icon', $service->icon) == 'handshake' ? 'selected' : '' }}>Partnership</option>
                </select>

                <span class="help-text">
                    Select an icon for this service.
                </span>

                @error('icon')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            {{-- Short Description --}}
            <div class="form-group">
                <label for="short_description">Short Description</label>

                <textarea
                    id="short_description"
                    name="short_description"
                    rows="3"
                >{{ old('short_description', $service->short_description) }}</textarea>

                @error('short_description')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            {{-- Full Description --}}
            <div class="form-group">
                <label for="description">Full Description</label>

                <textarea
                    id="description"
                    name="description"
                    rows="6"
                >{{ old('description', $service->description) }}</textarea>

                @error('description')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            {{-- Main Display Image --}}
            <div class="form-group">
                <label for="image">Main Display Image</label>

                <input
                    type="file"
                    id="image"
                    name="image"
                    accept=".jpg,.jpeg,.png,.webp"
                >

                @if($service->image)
                    <div class="current-image">
                        <strong>Current Image:</strong>

                        <img
                            src="{{ asset('storage/' . $service->image) }}"
                            alt="{{ $service->title }}"
                        >
                    </div>
                @endif

                <small class="help-text">
                    Leave empty to keep the current image. JPG, JPEG, PNG, WEBP. Maximum 5 MB.
                </small>

                @error('image')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            {{-- Existing Gallery Images --}}
            @if(!empty($service->gallery_images))
                <div class="form-group">
                    <label>Current Gallery Images</label>

                    <span class="help-text">
                        Select the images you want to remove.
                    </span>

                    <div class="gallery-grid">
                        @foreach($service->gallery_images as $galleryImage)
                            <div class="gallery-item">

                                <img
                                    src="{{ asset('storage/' . $galleryImage) }}"
                                    alt="Service Gallery Image"
                                >

                                <div class="checkbox-group">
                                    <input
                                        type="checkbox"
                                        id="remove_gallery_{{ $loop->index }}"
                                        name="remove_gallery_images[]"
                                        value="{{ $galleryImage }}"
                                    >

                                    <label for="remove_gallery_{{ $loop->index }}">
                                        Remove this image
                                    </label>
                                </div>

                            </div>
                        @endforeach
                    </div>

                    @error('remove_gallery_images')
                        <div class="error">{{ $message }}</div>
                    @enderror

                    @foreach($errors->get('remove_gallery_images.*') as $messages)
                        @foreach($messages as $message)
                            <div class="error">{{ $message }}</div>
                        @endforeach
                    @endforeach
                </div>
            @endif

            {{-- Add New Gallery Images --}}
            <div class="form-group">
                <label for="gallery_images">Add More Gallery Images</label>

                <input
                    type="file"
                    id="gallery_images"
                    name="gallery_images[]"
                    accept=".jpg,.jpeg,.png,.webp"
                    multiple
                >

                <span class="help-text">
                    You can upload multiple additional images. Maximum 20 images per upload, 5 MB each.
                </span>

                @error('gallery_images')
                    <div class="error">{{ $message }}</div>
                @enderror

                @foreach($errors->get('gallery_images.*') as $messages)
                    @foreach($messages as $message)
                        <div class="error">{{ $message }}</div>
                    @endforeach
                @endforeach
            </div>

            {{-- Display Order --}}
            <div class="form-group">
                <label for="sort_order">Display Order</label>

                <input
                    type="number"
                    id="sort_order"
                    name="sort_order"
                    min="0"
                    value="{{ old('sort_order', $service->sort_order) }}"
                >

                @error('sort_order')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            {{-- Service Status --}}
            <div class="form-group">
                <div class="checkbox-group">
                    <input
                        type="checkbox"
                        id="is_active"
                        name="is_active"
                        value="1"
                        {{ old('is_active', $service->is_active) ? 'checked' : '' }}
                    >

                    <label for="is_active">Active Service</label>
                </div>

                @error('is_active')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            {{-- Form Actions --}}
            <div class="form-actions">
                <button type="submit" class="submit-btn">
                    Update Service
                </button>

                <a href="{{ route('admin.services.index') }}" class="cancel-btn">
                    Cancel
                </a>
            </div>

        </form>
    </div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('service-edit-form');
    const alertBox = document.getElementById('service-edit-alert');

    if (!form || !alertBox) {
        return;
    }

    form.addEventListener('submit', async function (event) {
        event.preventDefault();

        const submitButton = form.querySelector('button[type="submit"]');
        const originalButtonText = submitButton.textContent;

        alertBox.style.display = 'none';
        alertBox.textContent = '';

        submitButton.disabled = true;
        submitButton.textContent = 'Updating...';

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: new FormData(form)
            });

            const data = await response.json();

            if (!response.ok) {
                let errorMessages = [];

                if (data.errors) {
                    Object.values(data.errors).forEach(function (messages) {
                        errorMessages.push(...messages);
                    });
                } else {
                    errorMessages.push(
                        data.message || 'Something went wrong. Please try again.'
                    );
                }

                alertBox.style.background = '#fee2e2';
                alertBox.style.color = '#991b1b';
                alertBox.textContent = errorMessages.join(' | ');
                alertBox.style.display = 'block';

                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });

                return;
            }

            alertBox.style.background = '#dcfce7';
            alertBox.style.color = '#166534';
            alertBox.textContent = data.message || 'Service updated successfully!';
            alertBox.style.display = 'block';

            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });

        } catch (error) {
            alertBox.style.background = '#fee2e2';
            alertBox.style.color = '#991b1b';
            alertBox.textContent = 'Unable to update service. Please try again.';
            alertBox.style.display = 'block';

            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });

        } finally {
            submitButton.disabled = false;
            submitButton.textContent = originalButtonText;
        }
    });
});
</script>
@endpush
