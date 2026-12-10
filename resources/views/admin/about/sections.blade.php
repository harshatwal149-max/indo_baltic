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