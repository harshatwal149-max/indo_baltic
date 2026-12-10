@extends('layouts.admin')

@section('title', 'Hero Banner | Indo Baltic Trade')

@section('page-heading', 'Hero Banner')

@push('styles')
<style>
    .hero-settings-intro {
        margin-bottom: 25px;
    }

    .hero-settings-intro h1 {
        font-size: 24px;
        color: #092c59;
        margin-bottom: 8px;
    }

    .hero-settings-intro p {
        font-size: 13px;
        color: #78869a;
    }

    .hero-settings-card {
        background: #fff;
        border: 1px solid #edf0f4;
        border-radius: 11px;
        padding: 25px;
        margin-bottom: 22px;
        box-shadow: 0 3px 12px rgba(0, 0, 0, .025);
    }

    .hero-settings-card h3 {
        color: #092c59;
        font-size: 16px;
        font-weight: 800;
        margin-bottom: 8px;
    }

    .hero-settings-card .description {
        color: #78869a;
        font-size: 13px;
        margin-bottom: 22px;
        line-height: 1.6;
    }

    /* Hero Background Image */

    .hero-upload-box {
        border: 1px solid #edf0f4;
        border-radius: 10px;
        padding: 20px;
    }

    .hero-upload-box label {
        display: block;
        color: #092c59;
        font-size: 13px;
        font-weight: 700;
        margin-bottom: 12px;
    }

    .hero-preview-box {
        width: 100%;
        height: 300px;
        border: 1px dashed #d7dfe9;
        border-radius: 9px;
        background: #f8fafc;
        overflow: hidden;
        margin-bottom: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .hero-image-preview {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .hero-upload-box input[type="file"] {
        width: 100%;
        font-size: 13px;
        color: #78869a;
        padding: 12px;
        border: 1px dashed #d7dfe9;
        border-radius: 7px;
        background: #f8fafc;
        box-sizing: border-box;
        cursor: pointer;
    }

    .hero-upload-box input[type="file"]::file-selector-button {
        background: #092c59;
        color: #fff;
        border: none;
        border-radius: 5px;
        padding: 9px 15px;
        margin-right: 12px;
        font-size: 12px;
        cursor: pointer;
    }

    .hero-upload-help {
        display: block;
        color: #8a96a5;
        font-size: 12px;
        margin-top: 10px;
        line-height: 1.7;
    }

    /* Hero Content Fields */

    .hero-form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
    }

    .hero-form-group {
        margin-bottom: 5px;
    }

    .hero-form-group.full-width {
        grid-column: 1 / -1;
    }

    .hero-form-group label {
        display: block;
        color: #092c59;
        font-size: 13px;
        font-weight: 700;
        margin-bottom: 9px;
    }

    .hero-form-group input,
    .hero-form-group textarea {
        width: 100%;
        padding: 12px 13px;
        border: 1px solid #dfe5ed;
        border-radius: 7px;
        outline: none;
        font-size: 13px;
        color: #243247;
        font-family: Arial, sans-serif;
        box-sizing: border-box;
        transition: border-color .2s ease;
    }

    .hero-form-group input:focus,
    .hero-form-group textarea:focus {
        border-color: #092c59;
    }

    .hero-form-group textarea {
        min-height: 120px;
        resize: vertical;
        line-height: 1.7;
    }

    .hero-form-help {
        display: block;
        color: #8a96a5;
        font-size: 11px;
        margin-top: 7px;
        line-height: 1.6;
    }

    .hero-required {
        color: #c0392b;
    }

    /* Save Button */

    .hero-save-btn {
        background: #092c59;
        color: #fff;
        border: 0;
        border-radius: 7px;
        padding: 13px 25px;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        transition: .2s ease;
    }

    .hero-save-btn:hover {
        background: #12447f;
    }

    .hero-form-actions {
        margin-top: 25px;
        padding-top: 20px;
        border-top: 1px solid #edf0f4;
    }

    /* Success and Error Messages */

    .hero-alert-success {
        background: #eaf8f0;
        color: #16834e;
        border: 1px solid #ccebd9;
        border-radius: 8px;
        padding: 12px 15px;
        font-size: 13px;
        margin-bottom: 20px;
    }

    .hero-alert-error {
        background: #fff0f0;
        color: #c0392b;
        border: 1px solid #f3cccc;
        border-radius: 8px;
        padding: 12px 15px;
        font-size: 13px;
        margin-bottom: 20px;
        line-height: 1.8;
    }

    /* Responsive Design */

    @media (max-width: 700px) {

        .hero-form-grid {
            grid-template-columns: 1fr;
        }

        .hero-settings-card {
            padding: 18px;
        }

        .hero-upload-box {
            padding: 14px;
        }

        .hero-preview-box {
            height: 190px;
        }

        .hero-settings-intro h1 {
            font-size: 21px;
        }

        .hero-save-btn {
            width: 100%;
        }
    }
</style>
@endpush

@section('content')

    {{-- Page Introduction --}}

    <div class="hero-settings-intro">

        <h1>Homepage Hero Banner</h1>

        <p>
            Manage your homepage hero banner background image,
            headings and description from one place.
        </p>

    </div>


    {{-- Success Message --}}

    @if(session('success'))

        <div class="hero-alert-success">
            {{ session('success') }}
        </div>

    @endif


    {{-- Validation Errors --}}

    @if($errors->any())

        <div class="hero-alert-error">

            @foreach($errors->all() as $error)

                <div>{{ $error }}</div>

            @endforeach

        </div>

    @endif


    {{-- Hero Banner Settings Form --}}

    <form
        action="{{ route('admin.hero-banner.update') }}"
        method="POST"
        enctype="multipart/form-data"
    >

        @csrf


        {{-- Background Image Settings --}}

        <div class="hero-settings-card">

            <h3>Hero Background Image</h3>

            <p class="description">
                Upload a high-quality background image for the homepage
                hero banner. The current image will remain unchanged
                unless you upload a new one.
            </p>

            <div class="hero-upload-box">

                <label for="hero_image">
                    Current Background Image
                </label>

                <div class="hero-preview-box">

                    <img
                        id="heroImagePreview"
                        class="hero-image-preview"
                        src="{{ !empty($settings->hero_image)
                            ? asset('storage/' . $settings->hero_image)
                            : 'https://images.unsplash.com/photo-1514890547357-a9ee288728e0?auto=format&fit=crop&w=2000&q=85' }}"
                        alt="Hero Banner Background"
                    >

                </div>

                <label for="hero_image">
                    Upload New Background Image
                </label>

                <input
                    type="file"
                    name="hero_image"
                    id="hero_image"
                    accept=".jpg,.jpeg,.png,.webp"
                >

                <span class="hero-upload-help">
                    Supported formats: JPG, JPEG, PNG and WebP.
                    Maximum file size: 5 MB.
                    <br>
                    Recommended image size: 1920 × 1080 pixels.
                </span>

            </div>

        </div>


        {{-- Hero Text Content Settings --}}

        <div class="hero-settings-card">

            <h3>Hero Banner Content</h3>

            <p class="description">
                Update the subtitle, main heading, highlighted heading
                and description displayed on your homepage.
            </p>

            <div class="hero-form-grid">


                {{-- Hero Subtitle --}}

                <div class="hero-form-group full-width">

                    <label for="hero_subtitle">
                        Hero Subtitle
                    </label>

                    <input
                        type="text"
                        name="hero_subtitle"
                        id="hero_subtitle"
                        maxlength="255"
                        value="{{ old('hero_subtitle', $settings->hero_subtitle ?? 'Your trusted partner in Europe') }}"
                        placeholder="Enter hero subtitle"
                    >

                    <span class="hero-form-help">
                        Small introductory text displayed above the main heading.
                    </span>

                </div>


                {{-- Main Heading --}}

                <div class="hero-form-group">

                    <label for="hero_heading">
                        Main Heading
                        <span class="hero-required">*</span>
                    </label>

                    <input
                        type="text"
                        name="hero_heading"
                        id="hero_heading"
                        maxlength="255"
                        value="{{ old('hero_heading', $settings->hero_heading ?? 'Connecting Europe & Asia.') }}"
                        placeholder="Enter main heading"
                        required
                    >

                    <span class="hero-form-help">
                        Main heading displayed in navy blue.
                    </span>

                </div>


                {{-- Highlighted Heading --}}

                <div class="hero-form-group">

                    <label for="hero_highlight">
                        Highlighted Heading
                    </label>

                    <input
                        type="text"
                        name="hero_highlight"
                        id="hero_highlight"
                        maxlength="255"
                        value="{{ old('hero_highlight', $settings->hero_highlight ?? 'Creating Opportunities.') }}"
                        placeholder="Enter highlighted heading"
                    >

                    <span class="hero-form-help">
                        Highlighted heading displayed in burgundy.
                    </span>

                </div>


                {{-- Hero Description --}}

                <div class="hero-form-group full-width">

                    <label for="hero_description">
                        Hero Description
                    </label>

                    <textarea
                        name="hero_description"
                        id="hero_description"
                        maxlength="2000"
                        placeholder="Enter hero banner description..."
                    >{{ old('hero_description', $settings->hero_description ?? 'Trade, accommodation, digital commerce and practical cross-border services — coordinated from Latvia.') }}</textarea>

                    <span class="hero-form-help">
                        Short descriptive paragraph displayed below the headings.
                    </span>

                </div>

            </div>


            {{-- Save Button --}}

            <div class="hero-form-actions">

                <button type="submit" class="hero-save-btn">
                    Save Hero Banner
                </button>

            </div>

        </div>

    </form>


    {{-- Instant Image Preview --}}

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const imageInput = document.getElementById('hero_image');
            const imagePreview = document.getElementById('heroImagePreview');

            const originalImage = imagePreview.src;

            let previewUrl = null;

            imageInput.addEventListener('change', function () {

                const file = this.files[0];

                if (previewUrl) {
                    URL.revokeObjectURL(previewUrl);
                    previewUrl = null;
                }

                if (!file) {
                    imagePreview.src = originalImage;
                    return;
                }

                const allowedTypes = [
                    'image/jpeg',
                    'image/png',
                    'image/webp'
                ];

                if (!allowedTypes.includes(file.type)) {

                    alert('Please select a JPG, JPEG, PNG or WebP image.');

                    this.value = '';
                    imagePreview.src = originalImage;

                    return;
                }

                if (file.size > 5 * 1024 * 1024) {

                    alert('Image size must not exceed 5 MB.');

                    this.value = '';
                    imagePreview.src = originalImage;

                    return;
                }

                previewUrl = URL.createObjectURL(file);

                imagePreview.src = previewUrl;

            });

        });
    </script>

@endsection
