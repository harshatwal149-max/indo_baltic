@extends('layouts.admin')

@section('title', 'About Us | Indo Baltic Trade')
@section('page-heading', 'About Us')

@section('content')

@php
    $savedSections = collect($page?->sections ?? []);

    $sectionImages = $savedSections
        ->filter(fn ($section) => !empty($section['id']) && !empty($section['image']))
        ->mapWithKeys(fn ($section) => [
            $section['id'] => Storage::disk('public')->url($section['image'])
        ]);

    $editorSections = old('title') !== null
        ? old('sections', [])
        : $savedSections->all();
@endphp

<style>
    .about-builder {
        --primary: #092c59;
        --accent: #a52235;
        --border: #e2e8f0;
        --muted: #64748b;
        max-width: 1200px;
        margin: 0 auto;
        color: #243247;
    }

    .about-builder * {
        box-sizing: border-box;
    }

    .ab-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 16px;
        margin-bottom: 26px;
    }

    .ab-header h2 {
        font-size: 28px;
        font-weight: 750;
        color: var(--primary);
        margin: 0 0 6px;
    }

    .ab-header p,
    .ab-card-header p {
        color: var(--muted);
        font-size: 14px;
        margin: 0;
        line-height: 1.6;
    }

    .ab-card {
        background: #fff;
        border: 1px solid var(--border);
        border-radius: 14px;
        margin-bottom: 24px;
        overflow: hidden;
        box-shadow: 0 3px 12px rgba(9,44,89,.035);
    }

    .ab-card-header {
        padding: 20px 24px;
        border-bottom: 1px solid var(--border);
        background: #f8fafc;
    }

    .ab-card-header h3 {
        font-size: 17px;
        font-weight: 700;
        color: var(--primary);
        margin: 0 0 5px;
    }

    .ab-card-body {
        padding: 24px;
    }

    .ab-grid {
        display: grid;
        grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
        gap: 24px;
    }

    .ab-content-grid {
        display: grid;
        grid-template-columns: minmax(0, 1.4fr) minmax(0, 1fr);
        gap: 28px;
    }

    .ab-field {
        margin-bottom: 20px;
        min-width: 0;
    }

    .ab-field:last-child {
        margin-bottom: 0;
    }

    .ab-field label {
        display: block;
        font-size: 13px;
        font-weight: 650;
        color: #334155;
        margin-bottom: 8px;
    }

    .about-builder input:not([type="checkbox"]):not([type="hidden"]),
    .about-builder textarea,
    .about-builder select {
        display: block;
        width: 100%;
        padding: 12px 14px;
        background: #fff;
        color: #243247;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        font: inherit;
        font-size: 14px;
        outline: none;
        transition: border-color .2s, box-shadow .2s;
    }

    .about-builder input:focus,
    .about-builder textarea:focus,
    .about-builder select:focus {
        border-color: #092c59;
        box-shadow: 0 0 0 3px rgba(9,44,89,.08);
    }

    .about-builder textarea {
        resize: vertical;
        line-height: 1.8;
        min-height: 110px;
    }

    .ab-help {
        display: block;
        font-size: 12px;
        color: var(--muted);
        margin-top: 7px;
        line-height: 1.5;
    }

    .ab-image-box {
        padding: 16px;
        border: 1px dashed #cbd5e1;
        border-radius: 12px;
        background: #f8fafc;
        margin-bottom: 18px;
    }

    .ab-image-preview {
        width: 100%;
        height: 220px;
        border-radius: 8px;
        background: #e9eef4;
        object-fit: cover;
        display: block;
        margin-bottom: 14px;
    }

    .ab-image-preview[hidden],
    .ab-placeholder[hidden],
    .ab-remove-image[hidden] {
        display: none;
    }

    .ab-placeholder {
        display: flex;
        align-items: center;
        justify-content: center;
        flex-direction: column;
        text-align: center;
        gap: 8px;
        min-height: 180px;
        color: var(--muted);
        border-radius: 8px;
        background: #e9eef4;
        margin-bottom: 14px;
        font-size: 13px;
    }

    .ab-placeholder strong {
        color: var(--primary);
        font-size: 15px;
    }

    .ab-checkbox {
        display: flex;
        align-items: center;
        gap: 9px;
        font-size: 13px;
        cursor: pointer;
    }

    .ab-checkbox input {
        width: 17px;
        height: 17px;
        accent-color: var(--primary);
        flex-shrink: 0;
    }

    .ab-remove-image {
        margin-top: 14px;
        color: var(--accent);
    }

    .ab-section {
        border: 1px solid var(--border);
        border-radius: 12px;
        margin-bottom: 20px;
        overflow: hidden;
        background: #fff;
    }

    .ab-section-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
        padding: 16px 20px;
        background: #f1f5f9;
        border-bottom: 1px solid var(--border);
    }

    .ab-section-header h4 {
        margin: 0;
        color: var(--primary);
        font-size: 15px;
        font-weight: 700;
    }

    .ab-section-body {
        padding: 22px;
    }

    .ab-actions {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
    }

    .ab-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 11px 17px;
        border: 1px solid transparent;
        border-radius: 8px;
        font: inherit;
        font-size: 13px;
        font-weight: 650;
        text-decoration: none;
        cursor: pointer;
        transition: background .2s;
    }

    .ab-btn-primary {
        background: var(--primary);
        color: #fff;
    }

    .ab-btn-primary:hover {
        background: #123f77;
    }

    .ab-btn-light {
        background: #fff;
        color: var(--primary);
        border-color: #cbd5e1;
    }

    .ab-btn-light:hover {
        background: #e8eef6;
    }

    .ab-btn-danger {
        background: #fff1f2;
        color: #a52235;
        border-color: #fecdd3;
    }

    .ab-btn-danger:hover {
        background: #ffe4e6;
    }

    .ab-btn:disabled {
        opacity: .4;
        cursor: not-allowed;
    }

    .ab-add-section {
        width: 100%;
        padding: 22px;
        background: #f8fafc;
        color: var(--primary);
        border: 2px dashed #b8c7d9;
        border-radius: 10px;
        font: inherit;
        font-size: 15px;
        font-weight: 700;
        cursor: pointer;
    }

    .ab-add-section:hover {
        background: #eaf0f7;
        border-color: var(--primary);
    }

    .ab-publish {
        padding: 18px;
        border: 1px solid var(--border);
        border-radius: 10px;
        background: #f8fafc;
    }

    .ab-status {
        display: inline-flex;
        align-items: center;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
    }

    .ab-status-live {
        color: #166534;
        background: #dcfce7;
    }

    .ab-status-draft {
        color: #92400e;
        background: #fef3c7;
    }

    .ab-save-bar {
        position: sticky;
        bottom: 0;
        z-index: 10;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 14px;
        padding: 18px 22px;
        border: 1px solid var(--border);
        border-radius: 12px;
        background: #fff;
        box-shadow: 0 -4px 20px rgba(9,44,89,.06);
    }

    .ab-save-bar p {
        margin: 0;
        font-size: 13px;
        color: var(--muted);
    }

    .ab-save-bar button {
        padding: 14px 28px;
        font-size: 14px;
    }

    .ab-alert {
        padding: 16px 20px;
        margin-bottom: 22px;
        border-radius: 10px;
        font-size: 14px;
        line-height: 1.7;
    }

    .ab-alert-success {
        background: #ecfdf3;
        border: 1px solid #bbf7d0;
        color: #166534;
    }

    .ab-alert-error {
        background: #fff1f2;
        border: 1px solid #fecdd3;
        color: #9f1239;
    }

    .ab-empty {
        padding: 28px;
        text-align: center;
        color: var(--muted);
        background: #f8fafc;
        border-radius: 10px;
        margin-bottom: 20px;
        font-size: 14px;
    }

    .ab-empty[hidden] {
        display: none;
    }

    @media (max-width: 768px) {
        .ab-grid,
        .ab-content-grid {
            grid-template-columns: minmax(0, 1fr);
            gap: 20px;
        }

        .ab-card-body,
        .ab-section-body {
            padding: 16px;
        }

        .ab-card-header {
            padding: 18px;
        }

        .ab-header h2 {
            font-size: 23px;
        }

        .ab-save-bar {
            position: static;
        }

        .ab-save-bar button {
            width: 100%;
        }
    }
