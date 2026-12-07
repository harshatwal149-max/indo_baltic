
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
    input[type="file"] {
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
    textarea:focus {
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

        <form action="{{ route('admin.services.update', $service) }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf
            @method('PUT')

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

            <div class="form-group">
                <label for="image">Service Image</label>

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
                    Leave empty to keep the current image. Maximum size: 2 MB.
                </small>

                @error('image')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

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
