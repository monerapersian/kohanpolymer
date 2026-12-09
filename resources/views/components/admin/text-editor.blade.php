@props([
    'name',
    'label' => 'متن',
    'value' => '',
    'required' => false,
    'placeholder' => 'متن خود را وارد کنید...',
    'height' => '320px',
    'id' => null,
])

@php
    $editorId = $id ?? $name;
@endphp

<div
    data-text-editor
    data-editor-id="{{ $editorId }}"
    data-upload-url="{{ route('admin.blog-posts.editor-image') }}"
    data-placeholder="{{ $placeholder }}"
    data-required="{{ $required ? 'true' : 'false' }}"
    dir="rtl"
    class="kohan-rich-editor w-full min-w-0"
>
    @if($label)
        <label class="mb-2 block text-sm text-[#554744] kohan-bold">
            {{ $label }}

            @if($required)
                <span class="text-red-500">*</span>
            @endif
        </label>
    @endif

    <div class="kohan-editor-shell w-full min-w-0 overflow-hidden rounded-xl border border-[#E5DCDA] bg-white">

        {{-- Toolbar --}}
        <div
            data-editor-toolbar
            class="kohan-editor-toolbar flex flex-wrap items-center gap-1 border-b border-[#E5DCDA] bg-[#FAF8F7] p-2"
            dir="rtl"
        >
            <select class="ql-header kohan-editor-select" title="نوع متن" aria-label="نوع متن">
                <option value="1">عنوان ۱</option>
                <option value="2">عنوان ۲</option>
                <option value="3">عنوان ۳</option>
                <option selected>متن عادی</option>
            </select>

            <span class="kohan-editor-divider"></span>

            <button type="button" class="ql-bold kohan-editor-button kohan-editor-letter" title="ضخیم" aria-label="ضخیم">
                B
            </button>

            <button type="button" class="ql-italic kohan-editor-button kohan-editor-letter" title="ایتالیک" aria-label="ایتالیک">
                <i>I</i>
            </button>

            <button type="button" class="ql-underline kohan-editor-button kohan-editor-letter" title="زیرخط" aria-label="زیرخط">
                <u>U</u>
            </button>

            <button type="button" class="ql-strike kohan-editor-button kohan-editor-letter" title="خط‌خورده" aria-label="خط‌خورده">
                <s>S</s>
            </button>

            <span class="kohan-editor-divider"></span>

            <button type="button" class="ql-list kohan-editor-button" value="ordered" title="لیست شماره‌ای" aria-label="لیست شماره‌ای">
                1.
            </button>

            <button type="button" class="ql-list kohan-editor-button" value="bullet" title="لیست نشانه‌دار" aria-label="لیست نشانه‌دار">
                •
            </button>

            <span class="kohan-editor-divider"></span>

            <select class="ql-align kohan-editor-select kohan-editor-align" title="تراز متن" aria-label="تراز متن">
                <option selected value="">راست</option>
                <option value="center">وسط</option>
                <option value="right">راست</option>
                <option value="justify">دوطرفه</option>
            </select>

            <span class="kohan-editor-divider"></span>

            <button type="button" class="ql-blockquote kohan-editor-button kohan-editor-text-button" title="نقل قول" aria-label="نقل قول">
                نقل‌قول
            </button>

            <button type="button" class="ql-link kohan-editor-button kohan-editor-text-button" title="افزودن لینک" aria-label="افزودن لینک">
                لینک
            </button>

            <button type="button" class="ql-image kohan-editor-button kohan-editor-text-button" title="افزودن تصویر" aria-label="افزودن تصویر">
                تصویر
            </button>

            <button type="button" class="ql-clean kohan-editor-button kohan-editor-text-button" title="پاک کردن قالب‌بندی" aria-label="پاک کردن قالب‌بندی">
                پاک‌سازی
            </button>
        </div>

        {{-- Editor --}}
        <div
            data-editor-content
            style="--editor-height: {{ $height }}"
            class="kohan-text-editor"
        ></div>
    </div>

    <textarea
        id="{{ $editorId }}"
        name="{{ $name }}"
        data-editor-input
        class="hidden"
        tabindex="-1"
        aria-hidden="true"
    >{{ $value }}</textarea>

    <p data-editor-error class="mt-2 hidden text-xs text-red-600">
        وارد کردن متن الزامی است.
    </p>

    <p data-editor-upload-status class="mt-2 hidden text-xs text-[#8D6666]"></p>
