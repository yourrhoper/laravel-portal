@push('scripts')
    <div id="post-editor" class="post-editor" hidden>
        <div class="post-editor-toolbar" aria-label="Форматирование текста">
            <label class="sr-only" for="post-editor-heading">Стиль абзаца</label>
            <select id="post-editor-heading" class="form-control form-control-sm w-auto">
                <option value="0">Текст</option>
                <option value="2">Заголовок 2</option>
                <option value="3">Заголовок 3</option>
                <option value="4">Заголовок 4</option>
                <option value="5">Заголовок 5</option>
                <option value="6">Заголовок 6</option>
            </select>
            <button type="button" class="btn btn-sm btn-outline-secondary" data-command="toggleBold" aria-label="Полужирный"><b>Ж</b></button>
            <button type="button" class="btn btn-sm btn-outline-secondary" data-command="toggleItalic" aria-label="Курсив"><i>К</i></button>
            <button type="button" class="btn btn-sm btn-outline-secondary" data-command="toggleUnderline" aria-label="Подчёркнутый"><u>Ч</u></button>
            <button type="button" class="btn btn-sm btn-outline-secondary" data-command="toggleStrike" aria-label="Зачёркнутый"><s>З</s></button>
            <button type="button" class="btn btn-sm btn-outline-secondary" data-command="toggleBulletList" aria-label="Маркированный список"><i class="fas fa-list-ul" aria-hidden="true"></i></button>
            <button type="button" class="btn btn-sm btn-outline-secondary" data-command="toggleOrderedList" aria-label="Нумерованный список"><i class="fas fa-list-ol" aria-hidden="true"></i></button>
            <button type="button" class="btn btn-sm btn-outline-secondary" data-command="toggleBlockquote" aria-label="Цитата"><i class="fas fa-quote-right" aria-hidden="true"></i></button>
            <button type="button" class="btn btn-sm btn-outline-secondary" data-link>Ссылка</button>
            <label class="sr-only" for="post-editor-align">Выравнивание</label>
            <select id="post-editor-align" class="form-control form-control-sm w-auto">
                <option value="left">По левому краю</option>
                <option value="center">По центру</option>
                <option value="right">По правому краю</option>
                <option value="justify">По ширине</option>
            </select>
            <button type="button" class="btn btn-sm btn-outline-secondary" data-command="undo" aria-label="Отменить"><i class="fas fa-undo" aria-hidden="true"></i></button>
            <button type="button" class="btn btn-sm btn-outline-secondary" data-command="redo" aria-label="Повторить"><i class="fas fa-redo" aria-hidden="true"></i></button>
            <button type="button" class="btn btn-sm btn-outline-primary" data-add-media="image">Изображение</button>
            <button type="button" class="btn btn-sm btn-outline-primary" data-add-media="video">Видео</button>
            <button type="button" class="btn btn-sm btn-outline-primary" data-add-media="carousel">Карусель</button>
        </div>
        <div data-editor-content></div>
    </div>

    <dialog id="post-media-dialog" class="post-media-dialog" aria-labelledby="post-media-title"
            data-image-url="{{ route('posts.upload-image') }}"
            data-video-url="{{ route('posts.upload-video') }}" data-csrf="{{ csrf_token() }}">
        <form>
            <h4 id="post-media-title"></h4>
            <label class="d-block" data-file-row>Файл
                <input class="form-control-file" name="files" type="file">
                <small class="form-text text-muted" data-file-hint></small>
            </label>
            <label class="d-block" data-url-row>Ссылка
                <input class="form-control" name="url" type="text" inputmode="url">
            </label>
            <label class="d-block" data-alt-row>Альтернативный текст
                <input class="form-control" name="alt" type="text">
            </label>
            <label class="d-block" data-poster-row>Ссылка на обложку MP4/WebM
                <input class="form-control" name="poster" type="text" inputmode="url">
            </label>
            <label class="d-block">Подпись
                <input class="form-control" name="caption" type="text">
            </label>
            <label class="d-block" data-width-row>Ширина
                <select class="form-control" name="width">
                    <option value="">По размеру медиа</option>
                    <option value="25%">25%</option>
                    <option value="50%">50%</option>
                    <option value="75%">75%</option>
                    <option value="100%">На всю ширину</option>
                </select>
            </label>
            <label class="d-block" data-playback-row>Воспроизведение
                <select class="form-control" name="playback">
                    <option value="manual">По нажатию</option>
                    <option value="auto">Авто без звука, по кругу</option>
                </select>
            </label>
            <p class="text-danger" data-media-error role="alert"></p>
            <div class="d-flex justify-content-end">
                <button class="btn btn-secondary mr-2" type="button" data-cancel>Отмена</button>
                <button class="btn btn-primary" type="submit" data-save>Вставить</button>
            </div>
        </form>
    </dialog>

    @vite('resources/js/post-editor.js')
@endpush
