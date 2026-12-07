document.querySelectorAll('.blog-content').forEach((post) => {
    const autoplayFrames = new Map();
    const videos = post.querySelectorAll('video');
    videos.forEach((video) => {
        video.controls = true;
        video.playsInline = true;
        const mode = video.closest('[data-playback]')?.dataset.playback;
        if (mode !== 'manual') video.muted = true;
        if (mode === 'auto') video.loop = true;
    });

    post.querySelectorAll('iframe[src]').forEach((frame) => {
        const url = new URL(frame.src, document.baseURI);
        const mode = frame.closest('[data-playback]')?.dataset.playback;
        const youtube = /(^|\.)youtube(-nocookie)?\.com$/.test(url.hostname);
        const vimeo = /(^|\.)vimeo\.com$/.test(url.hostname);
        if (mode === 'manual' || (!youtube && !vimeo)) return;

        url.searchParams.set('autoplay', '1');
        url.searchParams.set(youtube ? 'mute' : 'muted', '1');
        if (mode === 'auto') {
            url.searchParams.set('loop', '1');
            const videoId = youtube && url.pathname.match(/^\/embed\/([\w-]{11})\/?$/)?.[1];
            if (videoId) url.searchParams.set('playlist', videoId);
        }
        frame.allow = 'autoplay; fullscreen; picture-in-picture';
        autoplayFrames.set(frame, url.href);
    });

    const observer = 'IntersectionObserver' in window ? new IntersectionObserver((entries) => {
        for (const { target, isIntersecting } of entries) {
            if (target.closest('[hidden]')) continue;
            if (target.matches('video')) {
                if (isIntersecting) target.play().catch(() => {});
                else target.pause();
            } else if (isIntersecting && target.src !== autoplayFrames.get(target)) {
                target.src = autoplayFrames.get(target);
            }
        }
    }, { threshold: 0.5 }) : null;

    videos.forEach((video) => {
        if (video.closest('[data-playback]')?.dataset.playback !== 'manual') observer?.observe(video);
    });
    autoplayFrames.forEach((_, frame) => observer?.observe(frame));

    post.querySelectorAll('[data-post-carousel]').forEach((carousel) => {
        const slides = [...carousel.children].filter((child) => child.matches('figure[data-post-media]'));
        if (!slides.length) return;

        if (carousel.dataset.caption) {
            const caption = document.createElement('p');
            caption.className = 'post-carousel-caption';
            caption.textContent = carousel.dataset.caption;
            carousel.append(caption);
        }
        if (slides.length === 1) return;

        const controls = document.createElement('div');
        controls.className = 'post-carousel-controls';
        const counter = document.createElement('span');
        counter.setAttribute('aria-live', 'polite');
        let current = 0;
        slides.forEach((slide, index) => { slide.hidden = index !== current; });

        function changeSlide(step) {
            const outgoing = slides[current];
            outgoing.querySelector('video')?.pause();
            const frame = outgoing.querySelector('iframe');
            if (frame) {
                const url = new URL(frame.src, document.baseURI);
                url.searchParams.delete('autoplay');
                frame.src = url.href;
            }
            outgoing.hidden = true;
            current = (current + step + slides.length) % slides.length;
            slides[current].hidden = false;
            counter.textContent = (current + 1) + ' / ' + slides.length;
        }

        function button(label, glyph, step) {
            const element = document.createElement('button');
            element.type = 'button';
            element.setAttribute('aria-label', label);
            element.textContent = glyph;
            element.addEventListener('click', () => changeSlide(step));
            return element;
        }

        carousel.setAttribute('role', 'group');
        carousel.setAttribute('aria-label', carousel.dataset.caption || 'Карусель');
        counter.textContent = '1 / ' + slides.length;
        controls.append(button('Предыдущий слайд', '‹', -1), counter, button('Следующий слайд', '›', 1));
        carousel.append(controls);
    });
});
