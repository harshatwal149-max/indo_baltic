@extends('layouts.admin')

@section('title', 'Website Settings | Indo Baltic Trade')

@section('page-heading', 'Website Settings')

@push('styles')
<style>
    .settings-intro {
        margin-bottom: 25px;
    }

    .settings-intro h1 {
        font-size: 24px;
        color: #092c59;
        margin-bottom: 8px;
    }

    .settings-intro p {
        font-size: 13px;
        color: #78869a;
    }

    .settings-card {
        background: #fff;
        border: 1px solid #edf0f4;
        border-radius: 11px;
        padding: 25px;
        margin-bottom: 22px;
        box-shadow: 0 3px 12px rgba(0, 0, 0, .025);
    }

    .settings-card h3 {
        color: #092c59;
        font-size: 16px;
        font-weight: 800;
        margin-bottom: 8px;
    }

    .settings-card .description {
        color: #78869a;
        font-size: 13px;
        margin-bottom: 22px;
    }

    .upload-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 25px;
    }

    .upload-box {
        border: 1px solid #edf0f4;
        border-radius: 10px;
        padding: 20px;
    }

    .upload-box label {
        display: block;
        color: #092c59;
        font-size: 13px;
        font-weight: 700;
        margin-bottom: 12px;
    }

    .preview-box {
        height: 145px;
        border: 1px dashed #d7dfe9;
        border-radius: 9px;
        background: #f8fafc;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 15px;
        margin-bottom: 15px;
        overflow: hidden;
    }

    .logo-preview {
        max-width: 100%;
        max-height: 110px;
        object-fit: contain;
    }

    .favicon-preview {
        width: 64px;
        height: 64px;
        object-fit: contain;
    }

    .empty-preview {
        color: #9aa6b5;
        font-size: 12px;
        text-align: center;
    }

    .upload-box input[type="file"] {
        width: 100%;
        font-size: 12px;
        color: #78869a;
    }

    .upload-help {
        display: block;
        color: #8a96a5;
        font-size: 11px;
        margin-top: 9px;
    }

    .form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-group.full-width {
        grid-column: 1 / -1;
    }

    .form-group label {
        display: block;
        color: #092c59;
        font-size: 13px;
        font-weight: 700;
        margin-bottom: 9px;
    }

    .form-group input,
    .form-group textarea {
        width: 100%;
        padding: 12px 13px;
        border: 1px solid #dfe5ed;
        border-radius: 7px;
        outline: none;
        font-size: 13px;
        color: #243247;
        font-family: Arial, sans-serif;
        box-sizing: border-box;
    }

    .form-group input:focus,
    .form-group textarea:focus {
        border-color: #092c59;
    }

    .form-group textarea {
        min-height: 105px;
        resize: vertical;
        line-height: 1.6;
    }

    .form-help {
        display: block;
        color: #8a96a5;
        font-size: 11px;
        margin-top: 7px;
    }

    .save-btn {
        background: #092c59;
        color: #fff;
        border: 0;
        border-radius: 7px;
        padding: 12px 23px;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        transition: .2s ease;
    }

    .save-btn:hover {
        background: #12447f;
    }

    .alert-success {
        background: #eaf8f0;
        color: #16834e;
        border: 1px solid #ccebd9;
        border-radius: 8px;
        padding: 12px 15px;
        font-size: 13px;
        margin-bottom: 20px;
    }

    .alert-error {
        background: #fff0f0;
        color: #c0392b;
        border: 1px solid #f3cccc;
        border-radius: 8px;
        padding: 12px 15px;
        font-size: 13px;
        margin-bottom: 20px;
    }

    @media (max-width: 700px) {
        .upload-grid,
        .form-grid {
            grid-template-columns: 1fr;
        }

        .settings-card {
            padding: 18px;
        }
    }
</style>
@endpush

