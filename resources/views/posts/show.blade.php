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
                                <section class="post-details-section mt-4 pt-3" aria-labelledby="post-tags-heading">
                                    <h4 class="mb-2" id="post-tags-heading">Теги</h4>
                                    <div class="post-badges">
                                        @foreach ($post->tags as $tag)
                                            <a class="badge post-badge" href="{{ route('tags.single', ['slug' => $tag->slug]) }}"
                                               style="background-color: {{ $tag->color ?? '#6c757d' }}; color: {{ $tag->textColor() }};">
                                                {{ $tag->title }}
                                            </a>
                                        @endforeach
                                    </div>
                                </section>
                            @endif

                            @if ($comments !== null)
                                @include('partials.post-comments')
                            @endif

                        </div><!-- end page-wrapper -->

                        <style>
                            .blog-content figure { margin: 1.5rem auto; text-align: center; }
                            .blog-content img { max-width: 100%; height: auto; }
                            .blog-content figure[data-post-media] { max-width: 100%; }
                            .blog-content figure[data-post-media][style] img { width: 100%; }
                            .blog-content figcaption { margin-top: .5rem; font-size: .875rem; font-style: italic; color: #777; }
                            .blog-content video, .blog-content iframe { max-width: 100%; }
                            .blog-content [data-post-media] video { display: block; width: 100%; height: auto; }
                            .blog-content [data-post-media] iframe { display: block; width: 100%; aspect-ratio: 16 / 9; border: 0; }
                            .blog-content [data-post-carousel] { margin: 1.5rem 0; text-align: center; }
                            .blog-content [data-post-carousel] [hidden] { display: none !important; }
                            .blog-content .post-carousel-caption { font-size: .875rem; font-style: italic; }
                            .post-carousel-controls { display: flex; justify-content: center; align-items: center; gap: .75rem; }
                            .post-carousel-controls button { min-width: 2.75rem; min-height: 2.75rem; font-size: 1.375rem; }
                            .post-badges { display: flex; flex-wrap: wrap; align-items: center; gap: .5rem; }
                            .blog-title-area .post-badges > span { margin: 0; }
                            .post-badge { max-width: 100%; padding: .35em .6em; line-height: 1.25; white-space: normal; overflow-wrap: anywhere; }
                            .post-badge[href]:hover, .post-badge[href]:focus { text-decoration: underline; }
                            .post-details-section { border-top: 1px solid #e9ecef; }
                            .post-details-section .post-source-link { text-decoration: underline; }
                            .post-comment-body { white-space: pre-wrap; overflow-wrap: anywhere; }
                            .post-comment-actions { display: flex; flex-wrap: wrap; gap: .5rem; }
                        </style>

                        <script src="{{ asset('assets/front/js/post-media.js') }}" defer></script>

@endsection
