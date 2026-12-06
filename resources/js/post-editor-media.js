import { Node } from '@tiptap/core';
import { DOMSerializer } from '@tiptap/pm/model';

export function mediaUrl(value) {
    try {
        const url = new URL(value, document.baseURI);
        return value?.trim() && ['http:', 'https:'].includes(url.protocol) ? url : null;
    } catch {
        return null;
    }
}

export function videoSource(value) {
    const url = mediaUrl(value);
    if (!url) return null;

    const host = url.hostname;
    const parts = url.pathname.split('/').filter(Boolean);
    if (['www.youtube.com', 'youtube.com', 'm.youtube.com', 'www.youtube-nocookie.com', 'youtube-nocookie.com', 'youtu.be'].includes(host)) {
        const id = host === 'youtu.be' ? parts[0]
            : url.searchParams.get('v') ?? (['embed', 'shorts', 'live'].includes(parts[0]) ? parts[1] : null);
        if (!/^[\w-]{11}$/.test(id ?? '')) return null;
        const embed = new URL('https://www.youtube-nocookie.com/embed/' + id);
        for (const key of ['start', 'end']) {
            if (/^\d+$/.test(url.searchParams.get(key) ?? '')) embed.searchParams.set(key, url.searchParams.get(key));
        }
        return { kind: 'embed', src: embed.href };
    }

    if (['vimeo.com', 'www.vimeo.com', 'player.vimeo.com'].includes(host)) {
        const id = parts.find((part) => /^\d+$/.test(part));
        if (!id) return null;
        const embed = new URL('https://player.vimeo.com/video/' + id);
        const hash = url.searchParams.get('h') ?? parts[parts.indexOf(id) + 1];
        if (/^[a-f0-9]+$/i.test(hash ?? '')) embed.searchParams.set('h', hash);
        return { kind: 'embed', src: embed.href };
    }

    return /\.(mp4|webm)$/i.test(url.pathname) ? { kind: 'video', src: url.href } : null;
}

const widthValue = (value) => /^(?:\d+(?:\.\d+)?%|\d+px)$/.test(value ?? '') ? value : '';

function readMedia(element) {
    const figure = element.matches('figure') ? element : null;
    const media = figure ? figure.querySelector(':scope > img, :scope > a > img, :scope > video, :scope > iframe') : element;
    if (!media) return false;

    const isImage = media.matches('img');
    const isEmbed = media.matches('iframe');
    const source = media.getAttribute('src') ?? media.querySelector('source')?.getAttribute('src');
    if (!mediaUrl(source)) return false;

    // Keep existing embeds editable, including providers used by older posts.
    const width = widthValue(figure?.style.width || media.style.width)
        || (isImage && /^\d+$/.test(media.getAttribute('width') ?? '') ? media.getAttribute('width') + 'px' : '');

    return {
        kind: isImage ? 'image' : isEmbed ? 'embed' : 'video',
        src: source,
        alt: media.getAttribute('alt') ?? '',
        caption: figure?.querySelector(':scope > figcaption')?.textContent ?? '',
        poster: mediaUrl(media.getAttribute('poster')) ? media.getAttribute('poster') : '',
        playback: figure?.dataset.playback ?? (isEmbed && !videoSource(source) ? 'manual' : 'auto'),
        width,
        link: isImage && media.closest('a') && mediaUrl(media.closest('a').getAttribute('href'))
            ? media.closest('a').getAttribute('href') : '',
    };
}