</style>

<div class="about-builder">

    {{-- PAGE HEADER --}}

    <div class="ab-header">
        <div>
            <h2>About Us Page Builder</h2>
            <p>
                Manage your company profile, images and
                website content from one place.
            </p>
        </div>

        <div class="ab-actions">

            @if ($page?->is_published)
                <span class="ab-status ab-status-live">
                    Published
                </span>

                <a href="{{ route('frontend.about') }}"
                   target="_blank"
                   rel="noopener"
                   class="ab-btn ab-btn-light">
                    View Website ↗
                </a>
            @else
                <span class="ab-status ab-status-draft">
                    Draft
                </span>
            @endif

        </div>
    </div>

    {{-- SUCCESS MESSAGE --}}

    @if (session('success'))
        <div class="ab-alert ab-alert-success" role="status">
            {{ session('success') }}
        </div>
    @endif

    {{-- VALIDATION ERRORS --}}

    @if ($errors->any())
        <div class="ab-alert ab-alert-error" role="alert">
            <strong>Please correct the following errors:</strong>

            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form id="about-builder-form"
          method="POST"
          action="{{ route('admin.about.update') }}"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        {{-- PAGE SETTINGS --}}

        <section class="ab-card">

            <div class="ab-card-header">
                <h3>01. Page Settings</h3>
                <p>Manage the page title and visibility.</p>
            </div>

            <div class="ab-card-body">

                <div class="ab-grid">

                    <div class="ab-field">
                        <label for="title">Page Title *</label>

                        <input type="text"
                               id="title"
                               name="title"
                               value="{{ old('title', $page?->title ?? 'About Us') }}"
                               maxlength="255"
                               placeholder="About Us"
                               required>
                    </div>

                    <div class="ab-publish">

                        <input type="hidden"
                               name="is_published"
                               value="0">

                        <label class="ab-checkbox">
                            <input type="checkbox"
                                   name="is_published"
                                   id="is_published"
                                   value="1"
                                   @checked(old('is_published', $page?->is_published))>

                            <strong>Publish About Us Page</strong>
                        </label>

                        <span class="ab-help">
                            Enable this option to make the page
                            publicly available on the website.
                        </span>

                    </div>

                </div>

            </div>

        </section>

        {{-- BANNER SETTINGS --}}

        <section class="ab-card">

            <div class="ab-card-header">
                <h3>02. Page Banner</h3>
                <p>
                    Customize the hero heading, description
                    and background image.
                </p>
            </div>

            <div class="ab-card-body">

                <div class="ab-content-grid">

                    <div>

                        <div class="ab-field">
                            <label for="banner_heading">
                                Banner Heading
                            </label>

                            <input type="text"
                                   id="banner_heading"
                                   name="banner_heading"
                                   maxlength="255"
                                   value="{{ old('banner_heading', $page?->banner_heading) }}"
                                   placeholder="About Indo Baltic Trade">
                        </div>

                        <div class="ab-field">
                            <label for="banner_subtitle">
                                Banner Description
                            </label>

                            <textarea id="banner_subtitle"
                                      name="banner_subtitle"
                                      rows="5"
                                      maxlength="2000"
                                      placeholder="Enter a short banner description...">{{ old('banner_subtitle', $page?->banner_subtitle) }}</textarea>
                        </div>

                    </div>

                    <div>

                        <div class="ab-field">

                            <label for="banner_image">
                                Banner Background Image
                            </label>

                            <div class="ab-image-box"
                                 data-image-box>

                                <img class="ab-image-preview"
                                     data-preview
                                     data-original="{{ $page?->banner_image ? Storage::disk('public')->url($page->banner_image) : '' }}"
                                     alt="Banner preview"
                                     hidden>

                                <div class="ab-placeholder"
                                     data-placeholder>
                                    <strong>Banner Image</strong>
                                    Upload your banner image
                                </div>

                                <input type="file"
                                       id="banner_image"
                                       name="banner_image"
                                       data-image-input
                                       accept="image/jpeg,image/png,image/webp">

                                <span class="ab-help">
                                    JPG, PNG or WebP. Maximum 5 MB.
                                    Recommended: 1920 × 600 px.
                                </span>

                                <label class="ab-checkbox ab-remove-image"
                                       data-remove-wrap
                                       hidden>

                                    <input type="checkbox"
                                           name="remove_banner"
                                           value="1"
                                           data-remove-image
                                           @checked(old('remove_banner'))>

                                    Remove current image

                                </label>

                            </div>

                        </div>

                        <div class="ab-field">

                            <label for="banner_alt">
                                Image Alt Text
                            </label>

                            <input type="text"
                                   id="banner_alt"
                                   name="banner_alt"
                                   maxlength="255"
                                   value="{{ old('banner_alt', $page?->banner_alt) }}"
                                   placeholder="Describe the banner image">

                        </div>

                    </div>

                </div>

            </div>

        </section>

        {{-- INTRODUCTION SETTINGS --}}

        <section class="ab-card">

            <div class="ab-card-header">
                <h3>03. Company Introduction</h3>
                <p>
                    Main company introduction with content
                    on the left and image on the right.
                </p>
            </div>

            <div class="ab-card-body">

                <div class="ab-content-grid">

                    <div>

                        <div class="ab-field">

                            <label for="intro_subtitle">
                                Small Heading / Subtitle
                            </label>

                            <input type="text"
                                   id="intro_subtitle"
                                   name="intro_subtitle"
                                   maxlength="255"
                                   value="{{ old('intro_subtitle', $page?->intro_subtitle) }}"
                                   placeholder="WHO WE ARE">

                        </div>

                        <div class="ab-field">

                            <label for="intro_heading">
                                Main Heading
                            </label>

                            <input type="text"
                                   id="intro_heading"
                                   name="intro_heading"
                                   maxlength="255"
                                   value="{{ old('intro_heading', $page?->intro_heading) }}"
                                   placeholder="Connecting Markets. Building Partnerships.">

                        </div>

                        <div class="ab-field">

                            <label for="intro">
                                Introduction Content
                            </label>

                            <textarea id="intro"
                                      name="intro"
                                      rows="12"
                                      maxlength="50000"
                                      placeholder="Write your company introduction here...">{{ old('intro', $page?->intro) }}</textarea>

                            <span class="ab-help">
                                Use blank lines to separate paragraphs.
                            </span>

                        </div>

                    </div>

                    <div>

                        <div class="ab-field">

                            <label for="intro_image">
                                Introduction Image — Right Side
                            </label>

                            <div class="ab-image-box"
                                 data-image-box>

                                <img class="ab-image-preview"
                                     data-preview
                                     data-original="{{ $page?->intro_image ? Storage::disk('public')->url($page->intro_image) : '' }}"
                                     alt="Introduction preview"
                                     hidden>

                                <div class="ab-placeholder"
                                     data-placeholder>

                                    <strong>Introduction Image</strong>
                                    Upload your company image

                                </div>

                                <input type="file"
                                       id="intro_image"
                                       name="intro_image"
                                       data-image-input
                                       accept="image/jpeg,image/png,image/webp">

                                <span class="ab-help">
                                    JPG, PNG or WebP. Maximum 5 MB.
                                    Recommended: 1200 × 900 px.
                                </span>

                                <label class="ab-checkbox ab-remove-image"
                                       data-remove-wrap
                                       hidden>

                                    <input type="checkbox"
                                           name="remove_intro_image"
                                           value="1"
                                           data-remove-image
                                           @checked(old('remove_intro_image'))>

                                    Remove current image

                                </label>

                            </div>

                        </div>

                        <div class="ab-field">

                            <label for="intro_image_alt">
                                Image Alt Text
                            </label>

                            <input type="text"
                                   id="intro_image_alt"
                                   name="intro_image_alt"
                                   maxlength="255"
                                   value="{{ old('intro_image_alt', $page?->intro_image_alt) }}"
                                   placeholder="Describe the introduction image">

                        </div>

                    </div>

                </div>

            </div>

        </section>

        {{-- DYNAMIC PAGE SECTIONS --}}

        <section class="ab-card"
                 id="about-sections">

            <div class="ab-card-header">

                <h3>04. Dynamic Page Sections</h3>

                <p>
                    Add company information, mission, vision,
                    services and other content sections.
                </p>

            </div>

            <div class="ab-card-body">

                <div class="ab-empty"
                     data-empty-state>

                    No additional sections added yet.
                    Click Add New Section to get started.

                </div>

                <div data-section-list></div>

                <button type="button"
                        class="ab-add-section"
                        data-add-section>

                    + Add New Section

                </button>

            </div>

            {{-- SECTION TEMPLATE --}}

            <template data-section-template>

                <article class="ab-section"
                         data-section>

                    <div class="ab-section-header">

                        <h4 data-section-title>
                            Section
                        </h4>

                        <div class="ab-actions">

                            <button type="button"
                                    class="ab-btn ab-btn-light"
                                    data-action="up">
                                ↑ Move Up
                            </button>

                            <button type="button"
                                    class="ab-btn ab-btn-light"
                                    data-action="down">
                                ↓ Move Down
                            </button>

                            <button type="button"
                                    class="ab-btn ab-btn-danger"
                                    data-action="remove">
                                Delete
                            </button>

                        </div>

                    </div>

                    <div class="ab-section-body">

                        <input type="hidden"
                               data-field="id">

                        <div class="ab-content-grid">

                            <div>

                                <div class="ab-field">

                                    <label>
                                        Small Heading / Subtitle

                                        <input type="text"
                                               data-field="subtitle"
                                               maxlength="255"
                                               placeholder="OUR MISSION">

                                    </label>

                                </div>

                                <div class="ab-field">

                                    <label>
                                        Section Heading *

                                        <input type="text"
                                               data-field="heading"
                                               maxlength="255"
                                               placeholder="Enter section heading"
                                               required>

                                    </label>

                                </div>

                                <div class="ab-field">

                                    <label>
                                        Section Description

                                        <textarea data-field="body"
                                                  rows="10"
                                                  maxlength="50000"
                                                  placeholder="Write your section content..."></textarea>

                                    </label>

                                </div>

                            </div>

                            <div>

                                <div class="ab-field">

                                    <label>Section Image</label>

                                    <div class="ab-image-box"
                                         data-image-box>

                                        <img class="ab-image-preview"
                                             data-preview
                                             data-original=""
                                             alt="Section image preview"
                                             hidden>

                                        <div class="ab-placeholder"
                                             data-placeholder>

                                            <strong>Section Image</strong>
                                            Upload an image

                                        </div>

                                        <input type="file"
                                               data-field="image"
                                               data-image-input
                                               aria-label="Upload section image"
                                               accept="image/jpeg,image/png,image/webp">

                                        <span class="ab-help">
                                            JPG, PNG or WebP.
                                            Maximum 5 MB.
                                        </span>

                                        <label class="ab-checkbox ab-remove-image"
                                               data-remove-wrap
                                               hidden>

                                            <input type="checkbox"
                                                   data-field="remove_image"
                                                   data-remove-image
                                                   value="1">

                                            Remove current image

                                        </label>

                                    </div>

                                </div>

                                <div class="ab-field">

                                    <label>
                                        Image Alt Text

                                        <input type="text"
                                               data-field="image_alt"
                                               maxlength="255"
                                               placeholder="Describe the image">

                                    </label>

                                </div>

                                <div class="ab-field">

                                    <label>
                                        Image Position

                                        <select data-field="image_position">

                                            <option value="right">
                                                Content Left — Image Right
                                            </option>

                                            <option value="left">
                                                Image Left — Content Right
                                            </option>

                                        </select>

                                    </label>

                                </div>

                            </div>

                        </div>

                    </div>

                </article>

            </template>

        </section>

        {{-- SAVE BAR --}}

        <div class="ab-save-bar">

            <p>
                Remember to save your changes before
                leaving this page.
            </p>

            <button type="submit"
                    class="ab-btn ab-btn-primary">

                Save All Changes

            </button>

        </div>

    </form>

