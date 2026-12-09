<section class="post-details-section mt-4 pt-3" id="comments" aria-labelledby="post-comments-heading">
    <h4 id="post-comments-heading">Комментарии</h4>

    @auth
        @if (session('comment_status'))
            <p class="alert alert-success" role="status">{{ session('comment_status') }}</p>
        @endif

        <form class="mb-4" method="POST" action="{{ route('posts.comments.store', ['post' => $post->slug]) }}">
            @csrf
            <div class="form-group">
                <label for="comment-body">Ваш комментарий</label>
                <textarea class="form-control @error('body') is-invalid @enderror" id="comment-body" name="body"
                          rows="4" maxlength="2000" required
                          @error('body') aria-invalid="true" aria-describedby="comment-error" @enderror>{{ old('body') }}</textarea>
                @error('body')
                    <p class="text-danger mt-1" id="comment-error" role="alert">{{ $message }}</p>
                @enderror
            </div>
            <button type="submit" class="btn btn-primary">Отправить</button>
        </form>
    @else
        <div class="alert alert-warning">
            <p class="mb-2">Чтобы оставить комментарий, войдите в аккаунт или зарегистрируйтесь.</p>
            <div class="post-comment-actions">
                <a class="btn btn-primary" href="{{ route('login.create') }}">Войти</a>
                <a class="btn btn-secondary" href="{{ route('register.create') }}">Зарегистрироваться</a>
            </div>
        </div>
    @endauth

    @forelse ($comments as $comment)
        <article class="mb-3">
            <header>
                <strong>{{ $comment->user->name }}</strong>
                <time class="text-muted" datetime="{{ $comment->created_at->toAtomString() }}">
                    {{ $comment->created_at->format('d.m.Y H:i') }}
                </time>
            </header>
            <p class="post-comment-body">{{ $comment->body }}</p>
        </article>
    @empty
        <p class="text-muted">Комментариев пока нет.</p>
    @endforelse

    {{ $comments->links() }}
</section>