@section('content')

    <div class="settings-intro">
        <h1>Website Branding</h1>
        <p>Manage your website logo, favicon, website identity and business contact information from one place.</p>
    </div>

    @if(session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert-error">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    {{-- Logo & Favicon Settings --}}
    <div class="settings-card">

        <h3>Logo & Favicon Settings</h3>

        <p class="description">
            Upload your website logo and favicon. These settings will be used
            across your website and admin panel.
        </p>

        <form action="{{ route('admin.website-settings.update') }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            <div class="upload-grid">

                {{-- Website Logo --}}
                <div class="upload-box">

                    <label for="logo">Website Logo</label>

                    <div class="preview-box">
                        @if($settings && $settings->logo)
                            <img
                                src="{{ asset('storage/' . $settings->logo) }}"
                                alt="Website Logo"
                                class="logo-preview"
                            >
                        @else
                            <span class="empty-preview">
                                No logo uploaded yet
                            </span>
                        @endif
                    </div>

                    <input
                        type="file"
                        name="logo"
                        id="logo"
                        accept=".png,.jpg,.jpeg,.webp,.svg"
                    >

                    <span class="upload-help">
                        PNG, JPG, JPEG, WEBP or SVG. Maximum size: 2 MB.
                    </span>

                </div>

                {{-- Website Favicon --}}
                <div class="upload-box">

                    <label for="favicon">Website Favicon</label>

                    <div class="preview-box">
                        @if($settings && $settings->favicon)
                            <img
                                src="{{ asset('storage/' . $settings->favicon) }}"
                                alt="Website Favicon"
                                class="favicon-preview"
                            >
                        @else
                            <span class="empty-preview">
                                No favicon uploaded yet
                            </span>
                        @endif
                    </div>

                    <input
                        type="file"
                        name="favicon"
                        id="favicon"
                        accept=".png,.jpg,.jpeg,.ico,.webp"
                    >

                    <span class="upload-help">
                        PNG, JPG, JPEG, ICO or WEBP. Maximum size: 1 MB.
                    </span>

                </div>

            </div>

            <div style="margin-top: 25px;">
                <button type="submit" class="save-btn">
                    Save Website Settings
                </button>
            </div>

        </form>

    </div>

    {{-- Website Identity Settings --}}
    <div class="settings-card">

        <h3>Website Identity</h3>

        <p class="description">
            Manage your website name and tagline displayed across your website.
        </p>

        <form action="{{ route('admin.website-settings.update') }}"
              method="POST">

            @csrf

            <div class="form-grid">

                {{-- Website Name --}}
                <div class="form-group">
                    <label for="website_name">Website Name</label>

                    <input
                        type="text"
                        name="website_name"
                        id="website_name"
                        value="{{ old('website_name', $settings->website_name ?? '') }}"
                        placeholder="Enter website name"
                        maxlength="255"
                    >
                </div>

                {{-- Website Tagline --}}
                <div class="form-group">
                    <label for="website_tagline">Website Tagline</label>

                    <input
                        type="text"
                        name="website_tagline"
                        id="website_tagline"
                        value="{{ old('website_tagline', $settings->website_tagline ?? '') }}"
                        placeholder="Enter website tagline"
                        maxlength="255"
                    >
                </div>

            </div>

            <button type="submit" class="save-btn">
                Save Website Identity
            </button>

        </form>

    </div>

    {{-- Business Contact Information --}}
    <div class="settings-card">

        <h3>Business Contact Information</h3>

        <p class="description">
            Manage your business phone, email, address and Google Maps location
            from this section. Leave any field blank to hide that information
            wherever it is displayed on the website.
        </p>

        <form action="{{ route('admin.contact-settings.update') }}"
              method="POST">

            @csrf

            <div class="form-grid">

                {{-- Business Phone --}}
                <div class="form-group">
                    <label for="footer_phone">Business Phone</label>

                    <input
                        type="text"
                        name="footer_phone"
                        id="footer_phone"
                        value="{{ old('footer_phone', $settings->footer_phone ?? '') }}"
                        placeholder="+371 28 830 685"
                    >
                </div>

                {{-- Business Email --}}
                <div class="form-group">
                    <label for="footer_email">Business Email</label>

                    <input
                        type="email"
                        name="footer_email"
                        id="footer_email"
                        value="{{ old('footer_email', $settings->footer_email ?? '') }}"
                        placeholder="info@indobaltictrade.lv"
                    >
                </div>

                {{-- Business Address --}}
                <div class="form-group full-width">
                    <label for="footer_address">Business Address</label>

                    <textarea
                        name="footer_address"
                        id="footer_address"
                        placeholder="Enter your complete business address..."
                    >{{ old('footer_address', $settings->footer_address ?? '') }}</textarea>
                </div>

                {{-- Google Maps URL --}}
                <div class="form-group full-width">
                    <label for="footer_map_url">Google Maps URL</label>

                    <input
                        type="url"
                        name="footer_map_url"
                        id="footer_map_url"
                        value="{{ old('footer_map_url', $settings->footer_map_url ?? '') }}"
                        placeholder="https://maps.google.com/..."
                    >

                    <span class="form-help">
                        Paste the Google Maps link for your business location.
                    </span>
                </div>

            </div>

            <button type="submit" class="save-btn">
                Save Contact Information
            </button>

        </form>

    </div>

@endsection
