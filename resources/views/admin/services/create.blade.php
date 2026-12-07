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

    .btn-secondary {
        background: #edf1f6;
        color: #34445a;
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

        <form action="{{ route('admin.services.store') }}"
            method="POST"
            enctype="multipart/form-data">

            @csrf

            <div class="form-grid">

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

                <div class="form-group full-width">
                    <label for="image">Service Image</label>

                    <input
                        type="file"
                        id="image"
                        name="image"
                        accept=".jpg,.jpeg,.png,.webp"
                    >

                    <span class="help-text">
                        Allowed formats: JPG, JPEG, PNG, WEBP. Maximum size: 2 MB.
                    </span>

                    @error('image')
                        <span class="error">{{ $message }}</span>
                    @enderror
                </div>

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

                <div class="form-group">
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

                <a href="{{ route('admin.services.index') }}"
                    class="btn btn-secondary">
                    Cancel
                </a>
            </div>

        </form>

    </div>

@endsection
