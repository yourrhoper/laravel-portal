@extends('admin.layouts.layout')

@section('content')

<!-- Content Header -->
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Посты</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item">
                        <a href="{{ route('admin.index') }}">Главная</a>
                    </li>
                    <li class="breadcrumb-item active">Посты</li>
                </ol>
            </div>
        </div>
    </div>
</section>

<!-- Main content -->
<section class="content">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Список постов</h3>
            <div class="card-tools">
                <a href="{{ route('posts.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i>
                    Добавить пост
                </a>
            </div>
        </div>

        @if (count($posts))
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead>
                            <tr>
                                <th style="width: 10px">№</th>
                                <th>Обложка</th> {{-- <- новый столбец --}}
                                <th>Название</th>
                                <th>Краткое описание</th>
                                <th>Тип</th>
                                <th>Метка</th>
                                <th>Категория</th>
                                <th>Теги</th>
                                <th>Источники</th>
                                <th>Просмотры</th>
                                <th>Статус</th>
                                <th>Действия</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($posts as $post)
                                <tr>
                                    {{-- порядковый номер: считается при каждом показе страницы,
                                         поэтому после удаления записи нумерация сама сдвигается --}}
                                    <td>{{ $posts->firstItem() + $loop->index }}</td>
                                    <td>
                                        <img src="{{ $post->getImage() }}" alt="" class="img-thumbnail" width="60"> {{-- <- обложка --}}
                                    </td>
                                    <td>{{ $post->title }}</td>
                                    <td style="min-width: 220px; white-space: normal;">
                                        {{ \Illuminate\Support\Str::limit($post->description, 80) }}
                                    </td>
                                    <td>{{ $post->type?->label() }}</td>
                                    <td>
                                        @if ($post->reliability)
                                            <span class="badge"
                                                  style="background-color: {{ $post->reliability->color() }}; color: {{ $post->reliability->textColor() }};">
                                                {{ $post->reliability->emoji() }} {{ $post->reliability->label() }}
                                            </span>
                                        @else
                                            <span class="text-muted">—</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($post->category)
                                            <span class="badge" style="background-color: {{ $post->category->color }}; color: {{ $post->category->textColor() }}; font-size: 100%;">
                                                {{ $post->category->title }}
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        @foreach ($post->tags as $tag)
                                            <span class="badge mb-1" style="background-color: {{ $tag->color }}; color: {{ $tag->textColor() }}; font-size: 100%;">
                                                {{ $tag->title }}
                                            </span>
                                        @endforeach
                                    </td>
                                    <td>{{ $post->sources_count }}</td>
                                    <td>{{ $post->views }}</td>
                                    <td>
                                        @if (!$post->published_at)
                                            <span class="badge badge-secondary">Черновик</span>
                                        @elseif ($post->published_at->isFuture())
                                            <span class="badge badge-warning">
                                                Запланирован на {{ $post->published_at->format('d.m.Y H:i') }}
                                            </span>
                                        @else
                                            <span class="badge badge-success">
                                                Опубликован {{ $post->published_at->format('d.m.Y') }}
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('posts.edit', ['post' => $post->id]) }}"
                                           class="btn btn-info btn-sm float-left mr-1"
                                           title="Редактировать">
                                            <i class="fas fa-pencil-alt"></i>
                                        </a>
                                        <form action="{{ route('posts.destroy', ['post' => $post->id]) }}"
                                              method="post" class="float-left">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="btn btn-danger btn-sm"
                                                    onclick="return confirm('Подтвердите удаление')">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer">
                {{ $posts->links() }}
            </div>
        @else
            <div class="card-body">
                <p class="text-center">Посты отсутствуют</p>
            </div>
        @endif
    </div>
</section>

@endsection
