{{--
    HTML-Inhalt einer Kampagne oder Vorlage mit Live-Vorschau.

    Die Vorschau ist bearbeitbar: Text darin ändern führt das HTML nach, und
    umgekehrt. Gespeichert wird immer das Textfeld «body».

    Erwartet: $body (string|null)
--}}
<div id="email-editor">
    <div class="flex flex-wrap items-center justify-between gap-3 mb-2">
        <label for="body" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Inhalt</label>
        <div class="flex flex-wrap gap-3">
            <div class="inline-flex rounded-lg border border-gray-300 dark:border-gray-600 overflow-hidden" role="group" aria-label="Ansicht">
                @foreach(['preview' => 'Vorschau', 'split' => 'Beides', 'code' => 'HTML'] as $value => $label)
                    <button type="button" data-editor-view="{{ $value }}" aria-pressed="false"
                            class="px-3 py-1.5 text-xs text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 aria-pressed:bg-blue-600 aria-pressed:text-white">{{ $label }}</button>
                @endforeach
            </div>
            <div class="inline-flex rounded-lg border border-gray-300 dark:border-gray-600 overflow-hidden" role="group" aria-label="Breite der Vorschau">
                @foreach(['desktop' => 'Desktop', 'mobile' => 'Handy'] as $value => $label)
                    <button type="button" data-editor-width="{{ $value }}" aria-pressed="{{ $value === 'desktop' ? 'true' : 'false' }}"
                            class="px-3 py-1.5 text-xs text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 aria-pressed:bg-blue-600 aria-pressed:text-white">{{ $label }}</button>
                @endforeach
            </div>
        </div>
    </div>

    <div data-editor-panes class="grid grid-cols-1 gap-4">
        <div data-editor-pane="code" class="min-w-0">
            <textarea name="body" id="body" x-ref="body" spellcheck="false" style="height: 75vh;"
                      class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 text-sm font-mono focus:border-blue-500 focus:ring-blue-500">{{ $body }}</textarea>
        </div>
        <div data-editor-pane="preview" class="min-w-0 rounded-lg border border-gray-300 dark:border-gray-600 bg-gray-100 dark:bg-gray-900 overflow-hidden">
            {{-- Ohne allow-scripts: Scripts im Mail-HTML laufen im Admin nie --}}
            <iframe data-editor-frame sandbox="allow-same-origin" title="Bearbeitbare Vorschau"
                    class="block mx-auto w-full border-0 bg-white" style="height: 75vh;"></iframe>
        </div>
    </div>

    <p class="text-xs text-gray-400 mt-1">In die Vorschau klicken und Text direkt ändern. Platzhalter: {name}, {email}, {organization} — werden beim Versand ersetzt.</p>
    @error('body') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
</div>

