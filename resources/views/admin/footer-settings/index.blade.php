@extends('layouts.admin')

@section('title', 'Footer Settings | Indo Baltic Trade')

@section('page-heading', 'Footer Settings')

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
        <h1>Manage Website Footer</h1>
        <p>Update your website footer content, contact information and social media links.</p>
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

    <form action="{{ route('admin.footer-settings.update') }}"
          method="POST">

        @csrf

        {{-- Footer Content --}}
        <div class="settings-card">

            <h3>Footer Content</h3>

            <p class="description">
                Manage the main description and tagline displayed in your footer.
            </p>

            <div class="form-group">
                <label for="footer_description">Footer Description</label>

                <textarea
                    name="footer_description"
                    id="footer_description"
                    placeholder="Enter your footer description..."
                >{{ old('footer_description', $settings->footer_description ?? '') }}</textarea>
            </div>

            <div class="form-group">
                <label for="footer_tagline">Footer Tagline</label>

                <input
                    type="text"
                    name="footer_tagline"
                    id="footer_tagline"
                    value="{{ old('footer_tagline', $settings->footer_tagline ?? '') }}"
                    placeholder="YOUR GROWTH. OUR COMMITMENT."
                >
            </div>

        </div>

        {{-- Useful Links --}}
        <div class="settings-card">

            <h3>Useful Links</h3>

            <p class="description">
                Add footer navigation links in JSON format.
            </p>

            <div class="form-group">
                <label for="footer_links">Footer Navigation Links</label>

                <textarea
                    name="footer_links"
                    id="footer_links"
                    placeholder='[{"label":"Home","url":"/"},{"label":"About Us","url":"/about"},{"label":"Contact Us","url":"/contact"}]'
                >{{ old('footer_links', isset($settings->footer_links) ? json_encode($settings->footer_links, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) : '') }}</textarea>

                <span class="form-help">
                    Enter valid JSON with label and url properties.
                </span>
            </div>

        </div>

        {{-- Contact Information --}}
        <div class="settings-card">

            <h3>Footer Contact Information</h3>

            <p class="description">
                Update your business phone, email, address and map location.
            </p>

            <div class="form-grid">

                <div class="form-group">
                    <label for="footer_phone">Contact Phone</label>

                    <input
                        type="text"
                        name="footer_phone"
                        id="footer_phone"
                        value="{{ old('footer_phone', $settings->footer_phone ?? '') }}"
                        placeholder="+371 28 830 685"
                    >
                </div>

                <div class="form-group">
                    <label for="footer_email">Contact Email</label>

                    <input
                        type="email"
                        name="footer_email"
                        id="footer_email"
                        value="{{ old('footer_email', $settings->footer_email ?? '') }}"
                        placeholder="info@indobaltictrade.lv"
                    >
                </div>

                <div class="form-group full-width">
                    <label for="footer_address">Business Address</label>

                    <textarea
                        name="footer_address"
                        id="footer_address"
                        placeholder="Enter your business address..."
                    >{{ old('footer_address', $settings->footer_address ?? '') }}</textarea>
                </div>

                <div class="form-group full-width">
                    <label for="footer_map_url">Google Maps URL</label>

                    <input
                        type="url"
                        name="footer_map_url"
                        id="footer_map_url"
                        value="{{ old('footer_map_url', $settings->footer_map_url ?? '') }}"
                        placeholder="https://maps.google.com/..."
                    >
                </div>

            </div>

        </div>

        {{-- Social Media --}}
        <div class="settings-card">

            <h3>Social Media Links</h3>

            <p class="description">
                Add your business social media profile URLs in JSON format.
            </p>

            <div class="form-group">
                <label for="footer_social_links">Social Media URLs</label>

                <textarea
                    name="footer_social_links"
                    id="footer_social_links"
                    placeholder='{"facebook":"https://facebook.com/yourpage","instagram":"https://instagram.com/yourpage","linkedin":"https://linkedin.com/company/yourpage"}'
                >{{ old('footer_social_links', isset($settings->footer_social_links) ? json_encode($settings->footer_social_links, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) : '') }}</textarea>

                <span class="form-help">
                    Enter valid JSON with platform names and profile URLs.
                </span>
            </div>

        </div>

        {{-- Copyright --}}
        <div class="settings-card">

            <h3>Copyright Settings</h3>

            <p class="description">
                Manage the copyright text displayed at the bottom of your website.
            </p>

            <div class="form-group">
                <label for="copyright_text">Copyright Text</label>

                <input
                    type="text"
                    name="copyright_text"
                    id="copyright_text"
                    value="{{ old('copyright_text', $settings->copyright_text ?? '') }}"
                    placeholder="Indo-Baltic Trade, SIA. All rights reserved."
                >
            </div>

        </div>

        <button type="submit" class="save-btn">
            Save Footer Settings
        </button>

    </form>

@endsection
