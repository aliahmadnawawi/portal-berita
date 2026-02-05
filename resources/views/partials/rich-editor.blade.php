<script src="https://cdn.tiny.cloud/1/no-api-key/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>
<script>
    (() => {
        const selector = 'textarea[data-rich-editor]';
        const isDark = document.documentElement.getAttribute('data-theme') === 'dark';
        const existing = document.querySelector(selector);
        if (!existing || !window.tinymce) return;

        window.tinymce.init({
            selector,
            height: 520,
            menubar: false,
            branding: false,
            plugins: 'link lists code autoresize',
            toolbar: 'undo redo | bold italic | bullist numlist | h2 h3 blockquote | link mediaPicker | code',
            content_style: 'body { font-family: "Heebo", "Segoe UI", Tahoma, sans-serif; font-size: 16px; line-height: 1.7; }',
            skin: isDark ? 'oxide-dark' : 'oxide',
            content_css: isDark ? 'dark' : 'default',
            setup(editor) {
                editor.ui.registry.addButton('mediaPicker', {
                    text: 'Media',
                    onAction: () => {
                        const pickerUrl = editor.getElement()?.dataset?.mediaPickerUrl;
                        if (!pickerUrl) {
                            alert('Media library belum tersedia.');
                            return;
                        }
                        const win = window.open(pickerUrl, 'mediaPicker', 'width=980,height=720');
                        const handler = (event) => {
                            if (event.origin !== window.location.origin) return;
                            if (!event.data || event.data.type !== 'media-selected') return;
                            const escapeHtml = (value) => String(value || '')
                                .replaceAll('&', '&amp;')
                                .replaceAll('<', '&lt;')
                                .replaceAll('>', '&gt;')
                                .replaceAll('"', '&quot;')
                                .replaceAll("'", '&#039;');
                            const url = event.data.url;
                            const alt = escapeHtml(event.data.alt || '');
                            const caption = escapeHtml(event.data.caption || '');
                            const source = escapeHtml(event.data.source || '');
                            const sourceUrl = escapeHtml(event.data.sourceUrl || '');
                            const imageHtml = `<img src="${url}" alt="${alt}" />`;
                            let captionHtml = caption;
                            if (source) {
                                const sourceLabel = sourceUrl
                                    ? `<a href="${sourceUrl}" target="_blank" rel="noopener noreferrer">${source}</a>`
                                    : source;
                                captionHtml = captionHtml
                                    ? `${captionHtml} <span class="media-source">(Sumber: ${sourceLabel})</span>`
                                    : `<span class="media-source">Sumber: ${sourceLabel}</span>`;
                            }
                            const html = captionHtml
                                ? `<figure>${imageHtml}<figcaption>${captionHtml}</figcaption></figure>`
                                : imageHtml;
                            editor.insertContent(html);

                            const captionField = document.getElementById('image_caption');
                            const sourceField = document.getElementById('image_source');
                            const sourceUrlField = document.getElementById('image_source_url');
                            if (captionField && !captionField.value && caption) {
                                captionField.value = caption;
                            }
                            if (sourceField && !sourceField.value && source) {
                                sourceField.value = source;
                            }
                            if (sourceUrlField && !sourceUrlField.value && sourceUrl) {
                                sourceUrlField.value = sourceUrl;
                            }
                            window.removeEventListener('message', handler);
                            win?.close();
                        };
                        window.addEventListener('message', handler);
                    }
                });
                editor.on('change keyup', () => editor.save());
            }
        });
    })();
</script>