@push('scripts')
<script>
(() => {
    const root = document.getElementById('email-editor');
    const code = document.getElementById('body');
    const frame = root.querySelector('[data-editor-frame]');
    const VIEW_KEY = 'tyl_email_editor_view';
    let renderTimer = null;

    // Vorschau -> HTML. Doctype und reine Fragmente bleiben, wie sie waren.
    const syncCode = () => {
        const doc = frame.contentDocument;
        const source = code.value;
        if (/<(html|head|body)[\s>]/i.test(source)) {
            const doctype = source.match(/^[\s\S]*?<!doctype[^>]*>\s*/i);
            code.value = (doctype ? doctype[0] : '') + doc.documentElement.outerHTML;
        } else {
            code.value = doc.head.innerHTML + doc.body.innerHTML;
        }
    };

    const insertPlainText = (doc, text) => {
        // Zeilen einzeln einfügen, sonst baut der Browser eigene Absätze
        text.replace(/\r\n?/g, '\n').replace(/\n+$/, '').split('\n').forEach((line, i) => {
            if (i > 0) doc.execCommand('insertLineBreak');
            if (line) doc.execCommand('insertText', false, line);
        });
    };

    const currentElement = (doc) => {
        const node = doc.getSelection()?.anchorNode;
        return node?.nodeType === Node.TEXT_NODE ? node.parentElement : node;
    };

    // HTML -> Vorschau
    const render = () => {
        clearTimeout(renderTimer);
        renderTimer = null;

        const scrollTop = frame.contentWindow.scrollY;
        const doc = frame.contentDocument;
        doc.open();
        doc.write(code.value || '<!DOCTYPE html><html><body></body></html>');
        doc.close();
        doc.designMode = 'on';
        frame.contentWindow.scrollTo(0, scrollTop);

        // doc.open() entfernt alte Listener, darum hier jedes Mal neu
        doc.addEventListener('input', syncCode);
        doc.addEventListener('click', (e) => {
            if (e.target.closest?.('a')) e.preventDefault();
        });
        doc.addEventListener('paste', (e) => {
            e.preventDefault();
            insertPlainText(doc, e.clipboardData.getData('text/plain'));
        });
        doc.addEventListener('drop', (e) => e.preventDefault());
        doc.addEventListener('keydown', (e) => {
            if (e.key !== 'Enter' || e.isComposing) return;
            // Neuer Absatz nur innerhalb von Absätzen und Listen; in
            // Tabellenzellen würde der Browser sonst <div> einfügen.
            if (!e.shiftKey && currentElement(doc)?.closest('p, li, h1, h2, h3, h4, h5, h6')) return;
            e.preventDefault();
            doc.execCommand('insertLineBreak');
        });
    };

    code.addEventListener('input', () => {
        clearTimeout(renderTimer);
        renderTimer = setTimeout(render, 250);
    });
    // Nichts Ausstehendes liegen lassen, bevor in der Vorschau getippt wird
    code.addEventListener('blur', () => { if (renderTimer) render(); });

    const press = (attribute, value) => root.querySelectorAll(`[${attribute}]`).forEach((button) => {
        button.setAttribute('aria-pressed', button.getAttribute(attribute) === value ? 'true' : 'false');
    });

    const setView = (view) => {
        root.querySelector('[data-editor-pane="code"]').classList.toggle('hidden', view === 'preview');
        root.querySelector('[data-editor-pane="preview"]').classList.toggle('hidden', view === 'code');
        root.querySelector('[data-editor-panes]').classList.toggle('xl:grid-cols-2', view === 'split');
        press('data-editor-view', view);
    };

    root.querySelectorAll('[data-editor-view]').forEach((button) => button.addEventListener('click', () => {
        setView(button.dataset.editorView);
        try { localStorage.setItem(VIEW_KEY, button.dataset.editorView); } catch (e) {}
    }));
    root.querySelectorAll('[data-editor-width]').forEach((button) => button.addEventListener('click', () => {
        frame.style.maxWidth = button.dataset.editorWidth === 'mobile' ? '375px' : '';
        press('data-editor-width', button.dataset.editorWidth);
    }));

    let view = null;
    try { view = localStorage.getItem(VIEW_KEY); } catch (e) {}
    if (!['preview', 'split', 'code'].includes(view)) view = 'preview';
    // Leerer Inhalt: HTML-Feld zeigen, damit man etwas einfügen kann
    if (!code.value.trim() && view === 'preview') view = 'split';
    setView(view);
    render();

    // Warnen, wenn im Formular etwas ungespeichert ist (auch Betreff usw.)
    const form = code.form;
    const snapshot = () => JSON.stringify([...new FormData(form)]);
    // Nach einem Validierungsfehler ist das Angezeigte noch nicht gespeichert
    const hasErrors = @json($errors->any());
    let saved = null;
    let leaving = false;
    // Erst wenn Alpine die Felder gesetzt hat
    document.addEventListener('DOMContentLoaded', () => setTimeout(() => { saved = snapshot(); }));
    document.addEventListener('submit', (e) => {
        if (e.defaultPrevented) return;
        // Speichern und Löschen brauchen keine Warnung
        if (e.target === form || e.target.querySelector('[name="_method"][value="DELETE"]')) leaving = true;
    });
    window.addEventListener('pageshow', () => { leaving = false; });
    window.addEventListener('beforeunload', (e) => {
        if (leaving || saved === null) return;
        if (hasErrors || snapshot() !== saved) e.preventDefault();
    });
})();
</script>
@endpush
