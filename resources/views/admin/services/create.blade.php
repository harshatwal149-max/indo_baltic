@extends('layouts.admin')

@section('title', 'Add Service | Indo Baltic Trade')

@section('page-heading', 'Add New Service')

@push('styles')
<style>
    .page-heading {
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

    .form-card {
        max-width: 950px;
        background: #fff;
        padding: 28px;
        border-radius: 11px;
        border: 1px solid #edf0f4;
        box-shadow: 0 3px 12px rgba(0,0,0,.025);
    }

    .form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 22px;
    }

    .form-group {
        margin-bottom: 22px;
    }

    .full-width {
        grid-column: 1 / -1;
    }

    label {
        display: block;
        margin-bottom: 9px;
        font-size: 13px;
        font-weight: 700;
        color: #34445a;
    }

    .required {
        color: #dc3545;
    }

    input[type="text"],
    input[type="number"],
    input[type="file"],
    select,
    textarea {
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

    .help-text {
        display: block;
        margin-top: 7px;
        color: #8490a0;
        font-size: 11px;
    }

    .error {
        display: block;
        color: #dc3545;
        font-size: 12px;
        margin-top: 6px;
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

    .form-actions {
        display: flex;
        gap: 12px;
        margin-top: 10px;
        padding-top: 22px;
        border-top: 1px solid #edf0f4;
    }

    .btn {
        display: inline-block;
        padding: 12px 20px;
        border: 0;
        border-radius: 7px;
        text-decoration: none;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
    }

    .btn-primary {
        background: #ffb900;
        color: #092c59;
    }

    .btn-primary:disabled {
        opacity: .65;
        cursor: not-allowed;
    }

    .btn-secondary {
        background: #edf1f6;
        color: #34445a;
    }

    #service-form-alert {
        display: none;
        margin-bottom: 20px;
        padding: 14px;
        border-radius: 7px;
        font-size: 13px;
        line-height: 1.6;
    }

    #service-form-alert ul {
        margin: 8px 0 0 20px;
    }

    @media(max-width: 550px) {
        .form-card {
            padding: 18px;
        }

        .form-grid {
            grid-template-columns: 1fr;
            gap: 0;
        }

        .page-heading h1 {
            font-size: 21px;
        }

        .form-actions {
            flex-direction: column;
        }

        .form-actions .btn {
            text-align: center;
        }
    }
</style>
@endpush

