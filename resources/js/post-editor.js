import { Editor } from '@tiptap/core';
import StarterKit from '@tiptap/starter-kit';
import { TableKit } from '@tiptap/extension-table';
import { TextAlign } from '@tiptap/extension-text-align';
import { TextStyleKit } from '@tiptap/extension-text-style';
import { PostCarousel, PostMedia, mediaUrl, videoSource } from './post-editor-media';
import '../css/post-editor.css';

const field = document.querySelector('textarea#content');
const panel = document.getElementById('post-editor');
const dialog = document.getElementById('post-media-dialog');

if (field && panel && dialog) {
    const toolbar = panel.querySelector('.post-editor-toolbar');
    const heading = document.getElementById('post-editor-heading');
    const alignment = document.getElementById('post-editor-align');
    const commands = toolbar.querySelectorAll('[data-command]');
    const form = dialog.querySelector('form');
    const fields = form.elements;
    const fileInput = fields.namedItem('files');
    const error = form.querySelector('[data-media-error]');
    const save = form.querySelector('[data-save]');
    let mediaAction;

    field.before(panel);
    const editor = new Editor({
        element: panel.querySelector('[data-editor-content]'),
        content: field.value,
        extensions: [
            StarterKit,
            TableKit,
            TextAlign.configure({ types: ['heading', 'paragraph'] }),
            TextStyleKit,
            PostMedia,
            PostCarousel,
        ],
        editorProps: { attributes: { role: 'textbox', 'aria-label': 'Текст поста', 'aria-multiline': 'true' } },
        onUpdate({ editor }) {
            field.value = editor.isEmpty ? '' : editor.getHTML();
        },
        onTransaction({ editor }) {
            const level = editor.getAttributes('heading').level;
            if (!document.activeElement?.isSameNode(heading)) heading.value = level >= 2 ? level : 0;
            if (!document.activeElement?.isSameNode(alignment)) {
                alignment.value = editor.getAttributes(level ? 'heading' : 'paragraph').textAlign || 'left';
            }
            for (const button of commands) {
                if (!button.dataset.command.startsWith('toggle')) continue;
                const name = button.dataset.command.slice(6);
                button.setAttribute('aria-pressed', editor.isActive(name[0].toLowerCase() + name.slice(1)));
            }
        },
    });
    panel.hidden = false;
    field.hidden = true;
    field.labels?.[0]?.addEventListener('click', () => editor.commands.focus());

    for (const button of commands) {
        button.addEventListener('click', () => editor.chain().focus()[button.dataset.command]().run());
    }

    heading.addEventListener('change', () => {
        const level = Number(heading.value);
        const command = editor.chain().focus();
        (level ? command.setHeading({ level }) : command.setParagraph()).run();
    });
    alignment.addEventListener('change', () => editor.chain().focus().setTextAlign(alignment.value).run());

    toolbar.querySelector('[data-link]').addEventListener('click', () => {
        const previous = editor.getAttributes('link').href ?? '';
        const value = window.prompt('Адрес ссылки. Оставьте пустым, чтобы удалить ссылку.', previous);
        if (value === null) return;
        const selection = editor.chain().focus().extendMarkRange('link');
        if (!value.trim()) {
            selection.unsetLink().run();
        } else {
            const url = mediaUrl(value.trim());
            if (url) selection.setLink({ href: url.href }).run();
        }
    });

    toolbar.querySelectorAll('[data-add-media]').forEach((button) => {
        button.addEventListener('click', () => openMedia(button.dataset.addMedia));
    });
    editor.view.dom.addEventListener('post-media-edit', ({ detail: position }) => {
        const attrs = editor.state.doc.nodeAt(position)?.attrs;
        if (attrs) openMedia(attrs.kind === 'image' ? 'image' : 'video', { position, attrs });
    });
    editor.view.dom.addEventListener('post-carousel-add', ({ detail: position }) => {
        openMedia('slide', { position });
    });
    form.querySelector('[data-cancel]').addEventListener('click', () => dialog.close());
    dialog.addEventListener('cancel', (event) => {
        if (save.disabled) event.preventDefault();
    });

    function openMedia(kind, target = {}) {
        form.reset();
        error.textContent = '';
        mediaAction = { kind, ...target };
        const multiple = kind === 'carousel' || kind === 'slide';
        const image = kind === 'image';
        dialog.querySelector('h4').textContent = ({
            image: 'Изображение', video: 'Видео', carousel: 'Карусель', slide: 'Добавить слайды',
        })[kind];
        fileInput.multiple = multiple;
        fileInput.accept = image ? 'image/*' : kind === 'video' ? 'video/mp4,video/webm' : 'image/*,video/mp4,video/webm';
        form.querySelector('[data-file-hint]').textContent = multiple
            ? 'Можно выбрать несколько изображений или видео.'
            : 'Выберите файл или укажите ссылку.';
        for (const [row, visible] of Object.entries({
            url: !multiple, alt: image, poster: kind === 'video', width: !multiple, playback: kind === 'video',
        })) {
            form.querySelector('[data-' + row + '-row]').hidden = !visible;
        }
        fields.namedItem('caption').closest('label').hidden = kind === 'slide';

        const select = fields.namedItem('width');
        select.querySelector('[data-previous-width]')?.remove();
        if (target.attrs) {
            const { attrs } = target;
            if (![...select.options].some((option) => option.value === attrs.width)) {
                const option = new Option(attrs.width, attrs.width);
                option.dataset.previousWidth = '';
                select.add(option);
            }
            for (const name of ['alt', 'poster', 'caption', 'width', 'playback']) {
                fields.namedItem(name).value = attrs[name];
            }
            fields.namedItem('url').value = attrs.src;
        }
        save.textContent = target.attrs ? 'Применить' : 'Вставить';
        dialog.showModal();
    }

    async function upload(file, kind) {
        const payload = new FormData();
        payload.append(kind, file);
        const response = await fetch(kind === 'image' ? dialog.dataset.imageUrl : dialog.dataset.videoUrl, {
            method: 'POST',
            headers: { Accept: 'application/json', 'X-CSRF-TOKEN': dialog.dataset.csrf },
            body: payload,
        });
        const result = await response.json().catch(() => ({}));
        if (response.status === 413) throw new Error('Файл превышает лимит загрузки сервера.');
        if (!response.ok || !result.url) {
            throw new Error(result.errors?.[kind]?.[0] ?? 'Не удалось загрузить файл.');
        }
        return result.url;
    }

    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        if (save.disabled) return;
        const { kind, position, attrs } = mediaAction;
        const values = new FormData(form);
        const files = [...fileInput.files];
        const suppliedUrl = values.get('url').trim();
        const cancel = form.querySelector('[data-cancel]');
        error.textContent = '';
        save.disabled = cancel.disabled = true;

        try {
            if (kind === 'carousel' || kind === 'slide') {
                if (!files.length) throw new Error('Выберите файлы для слайдов.');
                const slides = [];
                for (const file of files) {
                    const fileKind = file.type.startsWith('video/') || /\.(mp4|webm)$/i.test(file.name) ? 'video' : 'image';
                    const src = await upload(file, fileKind);
                    slides.push({ type: 'postMedia', attrs: { kind: fileKind, src } });
                }
                if (kind === 'carousel') {
                    editor.commands.insertContent({ type: 'postCarousel', attrs: { caption: values.get('caption') }, content: slides });
                } else {
                    const carousel = editor.state.doc.nodeAt(position);
                    editor.commands.insertContentAt(position + carousel.nodeSize - 1, slides);
                }
            } else {
                const poster = values.get('poster').trim();
                if (poster && !mediaUrl(poster)) throw new Error('Укажите корректный адрес обложки.');
                const source = files[0] ? await upload(files[0], kind) : suppliedUrl;
                const media = kind === 'image' && mediaUrl(source) ? { kind, src: source }
                    : kind === 'video' && files[0] ? { kind, src: source }
                    : kind === 'video' && source === attrs?.src ? { kind: attrs.kind, src: source }
                    : kind === 'video' ? videoSource(source) : null;
                if (!media) throw new Error(kind === 'image'
                    ? 'Выберите изображение или укажите его адрес.'
                    : 'Выберите MP4/WebM или укажите ссылку на YouTube, Vimeo или видеофайл.');

                const node = {
                    type: 'postMedia',
                    attrs: {
                        ...attrs, ...media, poster, alt: values.get('alt'), caption: values.get('caption'),
                        width: values.get('width'), playback: values.get('playback'),
                    },
                };
                if (typeof position === 'number') {
                    editor.view.dispatch(editor.state.tr.setNodeMarkup(position, undefined, node.attrs));
                } else {
                    editor.commands.insertContent(node);
                }
            }
            dialog.close();
            editor.commands.focus();
        } catch (failure) {
            error.textContent = failure.message;
        } finally {
            save.disabled = cancel.disabled = false;
        }
    });
}
