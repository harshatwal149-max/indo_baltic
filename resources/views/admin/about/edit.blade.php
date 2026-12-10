@extends('layouts.admin')

@section('title', 'About Us | Indo Baltic Trade')
@section('page-heading', 'About Us')

@section('content')
<style>
.about-editor {max-width:1100px;margin:auto;color:#243247}
.about-editor form {background:white;border:1px solid #e1e6ee;border-radius:14px;padding:clamp(16px,3vw,30px)}
.about-editor p {margin:16px 0;line-height:1.6}
.about-editor label {font-weight:600;font-size:14px}
.about-editor input:not([type=checkbox]):not([type=hidden]), .about-editor textarea {display:block;width:100%;padding:12px;border:1px solid #cbd5e1;border-radius:8px;font:inherit;margin-top:7px;background:#fff}
.about-editor textarea {resize:vertical}
.about-editor fieldset {min-width:0;border:1px solid #dce3ec;border-radius:10px;padding:18px;margin:22px 0}
.about-editor legend {font-weight:700;color:#092c59;padding:0 8px}
.about-editor button {border:0;border-radius:7px;padding:10px 16px;background:#092c59;color:white;cursor:pointer;margin:4px 4px 4px 0}
.about-editor button:disabled {opacity:.4;cursor:not-allowed}
.about-editor button[data-action=remove] {background:#a52235}
.about-editor button[type=submit] {background:#092c59;font-weight:700;padding:14px 24px}
.about-editor [role=status],.about-editor [role=alert] {padding:14px 22px;border-radius:8px;background:#e8f5eb;margin-bottom:16px}
.about-editor [role=alert] {background:#feecec;color:#a52235}
.about-editor h2 {font-size:23px;margin-bottom:8px;color:#092c59}
</style>
<div class="about-editor">
    <h2>Manage About Us</h2>
    <p>Update your company information, banner and page sections. Publish when ready.</p>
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

        <fieldset id="about-sections">
    <legend>Page sections</legend>

    <div data-section-list></div>

    <button type="button" data-add-section>Add section</button>

    <template data-section-template>
        <fieldset data-section>
            <legend data-section-title>Section</legend>

            <input type="hidden" data-field="id">

            <p>
                <label>
                    Heading<br>
                    <input type="text" data-field="heading" maxlength="255" required>
                </label>
            </p>

            <p>
                <label>
                    Text<br>
                    <textarea data-field="body" rows="5" maxlength="10000"></textarea>
                </label>
            </p>

            <p>
                <label>
                    Section image (JPG, PNG or WebP, up to 2 MB)<br>
                    <input type="file" data-field="image" accept="image/jpeg,image/png,image/webp">
                </label>
            </p>

            <p>
                <label>
                    Image description (alt text)<br>
                    <input type="text" data-field="image_alt" maxlength="255">
                </label>
            </p>

            <button type="button" data-action="up">Move up</button>
            <button type="button" data-action="down">Move down</button>
            <button type="button" data-action="remove">Remove section</button>
        </fieldset>
    </template>
</fieldset>

<script>
(() => {
    const editor = document.getElementById('about-sections');
    const list = editor.querySelector('[data-section-list]');
    const template = editor.querySelector('[data-section-template]');
    const savedSections = {{ Illuminate\Support\Js::from(old('sections', $page?->sections ?? [])) }};

    function updateOrder() {
        const rows = Array.from(list.children);

        rows.forEach((row, index) => {
            row.querySelector('[data-section-title]').textContent = `Section ${index + 1}`;
            row.querySelector('[data-action="up"]').disabled = index === 0;
            row.querySelector('[data-action="down"]').disabled = index === rows.length - 1;

            row.querySelectorAll('[data-field]').forEach((field) => {
                field.name = `sections[${index}][${field.dataset.field}]`;
            });
        });
    }

    function addSection(section = {}) {
        const row = template.content.firstElementChild.cloneNode(true);

        for (const key of ['id', 'heading', 'body', 'image_alt']) {
            row.querySelector(`[data-field="${key}"]`).value = section[key] ?? '';
        }

        list.appendChild(row);
        return row;
    }

    Object.values(savedSections ?? {}).forEach(addSection);
    updateOrder();

    editor.querySelector('[data-add-section]').addEventListener('click', () => {
        const row = addSection();
        updateOrder();
        row.querySelector('[data-field="heading"]').focus();
    });

    list.addEventListener('click', (event) => {
        const button = event.target.closest('button[data-action]');
        if (!button) return;

        const row = button.closest('[data-section]');

        if (button.dataset.action === 'up' && row.previousElementSibling) {
            list.insertBefore(row, row.previousElementSibling);
        } else if (button.dataset.action === 'down' && row.nextElementSibling) {
            list.insertBefore(row.nextElementSibling, row);
        } else if (button.dataset.action === 'remove') {
            row.remove();
        }

        updateOrder();
    });
})();
</script>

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

        <p><button type="submit">Save Changes</button> <a href="{{ route('frontend.about') }}" target="_blank" rel="noopener">View published page</a></p>
    </form>
</div>
@endsection