@section('content')

    <div class="page-heading">
        <h1>Add New Service</h1>
        <p>Create and manage a service for your website.</p>
    </div>

    <div class="form-card">

        <div id="service-form-alert" role="alert" aria-live="polite"></div>

        <form
            id="service-create-form"
            action="{{ route('admin.services.store') }}"
            method="POST"
            enctype="multipart/form-data"
        >

            @csrf

            <div class="form-grid">

                {{-- Service Title --}}
                <div class="form-group full-width">
                    <label for="title">
                        Service Title <span class="required">*</span>
                    </label>

                    <input
                        type="text"
                        id="title"
                        name="title"
                        value="{{ old('title') }}"
                        placeholder="Enter service title"
                        required
                    >

                    @error('title')
                        <span class="error">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Service Icon --}}
                <div class="form-group">
                    <label for="icon">Service Icon</label>

                    <select id="icon" name="icon">
                        <option value="ship" {{ old('icon', 'ship') == 'ship' ? 'selected' : '' }}>Ship</option>
                        <option value="bed" {{ old('icon') == 'bed' ? 'selected' : '' }}>Hotel / Bed</option>
                        <option value="cart" {{ old('icon') == 'cart' ? 'selected' : '' }}>Shopping Cart</option>
                        <option value="globe" {{ old('icon') == 'globe' ? 'selected' : '' }}>Globe</option>
                        <option value="briefcase" {{ old('icon') == 'briefcase' ? 'selected' : '' }}>Business</option>
                        <option value="shield" {{ old('icon') == 'shield' ? 'selected' : '' }}>Security</option>
                        <option value="headphones" {{ old('icon') == 'headphones' ? 'selected' : '' }}>Support</option>
                        <option value="chart" {{ old('icon') == 'chart' ? 'selected' : '' }}>Analytics</option>
                        <option value="handshake" {{ old('icon') == 'handshake' ? 'selected' : '' }}>Partnership</option>
                    </select>

                    <span class="help-text">
                        Select an icon for this service.
                    </span>

                    @error('icon')
                        <span class="error">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Display Order --}}
                <div class="form-group">
                    <label for="sort_order">Display Order</label>

                    <input
                        type="number"
                        id="sort_order"
                        name="sort_order"
                        value="{{ old('sort_order', 0) }}"
                        min="0"
                        placeholder="0"
                    >

                    @error('sort_order')
                        <span class="error">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Short Description --}}
                <div class="form-group full-width">
                    <label for="short_description">
                        Short Description
                    </label>

                    <textarea
                        id="short_description"
                        name="short_description"
                        rows="3"
                        placeholder="Enter a short description"
                    >{{ old('short_description') }}</textarea>

                    @error('short_description')
                        <span class="error">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Full Description --}}
                <div class="form-group full-width">
                    <label for="description">
                        Full Description
                    </label>

                    <textarea
                        id="description"
                        name="description"
                        rows="6"
                        placeholder="Enter complete service description"
                    >{{ old('description') }}</textarea>

                    @error('description')
                        <span class="error">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Main Display Image --}}
                <div class="form-group full-width">
                    <label for="image">Main Display Image</label>

                    <input
                        type="file"
                        id="image"
                        name="image"
                        accept=".jpg,.jpeg,.png,.webp"
                    >

                    <span class="help-text">
                        This image will be used as the main service image. JPG, JPEG, PNG, WEBP. Maximum 5 MB.
                    </span>

                    @error('image')
                        <span class="error">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Additional Gallery Images --}}
                <div class="form-group full-width">
                    <label for="gallery_images">
                        Additional Service Images
                    </label>

                    <input
                        type="file"
                        id="gallery_images"
                        name="gallery_images[]"
                        accept=".jpg,.jpeg,.png,.webp"
                        multiple
                    >

                    <span class="help-text">
                        Upload multiple images for the service detail page. Maximum 20 images, 5 MB each.
                    </span>

                    @error('gallery_images')
                        <span class="error">{{ $message }}</span>
                    @enderror

                    @foreach($errors->get('gallery_images.*') as $messages)
                        @foreach($messages as $message)
                            <span class="error">{{ $message }}</span>
                        @endforeach
                    @endforeach
                </div>

                {{-- Service Status --}}
                <div class="form-group full-width">
                    <label>Service Status</label>

                    <div class="checkbox-group">
                        <input
                            type="checkbox"
                            id="is_active"
                            name="is_active"
                            value="1"
                            {{ old('is_active', '1') == '1' ? 'checked' : '' }}
                        >

                        <label for="is_active">Active</label>
                    </div>

                    @error('is_active')
                        <span class="error">{{ $message }}</span>
                    @enderror
                </div>

            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    Save Service
                </button>

                <a
                    href="{{ route('admin.services.index') }}"
                    class="btn btn-secondary"
                >
                    Cancel
                </a>
            </div>

        </form>

    </div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const form = document.getElementById('service-create-form');
    const alertBox = document.getElementById('service-form-alert');

    if (!form || !alertBox) {
        return;
    }

    function showAlert(message, type = 'success', errors = []) {

        alertBox.innerHTML = '';
        alertBox.style.display = 'block';

        if (type === 'success') {
            alertBox.style.background = '#ecfdf3';
            alertBox.style.color = '#027a48';
            alertBox.style.border = '1px solid #abefc6';
        } else {
            alertBox.style.background = '#fff1f0';
            alertBox.style.color = '#b42318';
            alertBox.style.border = '1px solid #f5c2c0';
        }

        const heading = document.createElement('strong');
        heading.textContent = message;
        alertBox.appendChild(heading);

        if (errors.length) {
            const list = document.createElement('ul');

            errors.forEach(function (error) {
                const item = document.createElement('li');
                item.textContent = error;
                list.appendChild(item);
            });

            alertBox.appendChild(list);
        }

        alertBox.scrollIntoView({
            behavior: 'smooth',
            block: 'center'
        });
    }

    form.addEventListener('submit', async function (event) {

        event.preventDefault();

        const submitButton = form.querySelector('button[type="submit"]');
        const originalText = submitButton.textContent;

        alertBox.style.display = 'none';
        alertBox.innerHTML = '';

        submitButton.disabled = true;
        submitButton.textContent = 'Saving...';

        try {

            const response = await fetch(form.action, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: new FormData(form)
            });

            const contentType = response.headers.get('content-type') || '';

            if (!contentType.includes('application/json')) {
                throw new Error(
                    'The server returned an unexpected response. Please refresh the page and try again.'
                );
            }

            const data = await response.json();

            if (!response.ok) {

                if (response.status === 422 && data.errors) {

                    const validationErrors = Object.values(data.errors).flat();

                    showAlert(
                        'Please correct the following errors:',
                        'error',
                        validationErrors
                    );

                } else {

                    showAlert(
                        data.message || 'Unable to create service. Please try again.',
                        'error'
                    );

                }

                return;
            }

            showAlert(
                data.message || 'Service created successfully.',
                'success'
            );

            form.reset();

        } catch (error) {

            showAlert(
                error.message || 'Unable to save service. Please check your connection and try again.',
                'error'
            );

        } finally {

            submitButton.disabled = false;
            submitButton.textContent = originalText;

        }

    });

});
</script>
@endpush