export const PostMedia = Node.create({
    name: 'postMedia',
    group: 'block',
    atom: true,
    draggable: true,
    addAttributes() {
        return {
            kind: { default: 'image' }, src: { default: '' }, alt: { default: '' },
            caption: { default: '' }, width: { default: '' }, poster: { default: '' },
            playback: { default: 'manual' }, link: { default: '' },
        };
    },
    parseHTML() {
        return ['figure', 'img[src]', 'video', 'iframe[src]'].map((tag) => ({ tag, getAttrs: readMedia }));
    },
    renderHTML({ node }) {
        const { kind, src, alt, width, caption, poster, playback, link } = node.attrs;
        const frame = {
            'data-post-media': kind,
            'data-playback': kind === 'image' ? null : playback,
            style: widthValue(width) ? 'width:' + width : null,
        };
        let media;
        if (kind === 'image') {
            const image = ['img', { src, alt }];
            media = link ? ['a', { href: link, rel: 'noopener noreferrer' }, image] : image;
        } else if (kind === 'video') {
            media = ['video', { src, controls: 'controls', playsinline: 'playsinline', preload: 'metadata', poster: poster || null }];
        } else {
            const url = mediaUrl(src);
            url?.searchParams.delete('autoplay');
            media = ['iframe', { src: url?.href, title: caption || 'Видео', loading: 'lazy', allow: 'fullscreen; picture-in-picture', allowfullscreen: 'allowfullscreen' }];
        }
        return caption ? ['figure', frame, media, ['figcaption', caption]] : ['figure', frame, media];
    },
    addNodeView() {
        return ({ node, editor, getPos }) => {
            const dom = document.createElement('div');
            dom.className = 'post-editor-media';
            const toolbar = document.createElement('div');
            toolbar.className = 'post-editor-toolbar';
            const actions = [
                ['Настроить', () => editor.view.dom.dispatchEvent(new CustomEvent('post-media-edit', { detail: getPos() }))],
                ['Раньше', () => moveSlide(editor, getPos(), -1)],
                ['Позже', () => moveSlide(editor, getPos(), 1)],
                ['Удалить', () => editor.chain().setNodeSelection(getPos()).deleteSelection().focus().run()],
            ];
            for (const [label, action] of actions) {
                const button = editorButton(label, action);
                button.dataset.action = label;
                toolbar.append(button);
            }
            const preview = node.attrs.kind === 'embed' ? document.createElement('p')
                : DOMSerializer.fromSchema(editor.schema).serializeNode(node);
            if (node.attrs.kind === 'embed') {
                preview.textContent = node.attrs.caption || 'Видео · ' + (mediaUrl(node.attrs.src)?.hostname ?? '');
            }
            if (node.attrs.kind === 'image') preview.querySelector('a')?.removeAttribute('href');
            dom.append(toolbar, preview);
            function updateButtons() {
                const position = getPos();
                if (typeof position !== 'number') return;
                const parent = editor.state.doc.resolve(position);
                const inCarousel = parent.parent.type.name === 'postCarousel';
                toolbar.children[1].hidden = !inCarousel;
                toolbar.children[2].hidden = !inCarousel;
                toolbar.children[3].disabled = inCarousel && parent.parent.childCount === 1;
            }
            updateButtons();
            editor.on('transaction', updateButtons);
            return { dom, stopEvent: ({ target }) => !!target.closest?.('button, video'), destroy: () => editor.off('transaction', updateButtons) };
        };
    },
});

export const PostCarousel = Node.create({
    name: 'postCarousel',
    group: 'block',
    content: 'postMedia+',
    isolating: true,
    addAttributes() {
        return { caption: { default: '' } };
    },
    parseHTML() {
        return [{
            tag: 'section[data-post-carousel]',
            getAttrs: (element) => ({ caption: element.getAttribute('data-caption') ?? '' }),
        }];
    },
    renderHTML({ node }) {
        return ['section', { 'data-post-carousel': '', 'data-caption': node.attrs.caption }, 0];
    },
    addNodeView() {
        return ({ node, editor, getPos }) => {
            const dom = document.createElement('section');
            dom.className = 'post-editor-carousel';
            const header = document.createElement('div');
            header.className = 'post-editor-toolbar';
            header.contentEditable = 'false';
            const title = document.createElement('strong');
            title.textContent = 'Карусель';
            const add = editorButton('Добавить слайд', () => {
                editor.view.dom.dispatchEvent(new CustomEvent('post-carousel-add', { detail: getPos() }));
            });
            const remove = editorButton('Удалить карусель', () => {
                editor.chain().setNodeSelection(getPos()).deleteSelection().focus().run();
            });
            const caption = document.createElement('input');
            caption.className = 'form-control form-control-sm';
            caption.placeholder = 'Подпись к карусели';
            caption.setAttribute('aria-label', caption.placeholder);
            caption.value = node.attrs.caption;
            caption.addEventListener('change', () => {
                const position = getPos();
                if (typeof position === 'number') editor.view.dispatch(editor.state.tr.setNodeAttribute(position, 'caption', caption.value));
            });
            header.append(title, add, remove, caption);
            const contentDOM = document.createElement('div');
            dom.append(header, contentDOM);
            return {
                dom, contentDOM, stopEvent: ({ target }) => header.contains(target),
                update(updatedNode) {
                    if (updatedNode.type !== node.type) return false;
                    if (document.activeElement !== caption) caption.value = updatedNode.attrs.caption;
                    return true;
                },
            };
        };
    },
});

function editorButton(label, action) {
    const button = document.createElement('button');
    button.type = 'button';
    button.className = 'btn btn-sm btn-outline-secondary';
    button.textContent = label;
    button.addEventListener('click', action);
    return button;
}

function moveSlide(editor, position, direction) {
    const { doc, tr } = editor.state;
    const resolved = doc.resolve(position);
    const index = resolved.index();
    const carousel = resolved.parent;
    if (carousel.type.name !== 'postCarousel' || index + direction < 0 || index + direction >= carousel.childCount) return;

    const current = carousel.child(index);
    const sibling = carousel.child(index + direction);
    const from = direction < 0 ? position - sibling.nodeSize : position;
    editor.view.dispatch(tr.replaceWith(from, from + current.nodeSize + sibling.nodeSize,
        direction < 0 ? [current, sibling] : [sibling, current]));
}