</div>

<script>
(() => {

    const form = document.getElementById('about-builder-form');

    const editor = document.getElementById('about-sections');

    const list = editor.querySelector('[data-section-list]');

    const template = editor.querySelector('[data-section-template]');

    const emptyState = editor.querySelector('[data-empty-state]');

    const savedSections = {{ Illuminate\Support\Js::from($editorSections) }};

    const savedImages = {{ Illuminate\Support\Js::from($sectionImages) }};

    /*
    |--------------------------------------------------------------------------
    | Image Preview
    |--------------------------------------------------------------------------
    */

    function initializeImageBox(box) {

        const input = box.querySelector('[data-image-input]');

        const preview = box.querySelector('[data-preview]');

        const placeholder = box.querySelector('[data-placeholder]');

        const removeInput = box.querySelector('[data-remove-image]');

        const removeWrap = box.querySelector('[data-remove-wrap]');

        const original = preview.dataset.original || '';

        let objectUrl = null;

        function refreshPreview() {

            if (objectUrl) {
                URL.revokeObjectURL(objectUrl);
                objectUrl = null;
            }

            let source = '';

            const file = input.files?.[0];

            if (file) {

                objectUrl = URL.createObjectURL(file);

                source = objectUrl;

            } else if (!removeInput.checked) {

                source = original;

            }

            if (source) {

                preview.src = source;

                preview.hidden = false;

                placeholder.hidden = true;

            } else {

                preview.removeAttribute('src');

                preview.hidden = true;

                placeholder.hidden = false;

            }

            removeWrap.hidden = !original;

        }

        input.addEventListener('change', () => {

            const file = input.files?.[0];

            if (file) {

                const allowedTypes = [
                    'image/jpeg',
                    'image/png',
                    'image/webp'
                ];

                if (!allowedTypes.includes(file.type)) {

                    alert('Please select a JPG, PNG or WebP image.');

                    input.value = '';

                } else if (file.size > 5 * 1024 * 1024) {

                    alert('Image size must not exceed 5 MB.');

                    input.value = '';

                } else {

                    removeInput.checked = false;

                }

            }

            refreshPreview();

        });

        removeInput.addEventListener('change', () => {

            if (removeInput.checked) {

                input.value = '';

            }

            refreshPreview();

        });

        refreshPreview();

        return () => {

            if (objectUrl) {

                URL.revokeObjectURL(objectUrl);

            }

        };

    }

    /*
    |--------------------------------------------------------------------------
    | Initialize Banner and Introduction Images
    |--------------------------------------------------------------------------
    */

    form.querySelectorAll('[data-image-box]').forEach(box => {

        initializeImageBox(box);

    });

    /*
    |--------------------------------------------------------------------------
    | Update Section Ordering
    |--------------------------------------------------------------------------
    */

    function updateOrder() {

        const rows = Array.from(list.children);

        emptyState.hidden = rows.length > 0;

        rows.forEach((row, index) => {

            row.querySelector('[data-section-title]').textContent =
                `Section ${index + 1}`;

            row.querySelector('[data-action="up"]').disabled =
                index === 0;

            row.querySelector('[data-action="down"]').disabled =
                index === rows.length - 1;

            row.querySelectorAll('[data-field]').forEach(field => {

                field.name =
                    `sections[${index}][${field.dataset.field}]`;

            });

        });

    }

    /*
    |--------------------------------------------------------------------------
    | Add New Section
    |--------------------------------------------------------------------------
    */

    const imageCleanups = new WeakMap();

    function addSection(section = {}) {

        const row =
            template.content.firstElementChild.cloneNode(true);

        const fields = [
            'id',
            'subtitle',
            'heading',
            'body',
            'image_alt',
            'image_position'
        ];

        fields.forEach(key => {

            const field =
                row.querySelector(`[data-field="${key}"]`);

            field.value = section[key] ??
                (key === 'image_position' ? 'right' : '');

        });

        const preview = row.querySelector('[data-preview]');

        preview.dataset.original =
            savedImages[section.id] || '';

        row.querySelector('[data-remove-image]').checked =
            String(section.remove_image ?? '0') === '1';

        list.appendChild(row);

        const cleanup = initializeImageBox(
            row.querySelector('[data-image-box]')
        );

        imageCleanups.set(row, cleanup);

        return row;

    }

    /*
    |--------------------------------------------------------------------------
    | Load Existing Sections
    |--------------------------------------------------------------------------
    */

    Object.values(savedSections ?? {}).forEach(section => {

        addSection(section);

    });

    updateOrder();

    /*
    |--------------------------------------------------------------------------
    | Add Section Button
    |--------------------------------------------------------------------------
    */

    editor.querySelector('[data-add-section]')
        .addEventListener('click', () => {

            const row = addSection();

            updateOrder();

            row.querySelector('[data-field="heading"]').focus();

        });

    /*
    |--------------------------------------------------------------------------
    | Move and Delete Sections
    |--------------------------------------------------------------------------
    */

    list.addEventListener('click', event => {

        const button =
            event.target.closest('button[data-action]');

        if (!button) return;

        const row = button.closest('[data-section]');

        const action = button.dataset.action;

        if (action === 'up' && row.previousElementSibling) {

            list.insertBefore(
                row,
                row.previousElementSibling
            );

        } else if (
            action === 'down' &&
            row.nextElementSibling
        ) {

            list.insertBefore(
                row.nextElementSibling,
                row
            );

        } else if (action === 'remove') {

            const confirmed = confirm(
                'Remove this section? The change will be applied when you save.'
            );

            if (!confirmed) return;

            imageCleanups.get(row)?.();

            row.remove();

        }

        updateOrder();

    });

    /*
    |--------------------------------------------------------------------------
    | Prepare Form Before Submission
    |--------------------------------------------------------------------------
    */

    form.addEventListener('submit', () => {

        updateOrder();

    });

})();
</script>

@endsection
