@extends('layouts.layout')

@section('title', $post->title)

@section('content')

                        <div class="page-wrapper">
                            <div class="blog-title-area">
                                <ol class="breadcrumb hidden-xs-down">
                                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Главная</a></li>
                                    <li class="breadcrumb-item"><a href="{{ route('categories.single', ['slug' => $post->category->slug]) }}">{{ $post->category->title }}</a></li>
                                    <li class="breadcrumb-item active" title="{{ $post->title }}">{{ \Illuminate\Support\Str::limit($post->title, 40, '…') }}</li>
                                </ol>

                                <div class="post-badges">
                                    <span class="color-yellow"><a href="{{ route('categories.single', ['slug' => $post->category->slug]) }}">{{ $post->category->title }}</a></span>
                                    @include('partials.post-reliability', ['reliability' => $post->reliability])
                                </div>

                                <h3>{{ $post->title }}</h3>

                                <div class="blog-meta big-meta">
                                    <small>{{ $post->getPostDate() }}</small>
                                    <small><i class="fa fa-eye"></i> {{ $post->views }}</small>
                                </div><!-- end meta -->

                            </div><!-- end title -->

                            <div class="blog-content">
                                {!! $post->content !!}
                            </div><!-- end content -->

                            @include('partials.post-sources', ['post' => $post])

                            @if ($post->tags->isNotEmpty())
                                <div class="post-badges mt-4">
                                    <span>Теги</span>
                                    @foreach ($post->tags as $tag)
                                        <a class="badge post-badge" href="{{ route('tags.single', ['slug' => $tag->slug]) }}"
                                           style="background-color: {{ $tag->color ?? '#6c757d' }}; color: {{ $tag->textColor() }};">
                                            {{ $tag->title }}
                                        </a>
                                    @endforeach
                                </div>
                            @endif

                        </div><!-- end page-wrapper -->

                        <style>
                            /* подписи к картинкам (figure/figcaption из Summernote) */
                            .blog-content figure { margin: 1.5rem auto; text-align: center; }
                            .blog-content figure img { max-width: 100%; height: auto; }
                            .blog-content figcaption { margin-top: .5rem; font-size: .875rem; font-style: italic; color: #777; }
                            .blog-content video, .blog-content iframe { max-width: 100%; }
                            .post-badges { display: flex; flex-wrap: wrap; align-items: center; gap: .5rem; }
                            .blog-title-area .post-badges > span { margin: 0; }
                            .post-badge { max-width: 100%; padding: .35em .6em; line-height: 1.25; white-space: normal; overflow-wrap: anywhere; }
                            .post-badge[href]:hover, .post-badge[href]:focus { text-decoration: underline; }
                            .post-sources { border-top: 1px solid #e9ecef; }
                            .post-sources a { overflow-wrap: anywhere; }
                        </style>

                        <script>
                            // Автовоспроизведение видео в тексте поста.
                            // Браузеры разрешают автозапуск только БЕЗ звука, поэтому видео запускается
                            // выключенным (mute) в момент, когда доезжает до экрана; звук включается кнопкой плеера.
                            document.addEventListener('DOMContentLoaded', function () {
                                var root = document.querySelector('.blog-content');
                                if (!root) return;

                                // 1) обычные <video> (загруженные файлы mp4/webm): играем, пока видно, пауза, когда ушло с экрана
                                var videos = root.querySelectorAll('video');
                                videos.forEach(function (v) {
                                    v.muted = true;
                                    v.setAttribute('playsinline', '');
                                    v.setAttribute('controls', '');
                                });

                                // 2) iframe (YouTube / Vimeo, которые вставляет Summernote): подставляем autoplay при первом показе
                                var frames = [];
                                root.querySelectorAll('iframe').forEach(function (f) {
                                    var src = f.getAttribute('src') || '';
                                    var url;
                                    try { url = new URL(src, window.location.href); } catch (e) { return; }
                                    var host = url.hostname;
                                    if (/(^|\.)youtube(-nocookie)?\.com$/.test(host)) {
                                        url.searchParams.set('autoplay', '1');
                                        url.searchParams.set('mute', '1');
                                    } else if (/(^|\.)vimeo\.com$/.test(host)) {
                                        url.searchParams.set('autoplay', '1');
                                        url.searchParams.set('muted', '1');
                                    } else {
                                        return; // другие плееры не трогаем
                                    }
                                    f.setAttribute('allow', 'autoplay; fullscreen; picture-in-picture');
                                    f.dataset.autoplaySrc = url.toString();
                                    f.removeAttribute('src'); // грузим плеер только когда он попадёт в зону видимости
                                    frames.push(f);
                                });

                                if (!('IntersectionObserver' in window)) {
                                    // старый браузер: просто запускаем всё сразу
                                    videos.forEach(function (v) { v.play(); });
                                    frames.forEach(function (f) { f.src = f.dataset.autoplaySrc; });
                                    return;
                                }

                                var observer = new IntersectionObserver(function (entries) {
                                    entries.forEach(function (entry) {
                                        var el = entry.target;
                                        if (el.tagName === 'VIDEO') {
                                            if (entry.isIntersecting) { el.play().catch(function () {}); } else { el.pause(); }
                                        } else if (entry.isIntersecting && !el.getAttribute('src')) {
                                            el.src = el.dataset.autoplaySrc; // один раз
                                            observer.unobserve(el);
                                        }
                                    });
                                }, { threshold: 0.5 });

                                videos.forEach(function (v) { observer.observe(v); });
                                frames.forEach(function (f) { observer.observe(f); });
                            });
                        </script>

@endsection