</div>

@once
<style>
    .kohan-rich-editor,
    .kohan-rich-editor * {
        box-sizing: border-box;
    }

    .kohan-rich-editor {
        direction: rtl;
        min-width: 0;
        max-width: 100%;
    }

    .kohan-editor-shell {
        min-width: 0;
        max-width: 100%;
    }

    /* Toolbar */

    .kohan-editor-toolbar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: flex-start;
        gap: 5px;
        width: 100%;
        min-width: 0;
        direction: rtl;
    }

    .kohan-editor-toolbar button {
        display: inline-flex;
        flex: 0 0 auto;
        align-items: center;
        justify-content: center;
        min-width: 34px;
        height: 34px;
        padding: 0 9px;
        border: 1px solid transparent;
        border-radius: 7px;
        background: transparent;
        color: #554744;
        cursor: pointer;
        font-family: inherit;
        font-size: 13px;
        font-weight: 600;
        line-height: 1;
        transition: background 0.2s, border-color 0.2s, color 0.2s;
    }

    .kohan-editor-toolbar button:hover {
        border-color: #E5DCDA;
        background: #F0E8E6;
        color: #542B2E;
    }

    .kohan-editor-toolbar button.ql-active {
        border-color: #DCCBC9;
        background: #EDE3E0;
        color: #674040;
    }

    .kohan-editor-toolbar button:disabled {
        cursor: wait;
        opacity: 0.45;
    }

    .kohan-editor-toolbar .kohan-editor-letter {
        min-width: 34px;
        padding: 0 8px;
        font-family: Arial, sans-serif;
        font-size: 15px;
    }

    .kohan-editor-toolbar .kohan-editor-text-button {
        padding: 0 10px;
        font-size: 11px;
        white-space: nowrap;
    }

    .kohan-editor-toolbar select {
        display: inline-block;
        flex: 0 0 auto;
        width: auto;
        max-width: 100%;
        height: 34px;
        padding: 0 8px;
        border: 1px solid #E5DCDA;
        border-radius: 7px;
        outline: none;
        background: #FFFFFF;
        color: #554744;
        cursor: pointer;
        font-family: inherit;
        font-size: 11px;
    }

    .kohan-editor-toolbar select:focus {
        border-color: #8D6666;
    }

    .kohan-editor-toolbar .kohan-editor-align {
        min-width: 76px;
    }

    .kohan-editor-divider {
        display: inline-block;
        flex: 0 0 1px;
        width: 1px;
        height: 22px;
        margin: 0 3px;
        background: #E5DCDA;
    }

    /* Editor container */

    .kohan-text-editor {
        display: block !important;
        position: relative;
        width: 100% !important;
        min-width: 0;
        max-width: 100%;
        min-height: var(--editor-height, 320px) !important;
        direction: rtl;
        background: #FFFFFF;
    }

    .kohan-text-editor .ql-container {
        display: block !important;
        position: relative;
        width: 100% !important;
        min-height: var(--editor-height, 320px) !important;
        border: 0 !important;
        direction: rtl;
        font-family: inherit;
        font-size: 14px;
    }

    .kohan-text-editor .ql-editor {
        display: block !important;
        box-sizing: border-box;
        width: 100%;
        min-height: var(--editor-height, 320px) !important;
        max-height: 420px;
        overflow-y: auto;
        padding: 18px;
        direction: rtl;
        text-align: right;
        color: #362727;
        background: #FFFFFF;
        font-family: inherit;
        font-size: 14px;
        line-height: 2.1;
        overflow-wrap: anywhere;
        word-wrap: break-word;
    }

    .kohan-text-editor .ql-editor:focus {
        outline: none;
    }

    .kohan-text-editor .ql-editor.ql-blank::before {
        position: absolute;
        right: 18px;
        left: auto;
        color: #A99B97;
        font-style: normal;
        text-align: right;
        pointer-events: none;
    }

    /* Headings */

    .kohan-text-editor .ql-editor h1 {
        margin: 18px 0 12px;
        font-size: 1.8rem;
        font-weight: 700;
        line-height: 1.7;
    }

    .kohan-text-editor .ql-editor h2 {
        margin: 16px 0 10px;
        font-size: 1.5rem;
        font-weight: 700;
        line-height: 1.7;
    }

    .kohan-text-editor .ql-editor h3 {
        margin: 14px 0 8px;
        font-size: 1.2rem;
        font-weight: 700;
        line-height: 1.7;
    }

    .kohan-text-editor .ql-editor p {
        margin: 0 0 8px;
    }

    /* Images */

    .kohan-text-editor .ql-editor img {
        display: inline-block;
        max-width: 100%;
        height: auto;
        border-radius: 8px;
        vertical-align: middle;
    }

    /* Blockquote */

    .kohan-text-editor .ql-editor blockquote {
        margin: 14px 0;
        padding: 10px 14px;
        border-right: 3px solid #8D6666;
        border-left: 0;
        background: #FAF8F7;
        color: #675A56;
    }

    /* Links */

    .kohan-text-editor .ql-editor a {
        color: #8D6666;
        text-decoration: underline;
    }

    /* Lists */

    .kohan-text-editor .ql-editor ol,
    .kohan-text-editor .ql-editor ul {
        padding-right: 1.5em;
        padding-left: 0;
    }

    .kohan-text-editor .ql-editor li {
        padding-right: 0.5em;
        padding-left: 0;
    }

    .kohan-text-editor .ql-editor li[data-list="bullet"] {
        list-style-type: disc;
    }

    /* Alignment */

    .kohan-text-editor .ql-editor .ql-align-center {
        text-align: center;
    }

    .kohan-text-editor .ql-editor .ql-align-right {
        text-align: right;
    }

    .kohan-text-editor .ql-editor .ql-align-justify {
        text-align: justify;
    }

    /* Mobile */

    @media (max-width: 640px) {
        .kohan-editor-toolbar {
            gap: 4px;
            padding: 7px;
        }

        .kohan-editor-toolbar button {
            min-width: 32px;
            height: 32px;
            padding: 0 7px;
        }

        .kohan-editor-toolbar .kohan-editor-text-button {
            padding: 0 8px;
            font-size: 10px;
        }

        .kohan-editor-toolbar select {
            height: 32px;
            padding: 0 5px;
            font-size: 10px;
        }

        .kohan-text-editor .ql-editor {
            padding: 14px;
            font-size: 13px;
        }
    }
