@extends('layouts.admin')

@section('title', 'About Us | Indo Baltic Trade')
@section('page-heading', 'About Us')

@section('content')
    @if (session('success'))
        <p role="status">{{ session('success') }}</p>
    @endif

    @if ($errors->any())
        <ul role="alert">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form method="POST"
          action="{{ route('admin.about.update') }}"
          enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <p>
            <label for="title">Page title</label><br>
            <input
                id="title"
                name="title"
                type="text"
                value="{{ old('title', $page?->title ?? 'About Us') }}"
                maxlength="255"
                required
            >
        </p>

        <p>
            <label for="intro">Introduction</label><br>
            <textarea
                id="intro"
                name="intro"
                rows="6"
                maxlength="10000"
            >{{ old('intro', $page?->intro) }}</textarea>
        </p>

        <fieldset>
            <legend>Banner image</legend>

            @if ($page?->banner_image)
                <p>Current banner</p>

                <img
                    src="{{ Storage::disk('public')->url($page->banner_image) }}"
                    alt="{{ $page->banner_alt ?: 'Current About Us banner' }}"
                    style="display: block; max-width: 100%; width: 480px; height: auto;"
                >

                <p>
                    <label>
                        <input
                            type="checkbox"
                            name="remove_banner"
                            value="1"
                            @checked(old('remove_banner'))
                        >
                        Remove current banner
                    </label>
                </p>
            @endif

            <p>
                <label for="banner_image">
                    {{ $page?->banner_image ? 'Upload a replacement' : 'Upload banner' }}
                </label><br>
                <input
                    id="banner_image"
                    name="banner_image"
                    type="file"
                    accept="image/jpeg,image/png,image/webp"
                ><br>
                <small>JPG, PNG or WebP, up to 2 MB.</small>
            </p>

            <p>
                <label for="banner_alt">Image description (alt text)</label><br>
                <input
                    id="banner_alt"
                    name="banner_alt"
                    type="text"
                    value="{{ old('banner_alt', $page?->banner_alt) }}"
                    maxlength="255"
                >
            </p>
        </fieldset>

        @include('admin.about.sections')

        <p>
            <input type="hidden" name="is_published" value="0">

            <label for="is_published">
                <input
                    id="is_published"
                    name="is_published"
                    type="checkbox"
                    value="1"
                    @checked(old('is_published', $page?->is_published))
                >
                Publish About Us page
            </label>
        </p>

        <p><button type="submit">Save About Us</button></p>
    </form>
@endsection