</style>

<script>
    (() => {
        if (window.KohanTextEditor) {
            return;
        }

        const editors = new WeakMap();

        const sanitize = (html) => {
            if (!window.DOMPurify) {
                return '';
            }

            return window.DOMPurify.sanitize(html || '', {
                USE_PROFILES: { html: true }
            });
        };

        const getCsrfToken = () => {
            return document.querySelector('meta[name="csrf-token"]')?.content
                || document.querySelector('input[name="_token"]')?.value
                || '';
        };

        const uploadImage = async (quill, wrapper) => {
            const picker = document.createElement('input');

            picker.type = 'file';
            picker.accept = 'image/jpeg,image/png,image/webp';
            picker.click();

            picker.addEventListener('change', async () => {
                const file = picker.files?.[0];

                if (!file) {
                    return;
                }

                const toolbarButton = wrapper.querySelector('.ql-image');
                const uploadStatus = wrapper.querySelector('[data-editor-upload-status]');

                if (toolbarButton) {
                    toolbarButton.disabled = true;
                }

                if (uploadStatus) {
                    uploadStatus.textContent = 'در حال آپلود و بهینه‌سازی تصویر...';
                    uploadStatus.classList.remove('hidden');
                }

                try {
                    const formData = new FormData();
                    formData.append('image', file);

                    const response = await fetch(wrapper.dataset.uploadUrl, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': getCsrfToken(),
                            'Accept': 'application/json'
                        },
                        body: formData
                    });

                    const result = await response.json();

                    if (!response.ok || !result.url) {
                        throw new Error(result.message || 'آپلود تصویر ناموفق بود.');
                    }

                    const range = quill.getSelection(true);
                    const index = range ? range.index : quill.getLength();

                    quill.insertEmbed(index, 'image', result.url, 'user');
                    quill.setSelection(index + 1, 0, 'silent');

                    if (uploadStatus) {
                        uploadStatus.textContent = 'تصویر با موفقیت اضافه شد.';
                    }

                } catch (exception) {
                    if (uploadStatus) {
                        uploadStatus.textContent = exception.message || 'خطا در آپلود تصویر.';
                    }

                    console.error(exception);

                } finally {
                    if (toolbarButton) {
                        toolbarButton.disabled = false;
                    }
                }
            }, { once: true });
        };

        const initializeEditor = (wrapper) => {
            if (editors.has(wrapper)) {
                return editors.get(wrapper);
            }

            if (!window.Quill) {
                console.error('Quill has not been loaded.');
                return null;
            }

            const editorElement = wrapper.querySelector('[data-editor-content]');
            const toolbarElement = wrapper.querySelector('[data-editor-toolbar]');
            const input = wrapper.querySelector('[data-editor-input]');
            const error = wrapper.querySelector('[data-editor-error]');

            if (!editorElement || !toolbarElement || !input) {
                return null;
            }

            let quill;

            quill = new window.Quill(editorElement, {
                theme: null,
                placeholder: wrapper.dataset.placeholder || '',
                modules: {
                    toolbar: {
                        container: toolbarElement,
                        handlers: {
                            image: function () {
                                uploadImage(quill, wrapper);
                            }
                        }
                    }
                }
            });

            quill.root.setAttribute('dir', 'rtl');
            quill.root.setAttribute('lang', 'fa');

            const sync = () => {
                input.value = quill.root.innerHTML;

                if (error) {
                    error.classList.add('hidden');
                }
            };

            const setValue = (value) => {
                const safeHtml = sanitize(value);

                quill.setContents([], 'silent');

                if (safeHtml.trim()) {
                    quill.clipboard.dangerouslyPasteHTML(safeHtml, 'silent');
                }

                sync();
            };

            const hasContent = () => {
                const text = quill.getText().trim();
                const hasImage = quill.root.querySelector('img');

                return Boolean(text || hasImage);
            };

            const showError = () => {
                if (error) {
                    error.classList.remove('hidden');
                }

                wrapper.scrollIntoView({
                    behavior: 'smooth',
                    block: 'center'
                });

                quill.focus();
            };

            quill.on('text-change', sync);

            setValue(input.value);

            const editor = {
                quill,
                input,
                setValue,
                sync,
                hasContent,
                showError
            };

            editors.set(wrapper, editor);

            return editor;
        };

        const initializeAll = (root = document) => {
            root.querySelectorAll('[data-text-editor]').forEach((wrapper) => {
                initializeEditor(wrapper);
            });
        };

        const setEditorValue = (name, value) => {
            document.querySelectorAll('[data-text-editor]').forEach((wrapper) => {
                const input = wrapper.querySelector('[data-editor-input]');

                if (input?.name === name || input?.id === name) {
                    initializeEditor(wrapper)?.setValue(value);
                }
            });
        };

        const clearEditor = (name) => {
            setEditorValue(name, '');
        };

        window.KohanTextEditor = {
            initialize: initializeAll,
            setValue: setEditorValue,
            clear: clearEditor
        };

        const setup = () => {
            initializeAll();

            document.querySelectorAll('form').forEach((form) => {
                if (form.dataset.editorValidationReady) {
                    return;
                }

                form.dataset.editorValidationReady = 'true';

                form.addEventListener('submit', (event) => {
                    const wrappers = form.querySelectorAll('[data-text-editor]');

                    for (const wrapper of wrappers) {
                        const editor = initializeEditor(wrapper);

                        if (!editor) {
                            continue;
                        }

                        editor.sync();

                        if (
                            wrapper.dataset.required === 'true'
                            && !editor.hasContent()
                        ) {
                            event.preventDefault();
                            editor.showError();
                            return;
                        }
                    }
                });
            });
        };

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', setup);
        } else {
            setup();
        }
    })();
</script>
@endonce